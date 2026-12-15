<?php

namespace App\Policies;

use App\Models\Rescue;
use App\Models\User;

class RescuePolicy
{
    /** The person who reserved it. */
    public function own(User $user, Rescue $rescue): bool
    {
        return $user->id === $rescue->user_id;
    }

    /** The shop handing it over. */
    public function handOver(User $user, Rescue $rescue): bool
    {
        return $user->partner?->id === $rescue->listing->partner_id;
    }
}
