# FoodBridge

Free surplus food from local shops. A bakery, kitchen or grocer lists what it could not sell, people nearby reserve a portion, and they collect it before closing. Nobody pays.

## How it works

1. A shop lists food: how many portions, and when to collect.
2. Someone reserves a portion and gets a six-character pickup code.
3. They show the code at the counter. The shop enters it and hands over the food.

Anyone can browse without an account. New shops stay hidden until an admin approves them. The site is in English and Bahasa Melayu.

## Requirements

- PHP 8.4 or newer, with the GD extension (for photos)
- Composer
- Node.js 22.12 or newer
- MySQL 8. On Windows with [Laragon](https://laragon.org), `start-db.ps1` runs a separate copy on port 3307. It expects `C:\laragon\bin\mysql\mysql-8.4.3-winx64`; if yours is a different version, change `$base` in that file.

## Setup

In PowerShell:

```powershell
git clone https://github.com/Puteramirul19/FoodBridge.git
cd FoodBridge
composer install
npm install
npm run build
Copy-Item .env.example .env
php artisan key:generate
php artisan storage:link
```

Start the database and create the app and test databases:

```powershell
powershell -ExecutionPolicy Bypass -File start-db.ps1
& "C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe" --no-defaults -h 127.0.0.1 -P 3307 -u root -e "CREATE DATABASE IF NOT EXISTS foodbridge; CREATE DATABASE IF NOT EXISTS foodbridge_test;"
```

Add the tables and sample data. This wipes the `foodbridge` database first:

```powershell
php artisan migrate:fresh --seed
```

## Running the site

In VS Code, press **Ctrl+Shift+B**. Or, in a terminal:

```powershell
powershell -ExecutionPolicy Bypass -File start-db.ps1
php artisan serve
```

Open http://127.0.0.1:8010. To use another port, change `SERVER_PORT` and `APP_URL` in `.env`.

After changing a view, the CSS or the JavaScript, run `npm run build`, or keep `npm run dev` running while you work.

### Sample accounts

The password for all of them is `password`.

| Account | Email |
|---|---|
| Person collecting food | aina@example.com |
| Shop | shop@example.com |
| Shop waiting for approval | kopi@example.com |
| Admin | admin@example.com |

Sample pickup times are set when the data is added. If no food is showing, run `php artisan migrate:fresh --seed` again.

## Tests

With the database running:

```powershell
php artisan test
```

Tests wipe the separate `foodbridge_test` database on each run, and refuse to run against any other.

## Putting it online

Use a host that runs PHP and MySQL. Vercel does not officially support PHP.

Set these in the host's environment:

| Setting | Value |
|---|---|
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | output of `php artisan key:generate --show` |
| `APP_URL` | the site's https address |
| `DB_*` | the host's database details |
| `SESSION_SECURE_COOKIE` | `true` |
| `TRUSTED_PROXIES` | `*` if the host puts a proxy in front of the app, as most do |
| `MAIL_*` | a real mail service; without one, password resets and cancellation emails are not delivered |
| `PHOTO_DISK` | `s3` if the host clears its disk on each deploy |

Cloud photos also need `composer require league/flysystem-aws-s3-v3` and the `AWS_*` settings.

On each deploy:

```sh
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan storage:link
php artisan optimize
```

Then create the first admin with `php artisan foodbridge:admin`.

### As a public demo

Set `DEMO_MODE=true` to let anyone try the site:

- Visitors pick person, shop or admin with one click. Nobody needs a password, and each visitor collecting food gets their own guest account.
- The first visit of each day **wipes the database** and adds fresh sample data. It refuses if it finds an account that is not `@example.com`.
- Signing up, changing accounts or passwords, suspending, taking food down and uploading photos are turned off.

Without demo mode, `php artisan db:seed --force` adds sample accounts only if `DEMO_PASSWORD` is set, so a live site never gets accounts with a known password.

### Demo on Railway's free plan

1. Create a project from this GitHub repository, then add a MySQL database to it.
2. On the app service, generate a public domain and set these variables:

```
APP_NAME=FoodBridge
APP_ENV=production
APP_DEBUG=false
APP_KEY=<output of: php artisan key:generate --show>
APP_URL=https://${{RAILWAY_PUBLIC_DOMAIN}}
DB_CONNECTION=mysql
DB_HOST=${{MySQL.MYSQLHOST}}
DB_PORT=${{MySQL.MYSQLPORT}}
DB_DATABASE=${{MySQL.MYSQLDATABASE}}
DB_USERNAME=${{MySQL.MYSQLUSER}}
DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}
LOG_CHANNEL=stderr
SESSION_SECURE_COOKIE=true
TRUSTED_PROXIES=*
DEMO_MODE=true
```

Railway builds the front end, creates the tables and starts the site by itself. `MySQL` is the database service's name; change it if yours is different. The first visit adds the sample data.

## Troubleshooting

- **Database connection refused:** run `start-db.ps1` again. If it fails, read the `.err` file in `%LOCALAPPDATA%\FoodBridge\mysql-data`.
- **"Vite manifest not found":** run `npm run build`.
- **Photos do not show:** run `php artisan storage:link`.
- **"Tests refused to run against ...":** run `php artisan config:clear`.
