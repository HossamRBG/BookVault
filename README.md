# BookVault

BookVault is a Laravel 13 library management app for a small library. It includes librarian sign-in, a dashboard, book and member records, checkouts and returns, overdue tracking, sample data, public account registration, and feature tests.

Start with [BEGINNER_GUIDE.md](BEGINNER_GUIDE.md) for a plain-language map of the code, an explanation of the checkout flow, and the XAMPP run steps.

## Requirements

- PHP 8.3 or newer with `ctype`, `curl`, `dom`, `fileinfo`, `filter`, `hash`, `mbstring`, `openssl`, `pdo`, `session`, `tokenizer`, and `xml` enabled
- Composer 2
- MySQL 8.0+ or a compatible MariaDB server
- `pdo_mysql` enabled in PHP
- For the feature tests: `pdo_sqlite` enabled in PHP

BookVault serves its CSS and JavaScript directly from `public/`, so Node.js and npm are not needed.

## Install and run locally

1. Unzip the project and open a terminal in the `BookVault-Beginner` folder.
2. Create a MySQL database. For example, in MySQL or phpMyAdmin:

   ```sql
   CREATE DATABASE bookvault_beginner CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. Copy `.env.example` to `.env`.

   PowerShell:

   ```powershell
   Copy-Item .env.example .env
   ```

   macOS/Linux:

   ```sh
   cp .env.example .env
   ```

4. Edit `.env` and set `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` to match your local MySQL account. The example uses a MySQL server on `localhost:3306`.
5. Install PHP packages and create the app key:

   ```sh
   composer install
   php artisan key:generate
   ```

6. Create the tables and sample librarian, books, members, and loans:

   ```sh
   php artisan migrate --seed
   ```

7. Start the local server:

   ```sh
   php artisan serve
   ```

8. Open [http://127.0.0.1:8000](http://127.0.0.1:8000).

### Demo librarian account

- Email: `librarian@bookvault.test`
- Password: `BookVault123!`

Visitors can also create an account at /register. Every registered account has full librarian access to the books, members, and loans.

## Run the feature tests

The test suite uses an in-memory SQLite database; MySQL does not need to be running for tests. Ensure PHP's `pdo_sqlite` extension is enabled, then run:

```sh
php artisan test
```

The tests cover librarian authentication and route protection, book and member management, search and category filters, checkout and return inventory changes, unavailable copies, overdue dashboard detection, and deletion/stock safeguards.

## Useful commands

```sh
php artisan route:list
php artisan migrate:status
php artisan db:seed
```

To discard local data and rebuild the demo database, run `php artisan migrate:fresh --seed`. This drops all tables in the configured database, so use it only with a development database.

## Main workflows

- Library routes require a signed-in account. Anyone who can open the site can create an account at /register; all accounts currently have the same librarian permissions.
- A checkout locks the book row, checks live availability, creates the loan, and decrements available copies in one transaction.
- A return locks the loan and book rows, prevents a second return, sets the return date, and increments available copies in one transaction.
- Editing a book's total copy count preserves the number of copies already out on loan and refuses totals that would put stock below that number.
- Books and members with loan history cannot be deleted, preserving the loan record and its foreign-key relationships.
- A loan is overdue when it has no return date and its due date is before today. Returning it ends the overdue status.

## Environment notes

Composer has generated and validated `composer.lock`, and the required packages are installed in `vendor/`. On this computer, XAMPP is installed at `C:\xampp`; PHP 8.5.13 has `pdo_mysql`, `pdo_sqlite`, and `zip` enabled. The Composer command is not on PATH, but package installation is already complete. For future dependency changes, install Composer 2 and select `C:\xampp\php\php.exe` in its setup wizard. The app can be started with XAMPP PHP directly; see the Windows guide.

XAMPP’s Windows control panel labels its database module “MySQL”; the current XAMPP package uses MariaDB, which this app accesses through Laravel’s MySQL connection driver. Start that module and set `.env` before running migrations. Follow the Windows guide for the exact steps in this folder.

## Windows setup guide

For the project at `E:\Programing career\BookVault-Beginner`, follow [SETUP_GUIDE_WINDOWS.md](SETUP_GUIDE_WINDOWS.md). It keeps the existing `.env` file and walks through the required Windows setup.
