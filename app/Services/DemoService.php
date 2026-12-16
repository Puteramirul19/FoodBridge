<?php

namespace App\Services;

use App\Enums\RescueStatus;
use App\Enums\Role;
use App\Models\Rescue;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Session\Store;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * The public demo (DEMO_MODE=true): one-click accounts, and sample data that
 * starts afresh every day.
 */
class DemoService
{
    private const ADMIN = 'admin@example.com';

    private const GUEST_KEY = 'demo_guest';

    public static function enabled(): bool
    {
        return (bool) config('foodbridge.demo');
    }

    /** The first visit of the day resets the data, so no scheduler is needed. */
    public function resetIfDue(): void
    {
        if ($this->isFresh()) {
            return;
        }

        try {
            Cache::lock('demo:resetting', 60)->block(20, function () {
                // Someone else may have finished it while this visit waited.
                if (! $this->isFresh()) {
                    $this->reset();
                }
            });
        } catch (LockTimeoutException) {
            // Still running elsewhere. Yesterday's data is fine until it is done.
        }
    }

    public function account(Role $role, Store $session): User
    {
        return match ($role) {
            Role::Rescuer => $this->guest($session),
            Role::Partner => $this->shop($session),
            Role::Admin => User::where('email', self::ADMIN)->sole(),
        };
    }

    /** Read from the data itself: hosts may clear the cache on every start. */
    private function isFresh(): bool
    {
        return (bool) User::where('email', self::ADMIN)->first()?->updated_at->isToday();
    }

    private function reset(): void
    {
        // Every sample account is @example.com, so anything else is a real person.
        if (User::where('email', 'not like', '%@example.com')->exists()) {
            throw new RuntimeException('DEMO_MODE wipes the database every day, and this one has real accounts. Turn it off.');
        }

        DB::transaction(function () {
            User::query()->delete(); // Shops, listings and rescues go with them.
            app(DatabaseSeeder::class)->run();
        });
    }

    /** Each visitor gets their own account, so nobody uses up another's limit. */
    private function guest(Store $session): User
    {
        $guest = User::find($session->get(self::GUEST_KEY)) ?? User::factory()->create([
            'name' => 'Guest '.random_int(1000, 9999),
            'password' => Str::random(40),
        ]);
        $session->put(self::GUEST_KEY, $guest->id);

        return $guest;
    }

    /** The shop holding this visitor's reservation, so they can hand it over. */
    private function shop(Store $session): User
    {
        $rescue = Rescue::where('user_id', $session->get(self::GUEST_KEY))
            ->where('status', RescueStatus::Reserved)
            ->latest('id')
            ->first();

        return $rescue?->listing->partner->user ?? User::where('email', 'shop@example.com')->sole();
    }
}
