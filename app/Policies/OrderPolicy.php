<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    /**
     * Determine whether the user can view the order or download its invoice.
     */
    public function view(User $user, Order $order): bool
    {
        return $user->role === 'admin'
            || $user->id === $order->user_id
            || $user->store?->id === $order->store_id;
    }

    /**
     * Determine whether the buyer can cancel the unpaid order.
     */
    public function cancel(User $user, Order $order): bool
    {
        return $user->id === $order->user_id && $order->status === 'pending_payment';
    }

    /**
     * Determine whether the buyer can confirm receipt and complete the order.
     */
    public function complete(User $user, Order $order): bool
    {
        return $user->id === $order->user_id && $order->status === 'shipped';
    }

    /**
     * Determine whether the buyer can submit a complaint for the order.
     */
    public function complain(User $user, Order $order): bool
    {
        return $user->id === $order->user_id && $order->status === 'shipped';
    }

    /**
     * Determine whether the buyer can review items from the completed order.
     */
    public function review(User $user, Order $order): bool
    {
        return $user->id === $order->user_id && $order->status === 'completed';
    }

    /**
     * Determine whether the seller can manage the order belonging to their store.
     */
    public function manageBySeller(User $user, Order $order): bool
    {
        return $user->store?->id === $order->store_id;
    }
}
