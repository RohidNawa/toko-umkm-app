<?php

namespace App\Policies;

use App\Models\Store;
use App\Models\User;

class StorePolicy
{
    /**
     * Determine whether the user can manage the given store.
     */
    public function manage(User $user, Store $store): bool
    {
        return $user->id === $store->user_id && $store->status === 'approved';
    }
}
