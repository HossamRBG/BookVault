# BookVault — Windows setup with XAMPP

Project folder: `E:\Programing career\BookVault-Beginner`
Setup is complete on this computer: XAMPP MariaDB is running, Composer packages are installed, the app key is set, the database is migrated and seeded, and BookVault is available at http://127.0.0.1:8000.

XAMPP is installed at `C:\xampp` on this computer. Its PHP 8.5 command line has `pdo_mysql`, `pdo_sqlite`, and `zip` enabled. XAMPP’s Control Panel labels its database button “MySQL”; current XAMPP for Windows packages MariaDB, which BookVault can use through Laravel’s MySQL connection driver.

If `.env` already exists, keep it and edit only its database settings. For a fresh extraction without `.env`, copy `.env.example` to `.env`. Never copy the example over an existing `.env`.

## 1. Start XAMPP’s database

1. Open `C:\xampp\xampp-control.exe`.
2. Click **Start** on the **MySQL** row. Wait for the row to show that the service is running.
3. Open [http://localhost/phpmyadmin](http://localhost/phpmyadmin) to manage the local database.

XAMPP’s default local database account is usually `root` with a blank password. If you have changed that account’s password, use your current password in `.env`.

## 2. Check PHP and install Composer

XAMPP provides PHP. In a new PowerShell window, run:

```powershell
& 'C:\xampp\php\php.exe' -v
& 'C:\xampp\php\php.exe' -m | Select-String '^(ctype|curl|dom|fileinfo|filter|hash|mbstring|openssl|PDO|pdo_mysql|pdo_sqlite|session|tokenizer|xml|zip)$'
```

PHP 8.3 or newer is required. This PC has XAMPP PHP 8.5.13 with `pdo_mysql`, `pdo_sqlite`, and `zip` enabled. On another XAMPP setup, enable `extension=zip` in `C:\xampp\php\php.ini` if Composer reports ZIP is missing.

Composer is a separate tool. The packages for this BookVault installation are already installed. For a fresh installation or future dependency changes, install Composer 2 from the official [Composer download page](https://getcomposer.org/download/). In its setup wizard, select `C:\xampp\php\php.exe` as the PHP executable. Close and reopen PowerShell, then check:

```powershell
composer --version
php -v
```

If `php -v` shows a different PHP installation, use XAMPP PHP for this project by setting it first in the current PowerShell window:

```powershell
$env:Path = 'C:\xampp\php;' + $env:Path
php -v
```

Laravel 13 requires PHP 8.3 or newer; see the official [Laravel Windows installation guide](https://laravel.com/php/docs/13.x/installation) and [server requirements](https://laravel.com/php/docs/13.x/deployment).

## 3. Create the BookVault database

In phpMyAdmin, select the **SQL** tab and run:

```sql
CREATE DATABASE IF NOT EXISTS bookvault_beginner CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

This creates the database if it is not already there.

## 4. Set the database values

Open `.env` in the project folder and make sure the database lines match your XAMPP account. Keep the existing app key; Laravel has already generated it for this installation.

```dotenv
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=bookvault_beginner
DB_USERNAME=root
DB_PASSWORD=
```

Use the MySQL/MariaDB account name alone in `DB_USERNAME` (usually `root`), without `@localhost`. Put any account password in `DB_PASSWORD` and keep it private. Keep the existing app key on this computer; only generate a key for a fresh installation when `APP_KEY` is empty.

## 5. Install and prepare BookVault

For a fresh installation, run these commands. Setup is already complete on this computer; do not rerun key generation or migrations unless repairing the setup. These commands keep an existing key and install packages only if `vendor` is missing:

```powershell
Set-Location -LiteralPath 'E:\Programing career\BookVault-Beginner'
if (-not (Test-Path -LiteralPath '.\vendor\autoload.php')) { composer install }
# Fresh installation only: run this if APP_KEY is empty
$appKeyLine = Get-Content -LiteralPath '.env' | Where-Object { $_ -match '^APP_KEY=' } | Select-Object -First 1
if (-not $appKeyLine -or $appKeyLine -eq 'APP_KEY=') {
  & 'C:\xampp\php\php.exe' artisan key:generate
}
& 'C:\xampp\php\php.exe' artisan config:clear
& 'C:\xampp\php\php.exe' artisan migrate --seed
```

The migration and seeder create the library tables and sample librarian, books, members, and loans. The database is already migrated and seeded on this computer.

## 6. Start BookVault

```powershell
& 'C:\xampp\php\php.exe' artisan serve
```

Open [http://127.0.0.1:8000](http://127.0.0.1:8000). Keep the PowerShell window open; press `Ctrl+C` there when you want to stop the app.

Demo librarian sign-in:

- Email: `librarian@bookvault.test`
- Password: `BookVault123!`

Anyone who can open the site can also register at http://127.0.0.1:8000/register. Every account has librarian access to the library records.

## 7. Run the feature tests

Open another PowerShell window in the project folder and run:

```powershell
& 'C:\xampp\php\php.exe' artisan test
```

The tests use in-memory SQLite and do not need the XAMPP database service. PHP’s `pdo_sqlite` extension must be enabled.

## Troubleshooting

- **PHP is not on PATH:** use the full XAMPP PHP path shown in the commands, or add `C:\xampp\php` to PATH. **Composer is not recognized:** install Composer 2 if package installation is needed.
- **`could not find driver`:** check that the active PHP is `C:\xampp\php\php.exe` and that `pdo_mysql` is enabled.
- **`Access denied for user`:** confirm the database account name and password in `.env`; the username normally does not include `@localhost`.
- **`Unknown database 'bookvault'`:** create it in phpMyAdmin using the SQL in step 3.
- **`No application encryption key has been specified`:** run key generation only when the `APP_KEY` line in `.env` is blank.
- **A table is missing:** make sure XAMPP’s MySQL row is running, then run `php artisan migrate --seed`.

Do not run `php artisan migrate:fresh --seed` unless you are okay with deleting all data in the configured database.
