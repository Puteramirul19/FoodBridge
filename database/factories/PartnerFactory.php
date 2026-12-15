<?php

namespace Database\Factories;

use App\Enums\PartnerType;
use App\Models\Partner;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Partner> */
class PartnerFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->partner(),
            'name' => 'Test Bakery',
            'type' => PartnerType::Bakery,
            'area' => 'Bangsar',
            'address' => '1 Jalan Contoh, Bangsar',
            'phone' => '60355500000',
            'approved_at' => now(),
        ];
    }

    public function pending(): static
    {
        return $this->state(['approved_at' => null]);
    }
}
