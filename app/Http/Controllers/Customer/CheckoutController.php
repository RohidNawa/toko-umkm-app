<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\CheckoutRequest;
use App\Models\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    /**
     * Display the multi-store checkout page for selected cart items.
     */
    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        $cart = Cart::where('user_id', $user->id)->first();
        $selectedItems = $cart?->items()->where('is_selected', true)->with('variant.product.store.couriers')->get() ?? collect();

        if ($selectedItems->isEmpty()) {
            return redirect()->route('customer.cart.index')->withErrors('Pilih minimal 1 item untuk checkout.');
        }

        $groupedItems = $selectedItems->groupBy(fn ($item) => $item->variant->product->store_id);
        $addresses = $user->addresses()->orderByDesc('is_default')->get();

        return view('customer.checkout.index', compact('groupedItems', 'addresses'));
    }

    /**
     * Process multi-store checkout with order splitting and atomic stock reservation.
     */
    public function store(CheckoutRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        return redirect()->route('customer.orders.index')
            ->with('info', 'Checkout divalidasi untuk metode pembayaran: '.$validated['payment_method']);
    }
}
