<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Store;
use App\Models\StoreBalanceLedger;
use App\Models\Withdrawal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FinanceController extends Controller
{
    /**
     * Display pending manual bank transfer proofs awaiting Admin verification.
     */
    public function manualPayments(): View
    {
        $payments = Payment::where('status', 'waiting_verification')
            ->with('paymentGroup.orders.store')
            ->latest()
            ->paginate(15);

        return view('admin.finance.manual-payments', compact('payments'));
    }

    /**
     * Approve a manual transfer payment and record pending escrow balance per store.
     */
    public function approveManualPayment(Request $request, Payment $payment): RedirectResponse
    {
        DB::transaction(function () use ($request, $payment): void {
            $payment->update([
                'status' => 'paid',
                'verified_by' => $request->user()->id,
                'paid_at' => now(),
            ]);

            $group = $payment->paymentGroup;
            $group->update(['status' => 'paid']);

            foreach ($group->orders as $order) {
                $order->update(['status' => 'paid']);
                $order->statusHistories()->create([
                    'status' => 'paid',
                    'actor_type' => 'admin',
                    'note' => 'Pembayaran manual diverifikasi Admin.',
                ]);

                $gross = (float) $order->subtotal + (float) $order->shipping_cost;
                Store::where('id', $order->store_id)->increment('pending_balance', $gross);
                StoreBalanceLedger::create([
                    'store_id' => $order->store_id,
                    'order_id' => $order->id,
                    'type' => 'escrow_in',
                    'balance_type' => 'pending',
                    'amount' => $gross,
                    'description' => "Dana tertahan pesanan {$order->order_number}",
                ]);
            }
        });

        return redirect()->back()->with('success', 'Pembayaran manual berhasil diverifikasi lunas.');
    }

    /**
     * Reject a manual bank transfer proof with a mandatory reason.
     */
    public function rejectManualPayment(Request $request, Payment $payment): RedirectResponse
    {
        $validated = $request->validate(['rejection_reason' => ['required', 'string', 'max:500']]);
        $payment->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        return redirect()->back()->with('warning', 'Bukti pembayaran manual ditolak.');
    }

    /**
     * Display store payout withdrawal requests.
     */
    public function withdrawals(Request $request): View
    {
        $status = $request->string('status', 'pending')->toString();
        $withdrawals = Withdrawal::with('store:id,name')
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15);

        return view('admin.finance.withdrawals', compact('withdrawals', 'status'));
    }

    /**
     * Complete a store payout withdrawal after bank transfer.
     */
    public function completeWithdrawal(Request $request, Withdrawal $withdrawal): RedirectResponse
    {
        $validated = $request->validate([
            'reference_number' => ['required', 'string', 'max:100'],
            'proof_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $proofPath = $request->hasFile('proof_file')
            ? $request->file('proof_file')->store('withdrawals/proofs', 'public')
            : null;

        DB::transaction(function () use ($request, $withdrawal, $validated, $proofPath): void {
            $locked = Withdrawal::lockForUpdate()->findOrFail($withdrawal->id);
            $locked->update([
                'status' => 'completed',
                'reference_number' => $validated['reference_number'],
                'proof_path' => $proofPath,
                'processed_by' => $request->user()->id,
                'processed_at' => now(),
            ]);

            StoreBalanceLedger::create([
                'store_id' => $locked->store_id,
                'withdrawal_id' => $locked->id,
                'type' => 'withdrawal_completed',
                'balance_type' => 'available',
                'amount' => 0,
                'description' => "Payout selesai (Ref: {$validated['reference_number']})",
            ]);
        });

        return redirect()->back()->with('success', 'Pencairan dana berhasil diselesaikan.');
    }

    /**
     * Reject a withdrawal request and refund the held amount back to store available balance.
     */
    public function rejectWithdrawal(Request $request, Withdrawal $withdrawal): RedirectResponse
    {
        $validated = $request->validate(['rejection_reason' => ['required', 'string', 'max:500']]);

        DB::transaction(function () use ($request, $withdrawal, $validated): void {
            $locked = Withdrawal::lockForUpdate()->findOrFail($withdrawal->id);
            $store = Store::lockForUpdate()->findOrFail($locked->store_id);

            $locked->update([
                'status' => 'rejected',
                'rejection_reason' => $validated['rejection_reason'],
                'processed_by' => $request->user()->id,
                'processed_at' => now(),
            ]);

            $store->increment('available_balance', (float) $locked->amount);

            StoreBalanceLedger::create([
                'store_id' => $locked->store_id,
                'withdrawal_id' => $locked->id,
                'type' => 'withdrawal_refund',
                'balance_type' => 'available',
                'amount' => $locked->amount,
                'description' => "Pengembalian saldo payout ditolak: {$validated['rejection_reason']}",
            ]);
        });

        return redirect()->back()->with('warning', 'Pengajuan payout ditolak dan saldo dikembalikan ke toko.');
    }
}
