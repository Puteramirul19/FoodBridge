<?php

namespace App\Services;

use App\Enums\RescueStatus;
use App\Enums\Role;
use App\Exceptions\RescueException;
use App\Models\Listing;
use App\Models\Rescue;
use App\Models\User;
use App\Notifications\RescueCancelledByShop;
use App\Support\PickupCode;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Every rule about reserving, cancelling and collecting food.
 *
 * Each change locks the listing row first. Two people can never take the same
 * portion, and a rescue can only be closed once.
 */
class RescueService
{
    public function reserve(Listing $listing, User $user, int $portions): Rescue
    {
        return DB::transaction(function () use ($listing, $user, $portions) {
            // Locking the person too keeps the limit below honest.
            User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $listing = $this->lock($listing->id);

            if (! $listing->isLive() || ! $listing->partner->isVisible()) {
                throw new RescueException(__('messages.listing_closed'));
            }

            if ($portions > $listing->max_per_person) {
                throw new RescueException(trans_choice('messages.max_per_person', $listing->max_per_person));
            }

            if ($portions > $listing->portions_left) {
                throw new RescueException($listing->portions_left
                    ? trans_choice('messages.only_left', $listing->portions_left)
                    : __('messages.listing_closed'));
            }

            if ($listing->rescues()->whereBelongsTo($user)->where('status', '!=', RescueStatus::Cancelled)->exists()) {
                throw new RescueException(__('messages.already_reserved'));
            }

            $limit = config('foodbridge.max_upcoming_rescues');

            if ($user->rescues()->upcoming()->count() >= $limit) {
                throw new RescueException(trans_choice('messages.too_many_rescues', $limit));
            }

            $rescue = $listing->rescues()->create([
                'user_id' => $user->id,
                'portions' => $portions,
                'code' => $this->newCode(),
            ]);

            $listing->decrement('portions_left', $portions);

            return $rescue;
        });
    }

    /** Cancelled by the person who reserved it. */
    public function cancel(Rescue $rescue): void
    {
        DB::transaction(function () use ($rescue) {
            $listing = $this->lock($rescue->listing_id);
            $rescue->refresh();

            if ($rescue->status !== RescueStatus::Reserved || ! $listing->isLive()) {
                throw new RescueException(__('messages.rescue_closed'));
            }

            $this->close($rescue, RescueStatus::Cancelled);
            $listing->increment('portions_left', $rescue->portions);
        });
    }

    /**
     * Handed over by the shop. Allowed after the window closes, because shops
     * often confirm late and the food really was collected.
     */
    public function collect(Rescue $rescue): void
    {
        DB::transaction(function () use ($rescue) {
            $this->lock($rescue->listing_id);
            $rescue->refresh();

            if ($rescue->status !== RescueStatus::Reserved) {
                throw new RescueException(__('messages.rescue_closed'));
            }

            $this->close($rescue, RescueStatus::Collected);
        });
    }

    /** Takes a listing down and tells everyone who had reserved from it. */
    public function withdraw(Listing $listing): void
    {
        $cancelled = DB::transaction(function () use ($listing): Collection {
            $listing = $this->lock($listing->id);

            if (! $listing->isLive()) {
                throw new RescueException(__('messages.listing_closed'));
            }

            $rescues = $listing->rescues()->where('status', RescueStatus::Reserved)->with('user', 'listing.partner')->get();
            $rescues->each(fn (Rescue $rescue) => $this->close($rescue, RescueStatus::Cancelled));
            $listing->forceFill([
                'withdrawn_at' => now(),
                'portions_left' => $listing->portions_left + $rescues->sum('portions'),
            ])->save();

            return $rescues;
        });

        // After the response, so a slow mail server never holds up the shop.
        foreach ($cancelled as $rescue) {
            defer(fn () => $rescue->user->notify(new RescueCancelledByShop($rescue)));
        }
    }

    /** Frees whatever a suspended account is holding. */
    public function releaseFor(User $user): void
    {
        if ($user->role === Role::Partner) {
            $user->partner->listings()->live()->get()->each($this->withdraw(...));
        } else {
            $user->rescues()->upcoming()
                ->whereHas('listing', fn ($listing) => $listing->live())
                ->get()->each($this->cancel(...));
        }
    }

    private function lock(int $listingId): Listing
    {
        return Listing::whereKey($listingId)->lockForUpdate()->firstOrFail();
    }

    private function close(Rescue $rescue, RescueStatus $status): void
    {
        $rescue->forceFill(['status' => $status, 'closed_at' => now()])->save();
    }

    private function newCode(): string
    {
        do {
            $code = PickupCode::random();
        } while (Rescue::where('code', $code)->exists());

        return $code;
    }
}
