<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\AddToCartRequest;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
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
        $user = $request->user();
        $variant = ProductVariant::with('product.store')->findOrFail($request->integer('product_variant_id'));
        $store = $variant->product->store;

        if ($store->user_id === $user->id) {
            return redirect()->back()->withErrors('Anda tidak dapat membeli produk dari toko sendiri.');
        }

        if (! $store->isOpenForCheckout() || $variant->product->status !== 'active' || ! $variant->is_active) {
            return redirect()->back()->withErrors('Produk atau toko sedang tidak melayani pembelian.');
        }

        $cart = Cart::firstOrCreate(['user_id' => $user->id]);
        $existing = $cart->items()->where('product_variant_id', $variant->id)->first();
        $newQty = ($existing?->qty ?? 0) + $request->integer('qty');

        if ($newQty > $variant->stock) {
            return redirect()->back()->withErrors('Stok varian produk tidak mencukupi.');
        }

        $cart->items()->updateOrCreate(
            ['product_variant_id' => $variant->id],
            ['qty' => $newQty, 'is_selected' => true]
        );

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    /**
     * Update the quantity of a cart item.
     */
    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        $this->authorize('manage', $cartItem);

        $validated = $request->validate(['qty' => ['required', 'integer', 'min:1']]);
        if ($validated['qty'] > $cartItem->variant->stock) {
            return redirect()->back()->withErrors('Jumlah melebihi stok tersedia.');
        }

        $cartItem->update(['qty' => $validated['qty']]);

        return redirect()->back()->with('success', 'Kuantitas keranjang diperbarui.');
    }

    /**
     * Toggle selection checkbox of a cart item for selective checkout.
     */
    public function toggleSelect(CartItem $cartItem): RedirectResponse
    {
        $this->authorize('manage', $cartItem);
        $cartItem->update(['is_selected' => ! $cartItem->is_selected]);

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
