<?php

namespace App\Services;

use App\Models\Store;
use App\Models\StoreBalanceLedger;
use App\Models\Withdrawal;
use Illuminate\Support\Facades\DB;

class WithdrawalService
{
    /**
     * Atomically hold available balance and create a pending withdrawal request.
     *
     * @param  array<string, mixed>  $data
     */
    public function requestWithdrawal(Store $store, array $data): Withdrawal
    {
        return DB::transaction(function () use ($store, $data): Withdrawal {
            $lockedStore = Store::lockForUpdate()->findOrFail($store->id);
            $amount = (float) $data['amount'];

            if ((float) $lockedStore->available_balance < $amount) {
                abort(422, 'Saldo dapat ditarik tidak mencukupi.');
            }

            $lockedStore->decrement('available_balance', $amount);

            $withdrawal = Withdrawal::create([
                'store_id' => $lockedStore->id,
                'amount' => $amount,
                'bank_name' => $lockedStore->bank_name,
                'account_number' => $lockedStore->account_number,
                'account_holder' => $lockedStore->account_holder,
                'status' => 'pending',
                'notes' => $data['notes'] ?? null,
            ]);

            StoreBalanceLedger::create([
                'store_id' => $lockedStore->id,
                'withdrawal_id' => $withdrawal->id,
                'type' => 'withdrawal_hold',
                'balance_type' => 'available',
                'amount' => -$amount,
                'description' => 'Penahanan dana pengajuan penarikan saldo',
            ]);

            return $withdrawal;
        });
    }

    /**
     * Complete a store payout withdrawal after bank transfer.
     *
     * @param  array<string, mixed>  $data
     */
    public function completeWithdrawal(Withdrawal $withdrawal, array $data, int $adminId, ?string $proofPath = null): Withdrawal
    {
        return DB::transaction(function () use ($withdrawal, $data, $adminId, $proofPath): Withdrawal {
            $locked = Withdrawal::lockForUpdate()->findOrFail($withdrawal->id);
            $locked->update([
                'status' => 'completed',
                'reference_number' => $data['reference_number'],
                'proof_path' => $proofPath,
                'processed_by' => $adminId,
                'processed_at' => now(),
            ]);

            StoreBalanceLedger::create([
                'store_id' => $locked->store_id,
                'withdrawal_id' => $locked->id,
                'type' => 'withdrawal_completed',
                'balance_type' => 'available',
                'amount' => 0,
                'description' => "Payout selesai (Ref: {$data['reference_number']})",
            ]);

            return $locked;
        });
    }

    /**
     * Reject a withdrawal request and refund the held amount back to store available balance.
     */
    public function rejectWithdrawal(Withdrawal $withdrawal, string $reason, int $adminId): Withdrawal
    {
        return DB::transaction(function () use ($withdrawal, $reason, $adminId): Withdrawal {
            $locked = Withdrawal::lockForUpdate()->findOrFail($withdrawal->id);
            $store = Store::lockForUpdate()->findOrFail($locked->store_id);

            $locked->update([
                'status' => 'rejected',
                'rejection_reason' => $reason,
                'processed_by' => $adminId,
                'processed_at' => now(),
            ]);

            $store->increment('available_balance', (float) $locked->amount);

            StoreBalanceLedger::create([
                'store_id' => $locked->store_id,
                'withdrawal_id' => $locked->id,
                'type' => 'withdrawal_refund',
                'balance_type' => 'available',
                'amount' => $locked->amount,
                'description' => "Pengembalian saldo payout ditolak: {$reason}",
            ]);

            return $locked;
        });
    }
}
