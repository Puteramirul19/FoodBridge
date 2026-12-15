<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DonationFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_food_can_be_donated_reserved_and_picked_up(): void
    {
        $donor = $this->createUser('donor');
        $recipient = $this->createUser('recipient');
        $tomorrow = now()->addDay()->toDateString();

        // Donate
        $this->actingAs($donor)
            ->post(route('donor.donations.store'), [
                'food_category' => 'bread_rice',
                'food_description' => 'Ten loaves of bread',
                'estimated_servings' => 10,
                'best_before' => $tomorrow,
                'donation_type' => 'direct',
                'pickup_location' => '1 Test Street',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('donor.donations.index'));

        $donation = $donor->donations()->sole();
        $this->assertSame('available', $donation->status);

        // Reserve
        $this->actingAs($recipient)
            ->post(route('recipient.donations.accept', $donation), [
                'pickup_date' => $tomorrow,
                'pickup_time' => '10:30',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('recipient.reservations'));

        $reservation = $recipient->reservations()->sole();
        $this->assertSame('pending', $reservation->status);
        $this->assertSame($donation->id, $reservation->donation_id);
        $this->assertSame('reserved', $donation->fresh()->status);

        // Confirm pickup
        $this->actingAs($donor)
            ->from(route('donor.pending-pickups'))
            ->post(route('donor.confirm-pickup', $reservation))
            ->assertRedirect(route('donor.pending-pickups'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('reservations', ['id' => $reservation->id, 'status' => 'completed']);
        $this->assertDatabaseHas('donations', ['id' => $donation->id, 'status' => 'completed']);
    }

    private function createUser(string $role): User
    {
        // fresh() loads is_active, which the database sets by default.
        return User::create([
            'name' => "Test {$role}",
            'email' => "{$role}@example.test",
            'phone_number' => '60123456789',
            'role' => $role,
            'password' => Hash::make('password'),
        ])->fresh();
    }
}
