<?php

namespace App\Policies;

use App\Models\Complaint;
use App\Models\User;

class ComplaintPolicy
{
    /**
     * Determine whether the seller can respond to the complaint.
     */
    public function respond(User $user, Complaint $complaint): bool
    {
        return $user->store?->id === $complaint->store_id;
    }
}
