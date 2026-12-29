<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\StoreManualPaymentRequest;
use App\Models\Payment;
use App\Models\PaymentGroup;
use App\Models\PlatformSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ManualPaymentController extends Controller
{
    /**
     * Show the manual bank transfer upload form.
     */
    public function create(string $code): View
    {
        $paymentGroup = PaymentGroup::where('code', $code)->firstOrFail();
        abort_if($paymentGroup->user_id !== auth()->id(), 403);
        $banks = PlatformSetting::getBankAccounts();

        return view('customer.payments.manual', compact('paymentGroup', 'banks'));
    }

    /**
     * Store uploaded manual transfer proof for Admin verification.
     */
    public function store(StoreManualPaymentRequest $request, string $code): RedirectResponse
    {
        $paymentGroup = PaymentGroup::where('code', $code)->firstOrFail();
        abort_if($paymentGroup->user_id !== $request->user()->id, 403);

        $data = $request->validated();
        $proofPath = $request->file('proof_file')->store('payment_proofs', 'public');

        DB::transaction(function () use ($paymentGroup, $data, $proofPath): void {
            Payment::updateOrCreate(
                ['payment_group_id' => $paymentGroup->id],
                [
                    'method' => 'manual_transfer',
                    'sender_name' => $data['sender_name'],
                    'bank_name' => $data['bank_name'],
                    'transfer_date' => $data['transfer_date'],
                    'proof_path' => $proofPath,
                    'status' => 'waiting_verification',
                ]
            );
        });

        return redirect()->route('customer.orders.index')
            ->with('success', 'Bukti transfer berhasil dikirim dan menunggu verifikasi Admin.');
    }
}
