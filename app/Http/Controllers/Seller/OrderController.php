<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Display incoming orders for the seller's store.
     */
    public function index(Request $request): View
    {
        $store = $request->user()->store;
        $this->authorize('manage', $store);

        $orders = Order::where('store_id', $store->id)
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('q'), fn ($q) => $q->where('order_number', 'like', '%'.$request->string('q').'%'))
            ->with(['user:id,name', 'items'])
            ->latest()
            ->paginate(15);

        return view('seller.orders.index', compact('orders'));
    }

    /**
     * Display the details of an incoming store order.
     */
    public function show(Order $order): View
    {
        $this->authorize('manageBySeller', $order);
        $order->load(['items', 'user', 'shipment', 'statusHistories']);

        return view('seller.orders.show', compact('order'));
    }

    /**
     * Accept a paid order and move its status to processing.
     */
    public function process(Order $order): RedirectResponse
    {
        $this->authorize('manageBySeller', $order);

        DB::transaction(function () use ($order): void {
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
        });

        return redirect()->back()->with('success', 'Pesanan sedang diproses.');
    }

    /**
     * Reject a paid or processing order and restore variant stock.
     */
    public function reject(Request $request, Order $order): RedirectResponse
    {
        $this->authorize('manageBySeller', $order);
        $validated = $request->validate(['cancellation_reason' => ['required', 'string', 'max:255']]);

        DB::transaction(function () use ($order, $validated): void {
            $locked = Order::lockForUpdate()->with('items')->findOrFail($order->id);
            if (! in_array($locked->status, ['paid', 'processing'], true)) {
                abort(422, 'Pesanan tidak dapat ditolak pada status saat ini.');
            }

            $locked->update([
                'status' => 'cancelled',
                'cancelled_by' => 'seller',
                'cancellation_reason' => $validated['cancellation_reason'],
            ]);

            $locked->statusHistories()->create([
                'status' => 'cancelled',
                'actor_type' => 'seller',
                'note' => $validated['cancellation_reason'],
            ]);

            foreach ($locked->items as $item) {
                $variant = ProductVariant::lockForUpdate()->findOrFail($item->product_variant_id);
                $before = $variant->stock;
                $after = $before + $item->qty;
                $variant->update(['stock' => $after]);

                StockMovement::create([
                    'product_variant_id' => $variant->id,
                    'store_id' => $locked->store_id,
                    'movement_type' => 'order_cancelled',
                    'qty_change' => $item->qty,
                    'stock_before' => $before,
                    'stock_after' => $after,
                    'reference_type' => 'Order',
                    'reference_id' => $locked->id,
                    'notes' => "Penolakan toko {$locked->order_number}",
                ]);
            }
        });

        return redirect()->back()->with('success', 'Pesanan ditolak dan stok dikembalikan.');
    }
}
