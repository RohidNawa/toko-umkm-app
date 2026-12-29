<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\PaymentGroup;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * Display the Midtrans Snap payment page for a payment group.
     */
    public function show(string $code): View
    {
        $paymentGroup = PaymentGroup::with(['payment', 'orders.store'])->where('code', $code)->firstOrFail();
        abort_if($paymentGroup->user_id !== auth()->id(), 403);

        return view('customer.payments.show', compact('paymentGroup'));
    }
}
