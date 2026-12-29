<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Withdrawal;
use App\Services\PaymentService;
use App\Services\WithdrawalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FinanceController extends Controller
{
    public function __construct(
        private readonly PaymentService $paymentService,
        private readonly WithdrawalService $withdrawalService
    ) {}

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
        $this->paymentService->approveManualPayment($payment, $request->user()->id);

        return redirect()->back()->with('success', 'Pembayaran manual berhasil diverifikasi lunas.');
    }

    /**
     * Reject a manual bank transfer proof with a mandatory reason.
     */
    public function rejectManualPayment(Request $request, Payment $payment): RedirectResponse
    {
        $validated = $request->validate(['rejection_reason' => ['required', 'string', 'max:500']]);
        $this->paymentService->rejectManualPayment($payment, $validated['rejection_reason']);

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

        $this->withdrawalService->completeWithdrawal($withdrawal, $validated, $request->user()->id, $proofPath);

        return redirect()->back()->with('success', 'Pencairan dana berhasil diselesaikan.');
    }

    /**
     * Reject a withdrawal request and refund the held amount back to store available balance.
     */
    public function rejectWithdrawal(Request $request, Withdrawal $withdrawal): RedirectResponse
    {
        $validated = $request->validate(['rejection_reason' => ['required', 'string', 'max:500']]);

        $this->withdrawalService->rejectWithdrawal($withdrawal, $validated['rejection_reason'], $request->user()->id);

        return redirect()->back()->with('warning', 'Pengajuan payout ditolak dan saldo dikembalikan ke toko.');
    }
}
