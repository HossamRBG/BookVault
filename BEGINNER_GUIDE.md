# BookVault beginner walkthrough

This guide explains where the main parts of BookVault live and how a request moves through a Laravel app. The app keeps its librarian login, dashboard, books, members, loans, overdue list, and sample data.

## Start BookVault on this computer

The existing project already has its environment settings, PHP packages, database tables, and sample records.

1. Open the XAMPP Control Panel and click **Start** on the **MySQL** row.
2. Open PowerShell and run:

~~~powershell
Set-Location -LiteralPath 'E:\Programing career\BookVault-Beginner'
& 'C:\xampp\php\php.exe' artisan serve --host=127.0.0.1 --port=8000
~~~

3. Keep that PowerShell window open. Open http://127.0.0.1:8000/login in your browser.
4. Create an account at http://127.0.0.1:8000/register, or use the demo librarian account:

- Email: librarian@bookvault.test
- Password: BookVault123!

The address is local to this computer. The Laravel server stops when you close its PowerShell window or press Ctrl+C.

## How a page is built

When you open a page or submit a form, the work usually follows this path:

1. **Route** — matches the URL and chooses a controller.
2. **Controller** — reads form input, checks it, and asks the models to do database work.
3. **Model** — represents a database table, such as Book or Member.
4. **Database** — stores the records.
5. **Blade view** — turns data into the HTML page you see.

The registration page saves a new user account and signs that user in. For book checkout and return, the controller passes the job to LoanService. That file keeps the inventory-changing steps together.

## Where to make common changes

| If you want to change… | Start here |
| --- | --- |
| A page's words or layout | resources/views |
| Colors, spacing, and responsive styles | public/css/app.css |
| Small browser interactions | public/js/app.js |
| Which URL opens a page | routes/web.php |
| Account registration | app/Http/Controllers/Auth/RegisteredUserController.php and resources/views/auth/register.blade.php |
| Search, forms, and page data | app/Http/Controllers |
| Table links and model helpers | app/Models |
| Database columns | database/migrations |
| Demo records | database/factories and database/seeders |
| Borrowing and returning rules | app/Services/LoanService.php |
| Local setup steps | SETUP_GUIDE_WINDOWS.md |

## Follow a book search

1. The search form on the Books page sends the search text in the URL.
2. routes/web.php sends the request to BookController.
3. BookController starts a Book query and adds a title, author, ISBN, or category condition.
4. Laravel reads matching rows from MySQL.
5. The controller sends the books and filter values to resources/views/books/index.blade.php.
6. The Blade view displays the results and keeps the filters when moving between pages.

## Follow a checkout

A checkout changes both a loan record and the book's available-copy count. The steps must stay together so the counts do not drift.

1. LoanController checks that the selected book, member, and due date are valid.
2. LoanService starts a database transaction.
3. It locks the book row while checking the latest stock count.
4. It creates the loan record and subtracts one available copy.
5. The transaction saves both changes together. If a step fails, Laravel rolls them back.

Returning a book follows the same idea: the loan is locked, the return date is recorded once, and one available copy is added back.

## Beginner-friendly code notes

- The search and filter controllers use regular if statements so you can follow each condition from top to bottom.
- A relationship such as Book::loans() means one book can have many loan records.
- In a Blade view, a value such as $loan->book->title uses the loan's relationship to show its book title.
- Form validation happens before data is saved. If data is invalid, Laravel returns the librarian to the form with an error.
- The code comments near DB::transaction and lockForUpdate explain why those lines are important. Keep them in place when changing checkout or return behavior.

## A few Laravel words

- **Route:** connects a URL to an action.
- **Controller:** coordinates a web request.
- **Model:** reads and writes one kind of database record.
- **View:** the page template shown in the browser.
- **Migration:** a versioned description of database tables.
- **Seeder:** adds starter data to the database.
- **Relationship:** tells Laravel how records are connected.
- **Transaction:** saves a group of database changes together or rolls them all back.
- **Row lock:** temporarily protects a record while an update is being made.

## Safe commands to learn with

~~~powershell
& 'C:\xampp\php\php.exe' artisan route:list
& 'C:\xampp\php\php.exe' artisan migrate:status
& 'C:\xampp\php\php.exe' artisan test
~~~

The feature tests use an in-memory SQLite database. The command migrate:fresh deletes every table and record in the selected database, so do not use it on data you need to keep.