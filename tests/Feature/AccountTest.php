<?php

namespace Tests\Feature;

use App\Enums\RescueStatus;
use App\Enums\Role;
use App\Models\Listing;
use App\Models\Partner;
use App\Models\Rescue;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    private const PERSON = [
        'name' => 'Aina', 'email' => 'aina@example.com', 'phone' => '012-345 6789',
        'password' => 'long-enough', 'password_confirmation' => 'long-enough',
    ];

    public function test_signing_up_cannot_grant_a_role(): void
    {
        $this->post(route('register'), [...self::PERSON, 'role' => 'admin', 'is_active' => 1])->assertRedirect(route('dashboard'));

        $user = User::sole();
        $this->assertSame(Role::Rescuer, $user->role);
        $this->assertSame('60123456789', $user->phone);
    }

    public function test_a_new_shop_is_hidden_until_approved(): void
    {
        $this->post(route('register.shop'), [
            ...self::PERSON, 'shop_name' => 'Kopi Sudut', 'type' => 'cafe', 'area' => 'Cheras',
            'address' => '1 Jalan Contoh', 'shop_phone' => '03-5550 1234',
        ])->assertSessionHasNoErrors();
        $partner = Partner::sole();
        $this->get(route('shops.show', $partner))->assertNotFound();

        $this->post(route('admin.shops.approve', $partner))->assertRedirect(route('dashboard'));
        $this->assertNull($partner->fresh()->approved_at);

        $this->actingAs(User::factory()->admin()->create())->post(route('admin.shops.approve', $partner))->assertSessionHas('success');
        $this->get(route('shops.show', $partner))->assertOk();
    }

    public function test_login_is_limited_and_returns_to_the_food(): void
    {
        $user = User::factory()->create();
        $listing = Listing::factory()->create();

        $this->get(route('rescues.create', $listing))->assertRedirect(route('login'));
        $this->post(route('login'), ['email' => $user->email, 'password' => 'password'])->assertRedirect(route('rescues.create', $listing));
        $this->get(route('rescues.create', $listing))->assertRedirect(route('food.show', $listing));
        $this->post(route('logout'));

        foreach (range(1, 5) as $ignored) {
            $this->post(route('login'), ['email' => $user->email, 'password' => 'wrong']);
        }
        $this->post(route('login'), ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_password_reset(): void
    {
        Notification::fake();
        $user = User::factory()->create();
        $this->post(route('password.email'), ['email' => $user->email])->assertSessionHas('success');
        $this->post(route('password.email'), ['email' => 'nobody@example.com'])->assertSessionHas('success');

        Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user) {
            $this->post(route('password.update'), [
                'token' => $notification->token, 'email' => $user->email, 'password' => 'new-password', 'password_confirmation' => 'new-password',
            ])->assertRedirect(route('login'));

            return true;
        });
        $this->assertTrue(auth()->validate(['email' => $user->email, 'password' => 'new-password']));
    }

    public function test_suspending_frees_what_they_held(): void
    {
        $admin = User::factory()->admin()->create();
        $listing = Listing::factory()->create(['portions' => 5, 'portions_left' => 4]);
        $rescue = Rescue::factory()->for($listing)->create();
        $suspend = fn (User $user) => $this->actingAs($admin)->put(route('admin.accounts.status', $user), ['is_active' => 0]);

        $suspend($rescue->user)->assertSessionHas('success');
        $this->assertSame(RescueStatus::Cancelled, $rescue->fresh()->status);
        $this->assertSame(5, $listing->fresh()->portions_left);

        $suspend($listing->partner->user)->assertSessionHas('success');
        $this->assertNotNull($listing->fresh()->withdrawn_at);
        $this->get(route('food.show', $listing))->assertNotFound();

        $suspend($admin)->assertForbidden();
        $this->actingAs($rescue->user->fresh())->get(route('rescues.index'))->assertRedirect(route('login'));
    }

    public function test_the_export_cannot_smuggle_formulas(): void
    {
        Rescue::factory()->for(Listing::factory()->state(['title' => '=1+1']))->create();

        $csv = $this->actingAs(User::factory()->admin()->create())->get(route('admin.export'))->assertOk()->streamedContent();
        $this->assertStringContainsString("'=1+1", $csv);
    }
}
