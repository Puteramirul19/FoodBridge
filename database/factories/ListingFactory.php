<?php

namespace Database\Factories;

use App\Enums\FoodCategory;
use App\Models\Listing;
use App\Models\Partner;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Listing> */
class ListingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'partner_id' => Partner::factory(),
            'title' => 'Loaves of bread',
            'category' => FoodCategory::Bakery,
            'portions' => 10,
            'portions_left' => fn (array $listing) => $listing['portions'],
            'max_per_person' => 3,
            'pickup_from' => now()->addHour(),
            'pickup_until' => now()->addHours(3),
        ];
    }

    public function ended(): static
    {
        return $this->state(['pickup_from' => now()->subHours(5), 'pickup_until' => now()->subHour()]);
    }
}
