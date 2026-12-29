<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    /**
     * Determine whether the seller can update the product.
     */
    public function update(User $user, Product $product): bool
    {
        return $user->store?->id === $product->store_id;
    }

    /**
     * Determine whether the seller can delete the product.
     */
    public function delete(User $user, Product $product): bool
    {
        return $user->store?->id === $product->store_id;
    }
}
