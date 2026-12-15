# FoodBridge

Laravel 12 food donation app (PHP 8.4.1+, MySQL, Blade views). Donors list surplus food, recipients reserve it, donors confirm the pickup.

## Running it

- Ctrl+Shift+B in VS Code starts the database and the site.
- Site: `php artisan serve`, at http://127.0.0.1:8010. The port comes from `SERVER_PORT` in `.env`.
- Database: `start-db.ps1` runs FoodBridge's own MySQL on port 3307. Data lives in `%LOCALAPPDATA%\FoodBridge\mysql-data`.
- **Do not touch port 8000 or the MySQL on port 3306.** They belong to other work on this PC.
- No `npm` step is needed: the views load Bootstrap from a CDN and do not use Vite.

## Git

- Local `main` may still track an old `.env` and `vendor/`. Switching to it would overwrite the real ones.
- Never run `git switch main` until `chore/revive-setup` is merged on GitHub **and** local main has been updated, from another branch, with `git fetch origin main:main`. Check with `git ls-tree main .env`: it must print nothing.
- Ask before pushing.

## How the app works

Roles (`users.role`): `donor`, `recipient`, `admin`. Routes are in `routes/web.php`, grouped by role behind the `auth`, `active` and `role:<role>` middleware. Admins can deactivate users and generate reports.

| Step | Route name | Code | Donation status | Reservation status |
|---|---|---|---|---|
| Donate | `donor.donations.store` | `DonationController@store` | `available` | none |
| Reserve | `recipient.donations.accept` | `ReservationController@store` | `reserved` | `pending` |
| Confirm pickup | `donor.confirm-pickup` | `ReservationController@confirmPickup` | `completed` | `completed` |

- Cancelling (recipient) or "not collected" (donor) deletes the reservation.
- Model events in `app/Models/Reservation.php` keep the donation status in step with its reservations. `Donation::determineStatus()` holds the rules.
- A donation expires the day after `best_before`, not on the day itself.
- **Reading donations can write to the database.** A global scope on `Donation` calls `updateExpiredDonations()` on every Eloquent query. It marks past-date donations `expired` and deletes their pending reservations.
- `routes/console.php` schedules the same clean-up daily. It only runs if the scheduler is running.
- Some migrations use MySQL-only SQL, so SQLite will not work.

## Tests

Run `php artisan test` with the port 3307 database running. Tests use a separate `foodbridge_test` database and wipe it; `phpunit.xml` sets the connection. `tests/TestCase.php` refuses to run against anything else, so keep that guard. Test classes that touch the database need `RefreshDatabase`.

## Known bug: do not fix

Confirming a pickup after the best-before date reports success but deletes the reservation. The cause is the `Donation` global scope above, so any page that reads donations deletes it too, not only the confirm action. The owner wants to fix this personally. Do not fix it or work around it unless asked.
