<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PlatformSetting;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class OrderService
{
    /**
     * Cancel an unpaid order by the customer and atomically restore variant stock.
     */
    public function cancelByCustomer(Order $order, string $reason): Order
    {
        return DB::transaction(function () use ($order, $reason): Order {
            $lockedOrder = Order::lockForUpdate()->with('items')->findOrFail($order->id);
            if ($lockedOrder->status !== 'pending_payment') {
                abort(422, 'Pesanan tidak lagi berstatus menunggu pembayaran.');
            }

            $lockedOrder->update([
                'status' => 'cancelled',
                'cancelled_by' => 'buyer',
                'cancellation_reason' => $reason,
            ]);

            $lockedOrder->statusHistories()->create([
                'status' => 'cancelled',
                'actor_type' => 'buyer',
                'note' => $reason,
            ]);

            $this->restoreOrderStock($lockedOrder, "Pembatalan pembeli {$lockedOrder->order_number}");

            return $lockedOrder;
        });
    }

    /**
     * Confirm order receipt by the customer and mark the order as completed.
     */
    public function completeByCustomer(Order $order): Order
    {
        return DB::transaction(function () use ($order): Order {
            $lockedOrder = Order::lockForUpdate()->with('items')->findOrFail($order->id);
            $lockedOrder->update([
                'status' => 'completed',
                'completed_at' => now(),
                'completed_by' => 'buyer',
            ]);

            $lockedOrder->statusHistories()->create([
                'status' => 'completed',
                'actor_type' => 'buyer',
                'note' => 'Pembeli mengonfirmasi pesanan telah diterima.',
            ]);

            foreach ($lockedOrder->items as $item) {
                $item->product()->increment('total_sold', $item->qty);
            }

            return $lockedOrder;
        });
    }

    /**
     * Accept a paid order by the seller and move its status to processing.
     */
    public function processBySeller(Order $order): Order
    {
        return DB::transaction(function () use ($order): Order {
            $locked = Order::lockForUpdate()->findOrFail($order->id);
            if ($locked->status !== 'paid') {
                abort(422, 'Hanya pesanan berstatus Dibayar yang dapat diproses.');
            }

            $locked->update(['status' => 'processing', 'processed_at' => now()]);
            $locked->statusHistories()->create([
                'status' => 'processing',
                'actor_type' => 'seller',
                'note' => 'Pesanan diterima dan sedang dikemas oleh toko.',
            ]);

            return $locked;
        });
    }

    /**
     * Reject a paid or processing order by the seller and restore variant stock.
     */
    public function rejectBySeller(Order $order, string $reason): Order
    {
        return DB::transaction(function () use ($order, $reason): Order {
            $locked = Order::lockForUpdate()->with('items')->findOrFail($order->id);
            if (! in_array($locked->status, ['paid', 'processing'], true)) {
                abort(422, 'Pesanan tidak dapat ditolak pada status saat ini.');
            }

            $locked->update([
                'status' => 'cancelled',
                'cancelled_by' => 'seller',
                'cancellation_reason' => $reason,
            ]);

            $locked->statusHistories()->create([
                'status' => 'cancelled',
                'actor_type' => 'seller',
                'note' => $reason,
            ]);

            $this->restoreOrderStock($locked, "Penolakan toko {$locked->order_number}");

            return $locked;
        });
    }

    /**
     * Record courier tracking number and mark order as shipped.
     *
     * @param  array<string, mixed>  $data
     */
    public function shipOrder(Order $order, array $data): Order
    {
        return DB::transaction(function () use ($order, $data): Order {
            $locked = Order::lockForUpdate()->findOrFail($order->id);
            if ($locked->status !== 'processing') {
                abort(422, 'Pesanan harus berstatus Diproses sebelum dikirim.');
            }

            $shippedAt = $data['shipped_at'] ?? now();
            $autoCompleteDays = (int) PlatformSetting::getValue('auto_complete_days', 7);

            $locked->shipment()->updateOrCreate(
                ['order_id' => $locked->id],
                [
                    'courier_name' => $data['courier_name'],
                    'tracking_number' => $data['tracking_number'],
                    'notes' => $data['notes'] ?? null,
                    'shipped_at' => $shippedAt,
                ]
            );

            $locked->update([
                'status' => 'shipped',
                'shipped_at' => $shippedAt,
                'auto_complete_at' => now()->addDays($autoCompleteDays),
            ]);

            $locked->statusHistories()->create([
                'status' => 'shipped',
                'actor_type' => 'seller',
                'note' => "Dikirim via {$data['courier_name']} (Resi: {$data['tracking_number']})",
            ]);

            return $locked;
        });
    }

    /**
     * Restore product variant stock for each item in a cancelled order.
     */
    private function restoreOrderStock(Order $lockedOrder, string $notes): void
    {
        foreach ($lockedOrder->items as $item) {
            $variant = ProductVariant::lockForUpdate()->findOrFail($item->product_variant_id);
            $before = $variant->stock;
            $after = $before + $item->qty;
            $variant->update(['stock' => $after]);

            StockMovement::create([
                'product_variant_id' => $variant->id,
                'store_id' => $lockedOrder->store_id,
                'movement_type' => 'order_cancelled',
                'qty_change' => $item->qty,
                'stock_before' => $before,
                'stock_after' => $after,
                'reference_type' => 'Order',
                'reference_id' => $lockedOrder->id,
                'notes' => $notes,
            ]);
        }
    }
}
