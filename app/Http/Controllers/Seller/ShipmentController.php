<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\Seller\ShipOrderRequest;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;

class ShipmentController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService
    ) {}

    /**
     * Record courier tracking number and mark order as shipped.
     */
    public function ship(ShipOrderRequest $request, Order $order): RedirectResponse
    {
        $this->authorize('manageBySeller', $order);

        $this->orderService->shipOrder($order, $request->validated());

        return redirect()->back()->with('success', 'Nomor resi tersimpan dan pesanan berstatus Dikirim.');
    }
}
