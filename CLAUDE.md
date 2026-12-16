# FoodBridge

Free surplus food from shops. Laravel 13, PHP 8.4, MySQL, Blade components, Tailwind 4, Vite. Setup, accounts and hosting are in `README.md`.

## Running it

- Ctrl+Shift+B in VS Code starts the database and the site, at http://127.0.0.1:8010 (`SERVER_PORT` in `.env`).
- `start-db.ps1` runs FoodBridge's own MySQL on port 3307.
- **Do not touch port 8000 or the MySQL on port 3306.** They belong to other work on this PC.
- Run `npm run build` after changing views, CSS or JS. Tailwind only includes classes it finds in the views.
- Ask before pushing.

## The idea

A **partner** (shop) posts a **listing**: portions plus a pickup window. A **rescuer** reserves portions, which creates a **rescue** with a six-character code. The partner enters the code at the counter and hands over. **Admins** approve shops and suspend accounts. There are no payments.

On screen say "shop", "food", "pickup" and "reservation". "Partner", "listing" and "rescue" are code names, except "Listings" in the shop's menu.

## Rules to keep

- **States are worked out, never stored by a timer.** `Listing::state()` and `Rescue::state()` derive Ended, Full and Missed from the facts. Reading a page must never write. There is no scheduler. The one exception is demo mode, below.
- **All reserving, cancelling, collecting and withdrawing goes through `app/Services/RescueService.php`.** It locks the listing row first, so portions cannot be oversold. `portions_left` changes only there and in `Partner/ListingController`, under the same lock.
- Rescues are closed, never deleted. Their history feeds the numbers.
- A pickup can be confirmed after the window closes, because shops confirm late.
- `role`, `is_active` and `approved_at` are not mass assignable. Keep it that way.
- Broken rules throw `RescueException` with a translated message for the person.
- A limit on upcoming pickups per person, the languages and the photo disk are in `config/foodbridge.php`.

## Demo mode

`DEMO_MODE=true` runs a public demo. **It wipes the database on the first visit of each day** (`DemoService`, `ResetDemo`). New actions that send email, take personal details, upload files or damage the sample data need the `demo.locked` middleware. Keep every sample account on `@example.com`: the wipe refuses to run if it finds any other.

## Text and design

- Every visible text lives in `lang/en` and `lang/ms`. Add both; a test compares them.
- Colours, fonts, buttons and inputs are defined in `resources/css/app.css`. Reuse `resources/views/components` before writing new markup.
- Layouts: `public` for visitors and rescuers, `workspace` for shops and admins, `auth` for log in and sign up.
- Food without a photo gets a drawing for its category (`food-art`, `food-shape`).

## Tests

`php artisan test`, with the port 3307 database running. Tests wipe `foodbridge_test`. `tests/TestCase.php` refuses any other database, so keep that guard, and never run tests with a cached config. `PagesTest` opens every page in both languages: add new pages to its list. Run `vendor/bin/pint` before committing.
