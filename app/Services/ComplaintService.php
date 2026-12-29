<?php

namespace App\Services;

use App\Models\Complaint;
use Illuminate\Support\Facades\DB;

class ComplaintService
{
    /**
     * Resolve a complaint dispute in favor of either buyer refund or seller payout.
     *
     * @param  array<string, mixed>  $data
     */
    public function resolve(Complaint $complaint, array $data, int $adminId): Complaint
    {
        return DB::transaction(function () use ($complaint, $data, $adminId): Complaint {
            $locked = Complaint::lockForUpdate()->findOrFail($complaint->id);
            $order = $locked->order()->lockForUpdate()->firstOrFail();

            $isRefund = $data['decision'] === 'refund';

            $locked->update([
                'status' => $isRefund ? 'resolved_refund' : 'resolved_seller',
                'admin_note' => $data['admin_note'],
                'resolved_by' => $adminId,
                'resolved_at' => now(),
            ]);

            $order->update([
                'status' => $isRefund ? 'refunded' : 'completed',
                'completed_at' => $isRefund ? null : now(),
                'completed_by' => $isRefund ? null : 'admin',
            ]);

            $order->statusHistories()->create([
                'status' => $order->status,
                'actor_type' => 'admin',
                'note' => $data['admin_note'],
            ]);

            return $locked;
        });
    }
}
