<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\PaymentGroup;
use App\Models\Store;
use App\Models\StoreBalanceLedger;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    /**
     * Record uploaded manual transfer proof for Admin verification.
     *
     * @param  array<string, mixed>  $data
     */
    public function submitManualPayment(PaymentGroup $paymentGroup, array $data, string $proofPath): Payment
    {
        return DB::transaction(function () use ($paymentGroup, $data, $proofPath): Payment {
            return Payment::updateOrCreate(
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
    }

    /**
     * Approve a manual transfer payment and record pending escrow balance per store.
     */
    public function approveManualPayment(Payment $payment, int $adminId): Payment
    {
        return DB::transaction(function () use ($payment, $adminId): Payment {
            $payment->update([
                'status' => 'paid',
                'verified_by' => $adminId,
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

            return $payment;
        });
    }

    /**
     * Reject a manual bank transfer proof with a mandatory reason.
     */
    public function rejectManualPayment(Payment $payment, string $reason): Payment
    {
        $payment->update([
            'status' => 'rejected',
            'rejection_reason' => $reason,
        ]);

        return $payment;
    }

    /**
     * Verify Midtrans webhook SHA-512 signature key.
     */
    public function verifyMidtransSignature(string $orderId, string $statusCode, string $grossAmount, string $signatureKey): bool
    {
        $serverKey = (string) config('services.midtrans.server_key', env('MIDTRANS_SERVER_KEY'));
        $expectedSignature = hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey);

        return hash_equals($expectedSignature, $signatureKey);
    }
}
