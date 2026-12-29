<?php

namespace App\Http\Controllers;

use App\Models\PaymentGroup;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    /**
     * Handle asynchronous payment notification callbacks from Midtrans Sandbox.
     */
    public function handleMidtrans(Request $request): JsonResponse
    {
        $serverKey = (string) config('services.midtrans.server_key', env('MIDTRANS_SERVER_KEY'));
        $orderId = (string) $request->input('order_id');
        $statusCode = (string) $request->input('status_code');
        $grossAmount = (string) $request->input('gross_amount');
        $signatureKey = (string) $request->input('signature_key');

        $expectedSignature = hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey);
        if (! hash_equals($expectedSignature, $signatureKey)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $paymentGroup = PaymentGroup::where('code', $orderId)->first();
        if (! $paymentGroup) {
            return response()->json(['message' => 'Payment group not found'], 404);
        }

        return response()->json(['message' => 'Webhook processed']);
    }
}
