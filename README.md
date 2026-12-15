# FoodBridge

A food donation web app built with Laravel 12. Donors list surplus food, recipients reserve it, and donors confirm when it has been picked up. Admins manage users and generate PDF reports.

## Requirements

- Windows with [Laragon](https://laragon.org) installed in `C:\laragon`
- PHP 8.4.1 or newer
- Composer
- MySQL 8.4.3 from Laragon, in `C:\laragon\bin\mysql\mysql-8.4.3-winx64`. If yours is a different version, change `$base` in `start-db.ps1`.

Node is not needed.

## Setup

Run these in PowerShell:

```powershell
git clone https://github.com/Puteramirul19/FoodBridge.git
cd FoodBridge
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Start the database. FoodBridge runs its own MySQL on port 3307, so it does not clash with one already on 3306.

```powershell
powershell -ExecutionPolicy Bypass -File start-db.ps1
```

Create the app and test databases, then add the tables and sample accounts:

```powershell
& "C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe" --no-defaults -h 127.0.0.1 -P 3307 -u root -e "CREATE DATABASE IF NOT EXISTS foodbridge; CREATE DATABASE IF NOT EXISTS foodbridge_test;"
php artisan migrate --seed
```

## Running the site

In VS Code, press **Ctrl+Shift+B** to start the database and the site together.

Or, in a terminal:

```powershell
powershell -ExecutionPolicy Bypass -File start-db.ps1
php artisan serve
```

Then open http://127.0.0.1:8010. To use another port, change `SERVER_PORT` and `APP_URL` in `.env`.

### Sample accounts

The password for all of them is `password`. They are for local use only.

| Role | Email |
|---|---|
| Admin | admin@foodbridge.com |
| Donor | donor@example.com |
| Recipient | recipient@example.com |

## Tests

With the database running:

```powershell
php artisan test
```

Tests use the separate `foodbridge_test` database and wipe it on each run. They refuse to run against any other database.

## Troubleshooting

- **Database connection refused:** run `start-db.ps1` again. If it fails, read the `.err` file in `%LOCALAPPDATA%\FoodBridge\mysql-data`.
- **"Tests refused to run against ...":** run `php artisan config:clear`.
