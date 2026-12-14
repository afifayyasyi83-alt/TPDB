<p align="center">
    <img src="public/images/games/TopUp%20Game%20Zone%20Logo.png" width="180" alt="TopUpZone logo">
</p>

# TopUpZone

TopUpZone is a Laravel application for browsing game top-up packages, creating customer orders, and processing payments with Midtrans Snap. Admins manage the game catalog, package availability, and orders. Fulfillment of purchased game items is handled by an admin.

## Features

- Game catalog with search and name sorting.
- Game detail and selectable top-up packages with stock validation.
- Guest and registered-customer checkout with Player ID and optional Server ID.
- Midtrans Snap payments, payment notifications, and order status updates.
- Customer login, registration, order history, and profile.
- Admin login, game/package management, and order monitoring.

## Technology

- PHP 8.3 or later (tested with PHP 8.4).
- Laravel 13.
- MySQL/MariaDB or PostgreSQL; SQLite is also supported for development.
- Midtrans Snap.
- Composer 2.
- Node.js 20.19+ or 22.12+ and npm if rebuilding Vite assets.

## Local installation

1. Install PHP extensions required by Composer and your selected database driver.
2. Install PHP dependencies and create a local environment file:

   ```sh
   composer install
   cp .env.example .env
   php artisan key:generate
   ```

   On Windows PowerShell, use `Copy-Item .env.example .env` instead of `cp`.
3. Set the database connection and credentials in `.env`, create the database, then run:

   ```sh
   php artisan migrate
   php artisan db:seed
   ```

   The seeder creates the catalog only when the games table is empty. It creates the admin only when `ADMIN_PASSWORD` is configured. Set `ADMIN_EMAIL` and `ADMIN_PASSWORD` before seeding if you need to create an admin account.
4. Configure Midtrans Sandbox credentials in `.env` to test checkout:

   ```dotenv
   MIDTRANS_SERVER_KEY=
   MIDTRANS_CLIENT_KEY=
   MIDTRANS_IS_PRODUCTION=false
   ```

   Keep both keys in the same Midtrans environment. Never commit their values.
5. If you change the Vite assets, install and build them with a supported Node.js version:

   ```sh
   npm install
   npm run build
   ```

   Start the application with `php artisan serve`.

## Environment configuration

Copy `.env.example` to `.env` for local work. It contains placeholders only. Generate a unique `APP_KEY` with `php artisan key:generate`; do not commit `.env`, database credentials, admin passwords, Midtrans keys, or production secrets.

For production, configure environment variables through the hosting provider's secret/environment settings:

- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL=https://your-domain`
- A production database connection and credentials
- `SESSION_SECURE_COOKIE=true` when serving over HTTPS
- The admin email/password and matching Midtrans production keys, if those features are enabled

Do not use a local tunnel URL as the production `APP_URL`. After changing environment values on a deployed instance, rebuild cached configuration with `php artisan config:cache`.

## Database and seed data

Migrations create the users, sessions, cache, jobs, games, packages, and order/payment tables. Seed the game/package catalog and optional admin account with:

```sh
php artisan db:seed
```

For deployment, apply migrations without dropping existing tables:

```sh
php artisan migrate --force
php artisan db:seed --force
```

Do not use `migrate:fresh` or `migrate:refresh` on a database containing real orders. Existing packages receive zero stock when the stock migration first runs; set verified stock quantities in the admin panel before accepting new orders. Orders reserve one package unit and restore it if a payment fails or expires.

## Midtrans notifications

Configure the notification URL in the Midtrans dashboard as `https://your-domain/midtrans/notifications`. The endpoint must be publicly reachable over HTTPS. Payment signatures are checked with the Midtrans server key, and notification amounts are checked against the order before payment status changes.

## Tests

Run the PHPUnit feature and unit suites with:

```sh
php artisan test
```

## Deployment

For a conventional PHP host:

1. Deploy the application with the web document root set to `public/`.
2. Install production PHP dependencies with `composer install --no-dev --optimize-autoloader`.
3. Configure the production environment and secrets in the hosting control panel.
4. Ensure `storage/` and `bootstrap/cache/` are writable by the web-server user.
5. Run `php artisan migrate --force` and, when needed, `php artisan db:seed --force`.
6. Run `php artisan storage:link` if public storage files are used.
7. Cache configuration and views with `php artisan config:cache` and `php artisan view:cache`.
8. Configure the Midtrans notification URL and verify a Sandbox transaction before switching to production.

The included Dockerfile installs MySQL and PostgreSQL PDO drivers. Provide a persistent `APP_KEY`, database settings, and payment credentials through the container environment. The container runs migrations and the non-destructive deployment seeder at startup.

## GitHub

Before pushing, review `git status` and confirm that `.env`, database files, logs, build output, and credentials are not staged. Commit source changes, migrations, tests, and this README; keep production secrets in the hosting provider's secret store.
