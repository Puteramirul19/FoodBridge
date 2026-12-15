<?php

namespace Tests\Feature;

use App\Models\Partner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use RefreshDatabase;

    public static function locales(): array
    {
        return ['English' => ['en'], 'Malay' => ['ms']];
    }

    /** Every page, filled with the sample data, in both languages. */
    #[DataProvider('locales')]
    public function test_every_page_opens(string $locale): void
    {
        $this->seed();
        User::query()->update(['locale' => $locale]);
        $user = fn (string $email) => User::where('email', $email)->sole();
        $shop = $user('shop@example.com');
        $listing = $shop->partner->listings()->live()->first();
        $rescue = $listing->rescues()->first();
        $past = $rescue->user->rescues()->oldest()->first();

        $pages = [
            '' => ['/', '/food', "/food/{$listing->id}", "/shops/{$shop->partner->id}", '/login', '/register', '/register/shop', '/forgot-password', '/reset-password/x'],
            $rescue->user->email => ['/food', "/food/{$listing->id}", '/pickups', "/pickups/{$rescue->id}", "/pickups/{$past->id}", '/profile'],
            $shop->email => ['/partner', '/partner/listings', '/partner/listings/create', "/partner/listings/create?from={$listing->id}", "/partner/listings/{$listing->id}", "/partner/listings/{$listing->id}/edit", "/partner/pickups/{$rescue->id}", '/partner/shop', '/profile'],
            'kopi@example.com' => ['/partner'],
            'admin@example.com' => ['/admin', '/admin/accounts', '/admin/accounts?q=roti&role=partner', '/admin/export', '/profile'],
        ];

        foreach ($pages as $email => $urls) {
            $email ? $this->actingAs($user($email)) : $this->withSession(['locale' => $locale]);

            foreach ($urls as $url) {
                $response = $this->get($url);
                $this->assertSame(200, $response->getStatusCode(), $url);

                // A missing translation shows up as its key, like "food.left".
                if ($url !== '/admin/export') {
                    $this->assertDoesNotMatchRegularExpression('/>\s*(app|home|food|rescues|partner|admin|account|enums|messages)\.[a-z_.]+\s*</', $response->content(), $url);
                }
            }
        }
    }

    public function test_both_languages_have_the_same_texts(): void
    {
        foreach (File::files(lang_path('en')) as $file) {
            if ($file->getFilename() === 'validation.php') {
                continue; // English comes from Laravel itself.
            }

            $keys = fn (string $locale) => collect(Arr::dot(require lang_path("$locale/{$file->getFilename()}")))->keys()->sort()->values()->all();
            $this->assertSame($keys('en'), $keys('ms'), $file->getFilename());
        }
    }

    public function test_every_text_used_exists(): void
    {
        $files = [...File::allFiles(app_path()), ...File::allFiles(resource_path('views'))];

        foreach ($files as $file) {
            preg_match_all('/(?:__|trans_choice)\(\'([a-z_]+\.[a-z0-9_.]*[a-z0-9_])\'/', $file->getContents(), $matches);

            foreach ($matches[1] as $key) {
                $this->assertTrue(app('translator')->has($key, 'en', false), "{$key} in {$file->getFilename()}");
            }
        }
    }

    public function test_switching_language(): void
    {
        $this->get('/login')->assertSee('Log in');
        $this->post(route('locale'), ['locale' => 'ms']);
        $this->get('/login')->assertSee('Log masuk');
        $this->post(route('login'), [])->assertSessionHasErrors(['email' => 'Sila isi e-mel.']);
        $this->post(route('locale'), ['locale' => 'xx'])->assertSessionHasErrors('locale');
    }

    public function test_roles_are_kept_apart(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));

        $people = ['/pickups' => User::factory()->create(), '/partner' => Partner::factory()->create()->user, '/admin' => User::factory()->admin()->create()];

        foreach ($people as $own => $person) {
            foreach (array_keys($people) as $url) {
                $response = $this->actingAs($person)->get($url);
                $url === $own ? $response->assertOk() : $response->assertRedirect(route('dashboard'));
            }
        }
    }
}
