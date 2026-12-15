<?php

namespace App\Policies;

use App\Models\Listing;
use App\Models\User;

class ListingPolicy
{
    public function manage(User $user, Listing $listing): bool
    {
        return $user->partner?->id === $listing->partner_id;
    }

    /** Edit or withdraw, while it is still running. */
    public function change(User $user, Listing $listing): bool
    {
        return $this->manage($user, $listing) && $listing->isLive();
    }
}
