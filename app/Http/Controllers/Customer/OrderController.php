<?php

namespace App\Http\Controllers\Customer;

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
     * Display a paginated list of the customer's orders filtered by status.
     */
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();

        $orders = Order::query()
            ->where('user_id', $request->user()->id)
            ->when($status && $status !== 'all', fn ($q) => $q->where('status', $status))
            ->with(['store:id,name,slug', 'items'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('customer.orders.index', compact('orders', 'status'));
    }

    /**
     * Display order details and chronological status timeline.
     */
    public function show(Order $order): View
    {
        $this->authorize('view', $order);
        $order->load(['items', 'paymentGroup.payment', 'shipment', 'statusHistories', 'store', 'activeComplaint']);

        return view('customer.orders.show', compact('order'));
    }

    /**
     * Cancel an unpaid order and atomically restore variant stock.
     */
    public function cancel(Request $request, Order $order): RedirectResponse
    {
        $this->authorize('cancel', $order);
        $validated = $request->validate(['cancellation_reason' => ['required', 'string', 'max:255']]);

        DB::transaction(function () use ($order, $validated): void {
            $lockedOrder = Order::lockForUpdate()->with('items')->findOrFail($order->id);
            if ($lockedOrder->status !== 'pending_payment') {
                abort(422, 'Pesanan tidak lagi berstatus menunggu pembayaran.');
            }

            $lockedOrder->update([
                'status' => 'cancelled',
                'cancelled_by' => 'buyer',
                'cancellation_reason' => $validated['cancellation_reason'],
            ]);

            $lockedOrder->statusHistories()->create([
                'status' => 'cancelled',
                'actor_type' => 'buyer',
                'note' => $validated['cancellation_reason'],
            ]);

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
                    'notes' => "Pembatalan pembeli {$lockedOrder->order_number}",
                ]);
            }
        });

        return redirect()->back()->with('success', 'Pesanan berhasil dibatalkan dan stok dikembalikan.');
    }

    /**
     * Confirm order receipt and mark the order as completed.
     */
    public function complete(Order $order): RedirectResponse
    {
        $this->authorize('complete', $order);

        DB::transaction(function () use ($order): void {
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
        });

        return redirect()->back()->with('success', 'Pesanan selesai! Silakan berikan ulasan produk.');
    }
}
