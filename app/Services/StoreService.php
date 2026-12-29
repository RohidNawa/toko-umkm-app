<?php

namespace App\Services;

use App\Models\Store;
use Illuminate\Support\Facades\DB;

class StoreService
{
    /**
     * Approve a pending UMKM store and promote its owner role to seller.
     */
    public function approve(Store $store): Store
    {
        return DB::transaction(function () use ($store): Store {
            $store->update([
                'status' => 'approved',
                'verified_at' => now(),
                'is_open' => true,
                'rejection_reason' => null,
            ]);

            $store->owner()->update(['role' => 'seller']);

            return $store;
        });
    }

    /**
     * Reject a pending UMKM store application with a mandatory reason.
     */
    public function reject(Store $store, string $reason): Store
    {
        $store->update([
            'status' => 'rejected',
            'is_open' => false,
            'rejection_reason' => $reason,
        ]);

        return $store;
    }

    /**
     * Suspend an active UMKM store due to policy violations.
     */
    public function suspend(Store $store, string $reason): Store
    {
        $store->update([
            'status' => 'suspended',
            'is_open' => false,
            'suspension_reason' => $reason,
        ]);

        return $store;
    }

    /**
     * Restore a suspended UMKM store back to approved status.
     */
    public function unsuspend(Store $store): Store
    {
        $store->update([
            'status' => 'approved',
            'suspension_reason' => null,
        ]);

        return $store;
    }
}
