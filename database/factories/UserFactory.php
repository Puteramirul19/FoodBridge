<?php

namespace Database\Factories;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<User> */
class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Test User',
            'email' => Str::lower(Str::random(12)).'@example.com',
            'phone' => '60115550'.str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT),
            'role' => Role::Rescuer,
            'password' => 'password',
        ];
    }

    public function admin(): static
    {
        return $this->state(['role' => Role::Admin]);
    }

    public function partner(): static
    {
        return $this->state(['role' => Role::Partner]);
    }
}
