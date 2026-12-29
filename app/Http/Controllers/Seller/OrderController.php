<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService
    ) {}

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

        $this->orderService->processBySeller($order);

        return redirect()->back()->with('success', 'Pesanan sedang diproses.');
    }

    /**
     * Reject a paid or processing order and restore variant stock.
     */
    public function reject(Request $request, Order $order): RedirectResponse
    {
        $this->authorize('manageBySeller', $order);
        $validated = $request->validate(['cancellation_reason' => ['required', 'string', 'max:255']]);

        $this->orderService->rejectBySeller($order, $validated['cancellation_reason']);

        return redirect()->back()->with('success', 'Pesanan ditolak dan stok dikembalikan.');
    }
}
