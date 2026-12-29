<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\StoreManualPaymentRequest;
use App\Models\PaymentGroup;
use App\Models\PlatformSetting;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ManualPaymentController extends Controller
{
    public function __construct(
        private readonly PaymentService $paymentService
    ) {}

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

        $this->paymentService->submitManualPayment($paymentGroup, $data, $proofPath);

        return redirect()->route('customer.orders.index')
            ->with('success', 'Bukti transfer berhasil dikirim dan menunggu verifikasi Admin.');
    }
}
