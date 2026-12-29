<?php

namespace App\Services;

use App\Models\ProductVariant;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class StockService
{
    /**
     * Atomically restock a product variant and record a stock movement.
     */
    public function restock(ProductVariant $variant, int $qty, ?string $notes = null): ProductVariant
    {
        return DB::transaction(function () use ($variant, $qty, $notes): ProductVariant {
            $locked = ProductVariant::lockForUpdate()->findOrFail($variant->id);
            $before = $locked->stock;
            $after = $before + $qty;
            $locked->update(['stock' => $after]);

            StockMovement::create([
                'product_variant_id' => $locked->id,
                'store_id' => $variant->product->store_id,
                'movement_type' => 'restock',
                'qty_change' => $qty,
                'stock_before' => $before,
                'stock_after' => $after,
                'reference_type' => 'Manual',
                'notes' => $notes ?? 'Restock manual toko',
            ]);

            return $locked;
        });
    }

    /**
     * Atomically adjust variant stock during stock opname.
     */
    public function adjust(ProductVariant $variant, int $newStock, string $reason): ProductVariant
    {
        return DB::transaction(function () use ($variant, $newStock, $reason): ProductVariant {
            $locked = ProductVariant::lockForUpdate()->findOrFail($variant->id);
            $before = $locked->stock;
            $locked->update(['stock' => $newStock]);

            StockMovement::create([
                'product_variant_id' => $locked->id,
                'store_id' => $variant->product->store_id,
                'movement_type' => 'adjustment',
                'qty_change' => $newStock - $before,
                'stock_before' => $before,
                'stock_after' => $newStock,
                'reference_type' => 'Manual',
                'notes' => $reason,
            ]);

            return $locked;
        });
    }
}
