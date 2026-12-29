<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\AddToCartRequest;
use App\Models\Cart;
use App\Models\CartItem;
use App\Services\CartService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(
        private readonly CartService $cartService
    ) {}

    /**
     * Display the customer's multi-store shopping cart.
     */
    public function index(Request $request): View
    {
        $cart = Cart::firstOrCreate(['user_id' => $request->user()->id]);
        $groupedItems = $cart->groupedByStore();

        return view('customer.cart.index', compact('cart', 'groupedItems'));
    }

    /**
     * Add a product variant to the customer's shopping cart.
     */
    public function store(AddToCartRequest $request): RedirectResponse
    {
        try {
            $this->cartService->addItem(
                $request->user(),
                $request->integer('product_variant_id'),
                $request->integer('qty')
            );
        } catch (DomainException $e) {
            return redirect()->back()->withErrors($e->getMessage());
        }

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    /**
     * Update the quantity of a cart item.
     */
    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        $this->authorize('manage', $cartItem);

        $validated = $request->validate(['qty' => ['required', 'integer', 'min:1']]);

        try {
            $this->cartService->updateItemQty($cartItem, (int) $validated['qty']);
        } catch (DomainException $e) {
            return redirect()->back()->withErrors($e->getMessage());
        }

        return redirect()->back()->with('success', 'Kuantitas keranjang diperbarui.');
    }

    /**
     * Toggle selection checkbox of a cart item for selective checkout.
     */
    public function toggleSelect(CartItem $cartItem): RedirectResponse
    {
        $this->authorize('manage', $cartItem);
        $this->cartService->toggleSelect($cartItem);

        return redirect()->back();
    }

    /**
     * Remove a cart item from the shopping cart.
     */
    public function destroy(CartItem $cartItem): RedirectResponse
    {
        $this->authorize('manage', $cartItem);
        $cartItem->delete();

        return redirect()->back()->with('success', 'Item dihapus dari keranjang.');
    }
}
