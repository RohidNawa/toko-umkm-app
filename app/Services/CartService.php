<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ProductVariant;
use App\Models\User;
use DomainException;

class CartService
{
    /**
     * Validate and add a product variant to the customer's shopping cart.
     *
     * @throws DomainException
     */
    public function addItem(User $user, int $variantId, int $qty): CartItem
    {
        $variant = ProductVariant::with('product.store')->findOrFail($variantId);
        $store = $variant->product->store;

        if ($store->user_id === $user->id) {
            throw new DomainException('Anda tidak dapat membeli produk dari toko sendiri.');
        }

        if (! $store->isOpenForCheckout() || $variant->product->status !== 'active' || ! $variant->is_active) {
            throw new DomainException('Produk atau toko sedang tidak melayani pembelian.');
        }

        $cart = Cart::firstOrCreate(['user_id' => $user->id]);
        $existing = $cart->items()->where('product_variant_id', $variant->id)->first();
        $newQty = ($existing?->qty ?? 0) + $qty;

        if ($newQty > $variant->stock) {
            throw new DomainException('Stok varian produk tidak mencukupi.');
        }

        return $cart->items()->updateOrCreate(
            ['product_variant_id' => $variant->id],
            ['qty' => $newQty, 'is_selected' => true]
        );
    }

    /**
     * Update the quantity of a cart item after stock validation.
     *
     * @throws DomainException
     */
    public function updateItemQty(CartItem $cartItem, int $qty): CartItem
    {
        if ($qty > $cartItem->variant->stock) {
            throw new DomainException('Jumlah melebihi stok tersedia.');
        }

        $cartItem->update(['qty' => $qty]);

        return $cartItem;
    }

    /**
     * Toggle selection checkbox of a cart item for selective checkout.
     */
    public function toggleSelect(CartItem $cartItem): CartItem
    {
        $cartItem->update(['is_selected' => ! $cartItem->is_selected]);

        return $cartItem;
    }
}
