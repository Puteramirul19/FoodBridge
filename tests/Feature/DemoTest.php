<?php

namespace Tests\Feature;

use App\Enums\RescueStatus;
use App\Models\Listing;
use App\Models\Partner;
use App\Models\Rescue;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use RuntimeException;
use Tests\TestCase;

class DemoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['foodbridge.demo' => true]);
    }

    public function test_it_is_off_unless_turned_on(): void
    {
        config(['foodbridge.demo' => false]);
        User::factory()->create();

        $this->get('/')->assertOk()->assertDontSee(__('demo.daily'));
        $this->post(route('demo.login', 'admin'))->assertNotFound();
        $this->assertSame(1, User::count());
    }

    public function test_the_first_visit_of_each_day_starts_afresh(): void
    {
        $this->get(route('food.index'))->assertOk()->assertSee('Sourdough and wholemeal loaves');
        $first = User::pluck('id');

        $this->post(route('demo.login', 'rescuer'));
        $this->get('/')->assertOk();
        $this->assertSame($first->count() + 1, User::count());

        // A restart clears the cache. That must not wipe the day's visitors.
        cache()->flush();
        $this->get('/')->assertOk();
        $this->assertSame($first->count() + 1, User::count());

        $this->travel(1)->days();
        auth()->forgetGuards(); // Read the user again, as a real request would.
        $this->get(route('food.index'))->assertOk()->assertSee('Sourdough and wholemeal loaves');
        $this->assertSame($first->count(), User::count());
        $this->assertEmpty($first->intersect(User::pluck('id')));
        $this->get(route('rescues.index'))->assertRedirect(route('login'));
    }

    public function test_it_never_wipes_real_accounts(): void
    {
        $real = User::factory()->create(['email' => 'someone@gmail.com']);

        $this->withoutExceptionHandling();
        try {
            $this->get('/');
            $this->fail('The reset should have been refused.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('real accounts', $e->getMessage());
        }
        $this->assertModelExists($real);
    }

    public function test_one_visitor_can_follow_a_reservation_through_both_sides(): void
    {
        $this->get('/');
        $listing = Listing::where('title', 'Nasi lemak with sambal')->available()->sole();

        $this->get(route('rescues.create', $listing))->assertRedirect(route('login'));
        $this->post(route('demo.login', 'rescuer'))->assertRedirect(route('rescues.create', $listing));
        $this->post(route('rescues.store', $listing), ['portions' => 1])->assertSessionHas('success');
        $rescue = Rescue::latest('id')->first();

        // Not the default shop: the one that has this reservation.
        $this->post(route('demo.login', 'partner'))->assertRedirect(route('dashboard'));
        $this->post(route('partner.pickups.find'), ['code' => $rescue->code])->assertRedirect(route('partner.pickups.show', $rescue));
        $this->post(route('partner.pickups.collect', $rescue))->assertSessionHas('success');

        $this->post(route('demo.login', 'admin'));
        $this->get(route('admin.dashboard'))->assertOk();

        $this->post(route('demo.login', 'rescuer'));
        $this->get(route('rescues.show', $rescue))->assertOk();
        $this->assertSame(RescueStatus::Collected, $rescue->fresh()->status);
    }

    public function test_risky_actions_are_locked(): void
    {
        $this->get('/');
        $users = User::count();
        $this->post(route('register'), ['email' => 'real@gmail.com'])->assertSessionHas('error');
        $this->post(route('register.shop'), [])->assertSessionHas('error');
        $this->post(route('password.email'), ['email' => 'shop@example.com'])->assertSessionHas('error');
        $this->assertSame($users, User::count());

        $this->post(route('demo.login', 'partner'));
        $listing = Partner::where('name', 'Roti Pagi')->sole()->listings()->live()->first();
        $this->put(route('profile.password'), [])->assertSessionHas('error');
        $this->put(route('profile.update'), [])->assertSessionHas('error');
        $this->put(route('partner.shop.update'), [])->assertSessionHas('error');
        $this->post(route('partner.listings.withdraw', $listing))->assertSessionHas('error');
        $this->assertNull($listing->fresh()->withdrawn_at);
        $this->post(route('partner.listings.store'), ['photo' => UploadedFile::fake()->image('a.jpg')])->assertSessionHasErrors('photo');

        $this->post(route('demo.login', 'admin'));
        $this->put(route('admin.accounts.status', $listing->partner->user), ['is_active' => 0])->assertSessionHas('error');
        $this->assertTrue($listing->partner->user->fresh()->is_active);
    }

    public function test_language_stays_with_the_visitor(): void
    {
        $this->get('/');
        $this->post(route('demo.login', 'partner'));
        $this->post(route('locale'), ['locale' => 'ms']);

        $this->get(route('profile.edit'))->assertSee(__('demo.page_locked', locale: 'ms'));
        $this->assertNull(User::where('email', 'shop@example.com')->sole()->locale);
    }
}
