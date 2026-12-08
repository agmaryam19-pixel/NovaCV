# NovaCV

NovaCV is a CV management platform built as a final-year project. It helps users create, update, organize, and export CVs, with role-based tools for administrators.

## Features

- Account registration, login, password reset, and profile management.
- Create, edit, view, and delete CVs with education, experience, skills, languages, and interests.
- Download CVs as PDF and import or export CV data as XML.
- Separate user and administrator access.
- Administrator dashboard and CV activity history.
- French and English interface.
- Protected API endpoints for authenticated Sanctum clients.

## Technology

- Laravel 9 and PHP
- Blade, Bootstrap, HTML, and CSS
- MySQL
- Vite for frontend assets
- Laravel Sanctum for API authentication
- DomPDF for PDF exports

## Requirements

- PHP version supported by the project (`^8.0.2`) and the PHP extensions required by Laravel, DomPDF, and MySQL.
- Composer
- Node.js and npm
- MySQL

The database migrations include MySQL stored procedures and triggers. Use MySQL for a complete installation; SQLite is not a drop-in replacement for these features.

## Local installation

1. Install PHP dependencies:

   ```sh
   composer install
   ```

2. Create the local environment file:

   ```sh
   cp .env.example .env
   ```

   On Windows PowerShell, use `Copy-Item .env.example .env`.

3. Configure `.env` with the local application database and mail settings. Keep secrets out of source control.
4. Create an empty MySQL database for this installation. Do not point a new installation at a database containing data you need to preserve.
5. Generate the application key:

   ```sh
   php artisan key:generate
   ```

6. Install and build frontend assets:

   ```sh
   npm install
   npm run build
   ```

7. For a new, empty application database only, apply the schema and create the public storage link:

   ```sh
   php artisan migrate
   php artisan storage:link
   ```

8. Start the local development server:

   ```sh
   php artisan serve
   ```

Register a standard user through the application. Administrator access should be provisioned through a controlled process; do not use a shared or hard-coded password.

## Database and test safety

- Never run migrations or seeders against a database containing data you need to preserve without first reviewing the migration and taking a backup.
- Review `database/seeders/DatabaseSeeder.php` before using any seeder. It creates an administrator and demonstration CV data; do not run it against a real or shared database. The administrator receives a random password displayed once in the seeder output. If you previously ran an older version of this seeder, change or remove the old `admin@test.com` account before exposing the application.
- To add sample records to the local development site, run `php artisan db:seed --class="Database\\Seeders\\DemoDataSeeder"`. This dedicated seeder only runs against `gestion_cv` on `127.0.0.1:3307` in the local environment, adds eight fictional user profiles and up to sixteen CVs with their sections, and is safe to run again without duplicating them. It does not create administrator accounts.
- PHPUnit is configured for the separate local MySQL database `gestion_cv_test` on `127.0.0.1:3307`, using the dedicated account `gestion_cv_test_user`.
- Before running PHPUnit, create that database and a MySQL account with privileges only on that database. Copy `.env.testing.example` to `.env.testing`, generate a unique test key with `php artisan key:generate --env=testing`, and enter the test account's password there. Never copy the application `APP_KEY` or production database credentials into this file.
- The test bootstrap refuses to start without `.env.testing` and blocks the suite unless its database connection matches the isolated test configuration. Several feature tests use `RefreshDatabase` and can reset tables in the configured test database.
- Never configure PHPUnit to use `gestion_cv` or production credentials. `.env.testing` is excluded from Git.

## API access

The CV API endpoints require a valid Sanctum token. Ordinary users can access their own CVs; administrators can access all CVs. Do not expose personal CV data in public clients.

XML import/export tools are administrator-only. XML exports are streamed to the administrator and are not retained as files on the server.

## Project structure

- `app/Http/Controllers` — application request handling.
- `app/Models` — users, CVs, and CV sections.
- `database/migrations` — MySQL schema, procedure, and trigger definitions.
- `resources/views` — Blade pages and PDF layouts.
- `routes` — web and API routes.
- `tests` — PHPUnit unit and feature tests.
