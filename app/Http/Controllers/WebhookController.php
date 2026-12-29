<?php

namespace App\Http\Controllers;

use App\Models\PaymentGroup;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    public function __construct(
        private readonly PaymentService $paymentService
    ) {}

    /**
     * Handle asynchronous payment notification callbacks from Midtrans Sandbox.
     */
    public function handleMidtrans(Request $request): JsonResponse
    {
        $orderId = (string) $request->input('order_id');
        $statusCode = (string) $request->input('status_code');
        $grossAmount = (string) $request->input('gross_amount');
        $signatureKey = (string) $request->input('signature_key');

        if (! $this->paymentService->verifyMidtransSignature($orderId, $statusCode, $grossAmount, $signatureKey)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $paymentGroup = PaymentGroup::where('code', $orderId)->first();
        if (! $paymentGroup) {
            return response()->json(['message' => 'Payment group not found'], 404);
        }

        return response()->json(['message' => 'Webhook processed']);
    }
}
