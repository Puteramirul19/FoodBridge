<?php

namespace Database\Seeders;

use App\Enums\Allergen;
use App\Enums\Diet;
use App\Enums\FoodCategory as Food;
use App\Enums\PartnerType;
use App\Enums\RescueStatus;
use App\Models\Listing;
use App\Models\Partner;
use App\Models\Rescue;
use App\Models\User;
use App\Services\DemoService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

/** Made-up shops, people and six months of activity. */
class DatabaseSeeder extends Seeder
{
    private string $password;

    public function run(): void
    {
        // Demo visitors sign in with one click, so nobody needs the password.
        $password = DemoService::enabled() ? Str::random(40) : config('foodbridge.demo_password');

        if (app()->isProduction() && blank($password)) {
            throw new RuntimeException('Set DEMO_PASSWORD before adding sample accounts to a live site.');
        }

        // Hashed once here: hashing it for every account is slow.
        $this->password = Hash::make($password ?: 'password');

        DB::transaction(fn () => $this->seed());
    }

    private function seed(): void
    {
        User::factory()->admin()->create($this->account('Admin', 'admin@example.com'));

        $bakery = $this->shop('Roti Pagi', PartnerType::Bakery, 'Bangsar', 'shop@example.com', 'Neighbourhood bakery. Everything is baked in the morning, so evenings are when we have bread to share.');
        $caterer = $this->shop('Dapur Kak Long', PartnerType::Caterer, 'Kampung Baru', 'dapur@example.com', 'Home-style catering for offices and weddings. We often cook a little too much.');
        $grocer = $this->shop('Pasar Hijau', PartnerType::Grocer, 'Petaling Jaya', 'pasar@example.com', 'Fruit, vegetables and chilled goods.');
        $this->shop('Kopi Sudut', PartnerType::Cafe, 'Cheras', 'kopi@example.com', 'Small corner cafe.', approved: false);

        $people = collect([['Aina', 'aina@example.com'], ['Wei Jie', 'weijie@example.com'], ['Priya', 'priya@example.com'], ['Farid', 'farid@example.com']])
            ->map(fn ($person) => User::factory()->create($this->account(...$person)));

        // shop, title, category, portions, max per person, diets, allergens, description
        $foods = [
            [$bakery, 'Sourdough and wholemeal loaves', Food::Bakery, 14, 2, [Diet::NoPork, Diet::Vegetarian], [Allergen::Gluten], 'Baked this morning. Freezes well for up to a month.'],
            [$caterer, 'Nasi lemak with sambal', Food::Meals, 30, 4, [Diet::HalalCertified], [Allergen::Egg, Allergen::Nuts, Allergen::Seafood], 'Individually packed. Best eaten tonight.'],
            [$grocer, 'Mixed vegetable box', Food::Produce, 12, 1, [Diet::Vegetarian], [], 'Carrots, cabbage and kangkung. A bit bruised, still good.'],
            [$bakery, 'Butter croissants', Food::Bakery, 18, 3, [Diet::NoPork, Diet::Vegetarian], [Allergen::Gluten, Allergen::Dairy, Allergen::Egg], 'Warm them for five minutes and they are as good as new.'],
            [$grocer, 'Fresh milk and eggs', Food::Dairy, 8, 1, [Diet::Vegetarian], [Allergen::Dairy, Allergen::Egg], 'Close to the date on the pack. Bring a cooler bag.'],
            [$caterer, 'Chicken curry and rice', Food::Meals, 25, 3, [Diet::HalalCertified], [], 'Cooked for an event today. Bring your own container if you can.'],
            [$grocer, 'Canned sardines and beans', Food::Pantry, 20, 4, [Diet::NoPork], [Allergen::Seafood], 'Dented tins, all sealed.'],
        ];

        $this->history($foods, $people);

        // Open now: pickup windows this evening, tomorrow and the day after.
        $evening = now()->hour < 20 ? today()->setTime(18, 0) : today()->addDay()->setTime(18, 0);
        $open = collect($foods)->map(fn ($food, $i) => $this->listing($food,
            $evening->copy()->addDays(intdiv($i, 3))->addMinutes($i % 3 * 30), now()->subHours($i + 1)));

        foreach ([[0, 0, 2], [0, 1, 1], [1, 0, 3], [1, 2, 2], [1, 3, 4], [2, 1, 1], [3, 2, 3]] as [$listing, $person, $portions]) {
            $this->rescue($open[$listing], $people[$person], $portions);
        }
    }

    private function history(array $foods, $people): void
    {
        $start = today()->startOfMonth()->subMonths(5);

        foreach (range(0, 5) as $month) {
            // Busier every month; stops at yesterday.
            foreach (range(0, 4 + $month * 2) as $i) {
                $from = $start->copy()->addMonths($month)->addDays($i * 2)->setTime(18, 0);

                if ($from->gte(today())) {
                    break;
                }

                $listing = $this->listing($foods[($month + $i) % count($foods)], $from, $from->copy()->subHours(5));

                foreach ($people as $n => $person) {
                    $missed = ($month * 7 + $i * 3 + $n) % 11 === 0;
                    $this->rescue($listing, $person, min($listing->max_per_person, 1 + ($i + $n) % 3), $missed ? RescueStatus::Reserved : RescueStatus::Collected);
                }
            }
        }
    }

    private function account(string $name, string $email): array
    {
        return ['name' => $name, 'email' => $email, 'password' => $this->password, 'created_at' => today()->subMonths(6)];
    }

    private function shop(string $name, PartnerType $type, string $area, string $email, string $about, bool $approved = true): Partner
    {
        return Partner::factory()->create([
            'user_id' => User::factory()->partner()->create($this->account($name, $email))->id,
            'name' => $name, 'type' => $type, 'area' => $area, 'about' => $about,
            'address' => '12 Jalan Contoh, '.$area,
            'approved_at' => $approved ? today()->subMonths(6) : null,
        ]);
    }

    private function listing(array $food, Carbon $from, Carbon $createdAt): Listing
    {
        [$shop, $title, $category, $portions, $max, $diets, $allergens, $description] = $food;

        return Listing::factory()->create([
            'partner_id' => $shop->id, 'title' => $title, 'category' => $category, 'description' => $description,
            'portions' => $portions, 'max_per_person' => $max, 'diets' => $diets, 'allergens' => $allergens,
            'pickup_from' => $from, 'pickup_until' => $from->copy()->addMinutes(120),
            'instructions' => 'Come to the side counter and show your code.',
            'created_at' => $createdAt,
        ]);
    }

    private function rescue(Listing $listing, User $person, int $portions, RescueStatus $status = RescueStatus::Reserved): void
    {
        Rescue::factory()->create([
            'listing_id' => $listing->id, 'user_id' => $person->id, 'portions' => $portions, 'status' => $status,
            'closed_at' => $status === RescueStatus::Collected ? $listing->pickup_from->copy()->addMinutes(20) : null,
            'created_at' => $listing->created_at->copy()->addMinutes(30),
        ]);
        $listing->decrement('portions_left', $portions);
    }
}
