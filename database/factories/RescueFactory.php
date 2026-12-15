<?php

namespace Database\Factories;

use App\Models\Listing;
use App\Models\Rescue;
use App\Models\User;
use App\Support\PickupCode;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Does not touch the listing's portions_left; set that yourself if it matters.
 *
 * @extends Factory<Rescue>
 */
class RescueFactory extends Factory
{
    public function definition(): array
    {
        return [
            'listing_id' => Listing::factory(),
            'user_id' => User::factory(),
            'code' => PickupCode::random(),
            'portions' => 1,
        ];
    }
}
