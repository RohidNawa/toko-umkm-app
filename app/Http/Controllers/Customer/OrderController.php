<?php

namespace App\Http\Controllers\Customer;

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

        $this->orderService->cancelByCustomer($order, $validated['cancellation_reason']);

        return redirect()->back()->with('success', 'Pesanan berhasil dibatalkan dan stok dikembalikan.');
    }

    /**
     * Confirm order receipt and mark the order as completed.
     */
    public function complete(Order $order): RedirectResponse
    {
        $this->authorize('complete', $order);

        $this->orderService->completeByCustomer($order);

        return redirect()->back()->with('success', 'Pesanan selesai! Silakan berikan ulasan produk.');
    }
}
