# SwiftPOS · TFA5 — From Zero to Four Pages

A Laravel rebuild of the supplied SwiftPOS application for TFA5. Includes a
landing dashboard, About page, Customer Accounts, and User Accounts. Each account
controller defines a **static PHP array with 5 records**, rendered with Blade
`@foreach`. The dashboard counts come from those same arrays.


## Requirements

- PHP **8.3 or newer** (Laravel 13), Composer 2.
- PHP extensions: Ctype, cURL, DOM, Fileinfo, Filter, Hash, Mbstring, OpenSSL,
  PCRE, PDO, Session, Tokenizer and XML; XMLWriter for the PHPUnit test suite.
- TFA5 pages do not need a database driver or database server.
- No Node, npm, Vite, CSS CDN, or JavaScript build is needed. CSS and the icon
  are included in `public/` and work without a CDN.

## Quick start (Windows, macOS or Linux)

Extract this ZIP into its own directory. Open a terminal **inside the folder
containing `artisan` and `composer.json`** and run:

```bash
composer install
php setup.php
php artisan serve
```

Open **http://localhost:8000**. Stop the server with Ctrl+C. If port 8000 is in
use, run `php artisan serve --port=8001` and open http://localhost:8001.
Each assignment is an independent project; run them separately or use different
ports. Each uses its own database file and session cookie.

`setup.php` copies `.env.example` only when `.env` is missing, creates writable
folders and a local SQLite file, clears cached configuration, and generates a
fresh application key only if it is blank. TFA5 has no database migration or seeding step.
No shared application key or real credentials are included.

This is a source distribution: `vendor/` is installed with Composer and is not
bundled. No `composer.lock` was fabricated; the first successful install resolves
compatible dependencies. Commit the resulting lock file to your own repository
for repeatable deployments. The assignment pages are public and read-only;
there is no login required for these activities.

## Configuration

The developer defaults to **Adrien Russel Tan**, following the supplied SwiftPOS
project, whose About page credits A.C. Tan. To change the displayed developer,
edit `APP_DEVELOPER` in `.env`. Application date calculations use
`APP_TIMEZONE=Asia/Manila`; change it if your class requires a different timezone.
Then run `php artisan config:clear`.

### TFA5 data source

The account data lives in controller constants; no migration or seeder is needed
for this static-array activity. Runtime sessions and cache are file-based, so
account pages do not require a database connection. Migrations and seeders for
the Eloquent continuation are included in the separate TFA6 project.

## Inspect and verify

```bash
php artisan route:list --except-vendor
php artisan view:cache
composer test
```

`composer test` runs the included PHPUnit feature suite. These tests do not require database records or a database connection.
The four main routes below should return HTTP 200. Unknown routes return 404.
The `/up` endpoint is Laravel's additional health route.

| URL | Controller | Page |
| --- | --- | --- |
| `/` | `PageController::home` | Terminal Dashboard |
| `/about` | `PageController::about` | About SwiftPOS |
| `/customers` | `CustomerController::index` | Customer Accounts |
| `/users` | `UserController::index` | User Accounts |

## Structure and assessment mapping

| Requirement | Implementation |
| --- | --- |
| All four Laravel routes | `routes/web.php` |
| Landing / About controller | `app/Http/Controllers/PageController.php` |
| At least 5 static customer records | `CustomerController::SAMPLE_CUSTOMERS` |
| At least 5 static user records | `UserController::SAMPLE_USERS` |
| Four Blade views | `resources/views/pages/home.blade.php`, `pages/about.blade.php`, `customers/index.blade.php`, `users/index.blade.php` |
| Static arrays looped with @foreach | Both account directory views |
| Shared links between all four pages | `resources/views/layouts/app.blade.php` |
| Tests including no database access | `tests/Feature/PagesTest.php` |

Shared layout: `resources/views/layouts/app.blade.php`; local stylesheet:
`public/css/app.css`. Views escape dynamic content with Blade `{{ }}`. The
navigation works on desktop and mobile without a JavaScript dependency.

## Hosting and submission

1. Create a GitHub repository and commit these raw project files. Keep `.env`,
   `vendor/`, generated caches, logs and local database files out of Git.
2. Deploy to a PHP 8.3+ host with Composer support. The **document root must be
   `public/`**; do not expose the project root. Apache can use the included
   `.htaccess`; Nginx should send missing-file requests to `public/index.php`.
3. Set `APP_ENV=production`, `APP_DEBUG=false`, the correct HTTPS `APP_URL`,
   your own `APP_KEY`, and host database credentials. Ensure `storage/` and
   `bootstrap/cache/` are writable by the web process. Use
   `SESSION_SECURE_COOKIE=true` with HTTPS.
4. Run `composer install --no-dev --optimize-autoloader`, then
   `php artisan key:generate` once if the key is not already set.
   No database migration is required for TFA5.
5. Run `php artisan config:cache` and `php artisan view:cache`, visit every route,
   and submit the actual repository URL and hosted application URL required by
   the assignment.

**Repository and hosted URLs have not been created by this ZIP.** Those two
external submission items must be completed in your own accounts. This package
contains the implementation, setup instructions, migrations/seeders where needed,
and tests. See `VERIFICATION.md` for exactly what was checked during preparation.

## Troubleshooting

- `php` not found: install PHP and add it to PATH. Check `php -v` and
  `php --ini` to confirm the CLI version and active configuration.
- `could not find driver`: enable `pdo_sqlite` (or `pdo_mysql` for MySQL)
  in the active PHP configuration, then restart the server.
- `No application encryption key`: run `php artisan key:generate`.
- Missing table: TFA5 has no database-backed pages. Confirm you are running the TFA5 folder.
- Write permission error: allow the PHP process to write to `storage/`,
  `bootstrap/cache/`, and, for SQLite, the `database/` folder and database file.
- Changed `.env` but nothing changed: run `php artisan config:clear`.

Based on the supplied SwiftPOS-TFA4 project. See `THIRD_PARTY_NOTICES.md` and
`LICENSE` for origin and retained license information.
