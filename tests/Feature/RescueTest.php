<?php

namespace Tests\Feature;

use App\Enums\ListingState;
use App\Enums\RescueStatus;
use App\Models\Listing;
use App\Models\Partner;
use App\Models\Rescue;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class RescueTest extends TestCase
{
    use RefreshDatabase;

    public function test_food_can_be_listed_reserved_and_collected(): void
    {
        $partner = Partner::factory()->create();
        $person = User::factory()->create();

        $this->actingAs($partner->user)->post(route('partner.listings.store'), [
            'title' => 'Ten loaves', 'category' => 'bakery', 'portions' => 10, 'max_per_person' => 3,
            'pickup_date' => today()->addDay()->format('Y-m-d'), 'from_time' => '18:00', 'until_time' => '20:00',
        ])->assertSessionHasNoErrors();
        $listing = $partner->listings()->sole();

        $this->actingAs($person)->post(route('rescues.store', $listing), ['portions' => 3])->assertSessionHasNoErrors();
        $rescue = $person->rescues()->sole();
        $this->assertSame(7, $listing->fresh()->portions_left);
        $this->get(route('rescues.show', $rescue))->assertOk()->assertSee($rescue->code);

        // Typed the way people type: lower case, with a space.
        $typed = Str::lower(substr($rescue->code, 0, 3).' '.substr($rescue->code, 3));
        $this->actingAs($partner->user)->post(route('partner.pickups.find'), ['code' => $typed])
            ->assertRedirect(route('partner.pickups.show', $rescue));
        $this->post(route('partner.pickups.collect', $rescue))->assertSessionHas('success');

        $this->assertSame(RescueStatus::Collected, $rescue->fresh()->state());
        $this->assertSame(7, $listing->fresh()->portions_left);
    }

    public function test_a_late_pickup_can_still_be_confirmed(): void
    {
        $rescue = Rescue::factory()->for(Listing::factory()->ended())->create();
        $this->assertSame(RescueStatus::Missed, $rescue->state());

        // Reading pages must never change or remove it.
        $this->get('/');
        $this->get(route('food.index'));
        $this->actingAs($rescue->listing->partner->user)->get(route('partner.dashboard'))->assertSee($rescue->code);
        $this->assertSame(RescueStatus::Reserved, $rescue->fresh()->status);

        $this->post(route('partner.pickups.collect', $rescue))->assertSessionHas('success');
        $this->assertSame(RescueStatus::Collected, $rescue->fresh()->state());
    }

    public function test_the_shop_is_warned_before_handing_over_early(): void
    {
        $rescue = Rescue::factory()->create();
        $page = route('partner.pickups.show', $rescue);
        $this->actingAs($rescue->listing->partner->user);

        $this->get($page)->assertSee(__('partner.early_title'));

        $this->travelTo($rescue->listing->pickup_from->addMinute());
        $this->get($page)->assertDontSee(__('partner.early_title'))->assertSee(trans_choice('partner.hand_over', $rescue->portions));
    }

    public function test_a_rescue_is_only_collected_once(): void
    {
        $rescue = Rescue::factory()->create();
        $this->actingAs($rescue->listing->partner->user);

        $this->post(route('partner.pickups.collect', $rescue))->assertSessionHas('success');
        $this->post(route('partner.pickups.collect', $rescue))->assertSessionHas('error');
    }

    public function test_cancelling_returns_the_portions_and_allows_reserving_again(): void
    {
        $listing = Listing::factory()->create(['portions' => 2]);
        $this->actingAs(User::factory()->create());

        $this->post(route('rescues.store', $listing), ['portions' => 2]);
        $this->assertSame(ListingState::Full, $listing->fresh()->state());

        $this->post(route('rescues.cancel', Rescue::sole()))->assertSessionHas('success');
        $this->assertSame(2, $listing->fresh()->portions_left);

        $this->post(route('rescues.cancel', Rescue::sole()))->assertSessionHas('error');
        $this->assertSame(2, $listing->fresh()->portions_left);

        $this->post(route('rescues.store', $listing), ['portions' => 1])->assertSessionHas('success');
    }

    public function test_reservation_limits(): void
    {
        $person = User::factory()->create();
        $this->actingAs($person);
        $reserve = fn (Listing $listing, $portions) => $this->post(route('rescues.store', $listing), ['portions' => $portions]);

        $reserve(Listing::factory()->create(['max_per_person' => 2]), 3)->assertSessionHas('error');
        $reserve(Listing::factory()->create(['portions' => 5, 'portions_left' => 1]), 2)->assertSessionHas('error');
        $reserve(Listing::factory()->create(), 0)->assertSessionHasErrors('portions');
        $reserve(Listing::factory()->ended()->create(), 1)->assertSessionHas('error');
        $reserve(Listing::factory()->create(['withdrawn_at' => now()]), 1)->assertSessionHas('error');
        $reserve(Listing::factory()->for(Partner::factory()->pending())->create(), 1)->assertSessionHas('error');
        $this->assertSame(0, Rescue::count());

        $listing = Listing::factory()->create();
        $reserve($listing, 1)->assertSessionHas('success');
        $reserve($listing, 1)->assertSessionHas('error');

        Rescue::factory()->count(config('foodbridge.max_upcoming_rescues') - 1)->for($person)->create();
        $reserve(Listing::factory()->create(), 1)->assertSessionHas('error');
    }

    public function test_people_cannot_touch_each_others_rescues(): void
    {
        $rescue = Rescue::factory()->create();

        $this->actingAs(User::factory()->create());
        $this->get(route('rescues.show', $rescue))->assertForbidden();
        $this->post(route('rescues.cancel', $rescue))->assertForbidden();

        $this->actingAs(Partner::factory()->create()->user);
        $this->post(route('partner.pickups.find'), ['code' => $rescue->code])->assertSessionHasErrors('code');
        $this->get(route('partner.pickups.show', $rescue))->assertForbidden();
        $this->post(route('partner.pickups.collect', $rescue))->assertForbidden();
        $this->get(route('partner.listings.show', $rescue->listing))->assertForbidden();

        $this->assertSame(RescueStatus::Reserved, $rescue->fresh()->status);
    }
}
