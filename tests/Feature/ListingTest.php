<?php

namespace Tests\Feature;

use App\Enums\Diet;
use App\Enums\ListingState;
use App\Enums\RescueStatus;
use App\Models\Listing;
use App\Models\Partner;
use App\Models\Rescue;
use App\Notifications\RescueCancelledByShop;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ListingTest extends TestCase
{
    use RefreshDatabase;

    private function form(array $changes = []): array
    {
        return [
            'title' => 'Loaves', 'category' => 'bakery', 'portions' => 10, 'max_per_person' => 2,
            'pickup_date' => today()->addDay()->format('Y-m-d'), 'from_time' => '18:00', 'until_time' => '20:00',
            ...$changes,
        ];
    }

    public function test_the_public_only_sees_food_they_can_reserve(): void
    {
        Listing::factory()->create(['title' => 'Open food']);
        Listing::factory()->ended()->create(['title' => 'Ended food']);
        Listing::factory()->create(['title' => 'Full food', 'portions_left' => 0]);
        Listing::factory()->create(['title' => 'Withdrawn food', 'withdrawn_at' => now()]);
        Listing::factory()->for(Partner::factory()->pending())->create(['title' => 'Unapproved food']);

        $this->get(route('food.index'))->assertSee('Open food')->assertDontSee(['Ended food', 'Full food', 'Withdrawn food', 'Unapproved food']);
    }

    public function test_filters(): void
    {
        Listing::factory()->create(['title' => 'Halal rice', 'diets' => [Diet::HalalCertified]]);
        Listing::factory()->for(Partner::factory()->state(['area' => 'Cheras']))->create(['title' => 'Plain buns']);

        $this->get(route('food.index', ['diet' => 'halal']))->assertSee('Halal rice')->assertDontSee('Plain buns');
        $this->get(route('food.index', ['area' => 'Cheras']))->assertSee('Plain buns')->assertDontSee('Halal rice');
        $this->get(route('food.index', ['q' => 'bun']))->assertSee('Plain buns')->assertDontSee('Halal rice');
        $this->get(route('food.index', ['category' => 'nonsense']))->assertOk()->assertSee('Plain buns');
    }

    public function test_pickup_window_rules(): void
    {
        $this->actingAs(Partner::factory()->create()->user);
        $store = fn (array $changes) => $this->post(route('partner.listings.store'), $this->form($changes));

        $store(['pickup_date' => today()->subDay()->format('Y-m-d')])->assertSessionHasErrors('pickup_date');
        $store(['from_time' => '06:00', 'until_time' => '20:00'])->assertSessionHasErrors('until_time');
        $store(['max_per_person' => 11])->assertSessionHasErrors('max_per_person');
        $this->assertSame(0, Listing::count());

        // Ending after midnight rolls over to the next day.
        $store(['from_time' => '22:00', 'until_time' => '00:30'])->assertSessionHasNoErrors();
        $this->assertTrue(Listing::sole()->pickup_until->isSameDay(today()->addDays(2)));
    }

    public function test_editing_respects_existing_reservations(): void
    {
        $listing = Listing::factory()->create(['portions' => 10, 'portions_left' => 6]);
        $window = $listing->fresh()->pickup_from;
        $this->actingAs($listing->partner->user);

        $this->put(route('partner.listings.update', $listing), $this->form(['portions' => 3]))->assertSessionHasErrors('portions');
        $this->put(route('partner.listings.update', $listing), $this->form(['portions' => 5]))->assertSessionHasNoErrors();

        $listing->refresh();
        $this->assertSame([5, 1], [$listing->portions, $listing->portions_left]);
        $this->assertEquals($window, $listing->pickup_from);
    }

    public function test_taking_a_listing_down_cancels_and_tells_people(): void
    {
        Notification::fake();
        $this->withoutDefer();
        $listing = Listing::factory()->create(['portions' => 10, 'portions_left' => 8]);
        $rescue = Rescue::factory()->for($listing)->create(['portions' => 2]);

        $this->actingAs($listing->partner->user)->post(route('partner.listings.withdraw', $listing))->assertSessionHas('success');

        $this->assertSame(ListingState::Withdrawn, $listing->fresh()->state());
        $this->assertSame(RescueStatus::Cancelled, $rescue->fresh()->status);
        Notification::assertSentTo($rescue->user, RescueCancelledByShop::class,
            fn ($notification) => str_contains($notification->toMail()->render(), $listing->title));
    }

    public function test_photos_are_shrunk_and_replaced(): void
    {
        Storage::fake('public');
        $partner = Partner::factory()->create();
        $this->actingAs($partner->user)
            ->post(route('partner.listings.store'), $this->form(['photo' => UploadedFile::fake()->image('a.jpg', 2400, 1200)]))
            ->assertSessionHasNoErrors();

        $listing = $partner->listings()->sole();
        Storage::disk('public')->assertExists($listing->photo_path);
        $this->assertSame(1200, getimagesizefromstring(Storage::disk('public')->get($listing->photo_path))[0]);

        $old = $listing->photo_path;
        $this->put(route('partner.listings.update', $listing), $this->form(['photo' => UploadedFile::fake()->image('b.png')]));
        Storage::disk('public')->assertMissing($old);

        $this->post(route('partner.listings.store'), $this->form(['photo' => UploadedFile::fake()->create('evil.php', 10)]))->assertSessionHasErrors('photo');
    }
}
