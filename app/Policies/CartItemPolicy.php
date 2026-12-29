<?php

namespace App\Policies;

use App\Models\CartItem;
use App\Models\User;

class CartItemPolicy
{
    /**
     * Determine whether the user can modify or delete the cart item.
     */
    public function manage(User $user, CartItem $cartItem): bool
    {
        return $user->id === $cartItem->cart?->user_id;
    }
}
