<?php

namespace App\Policies;

use App\Models\Review;
use App\Models\User;

class ReviewPolicy
{
    /**
     * Determine whether the seller can post an official reply to the review.
     */
    public function reply(User $user, Review $review): bool
    {
        return $user->store?->id === $review->store_id && $review->seller_reply === null;
    }
}
