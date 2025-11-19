# Device Sandbox Simulator - Backend (API)

This repository contains the Laravel backend API for the Device Sandbox Simulator project. It provides RESTful endpoints to manage devices (lights and fans) and presets.

## Contents

-   API endpoints for `devices` and `presets`.
-   Database migrations and seeders for presets (and optional devices).
-   Middleware and CORS configuration for local development.

## Table of contents

-   [Quickstart](#quickstart)
-   [Configuration](#configuration)
-   [Database](#database)
-   [Seeding](#seeding)
-   [API Endpoints](#api-endpoints)
-   [Testing](#testing)
-   [Development & Debugging](#development--debugging)
-   [Contributing](#contributing)
-   [License](#license)

---

## Quickstart

Requirements:

-   PHP 8.1+ and CLI
-   Composer
-   MySQL or SQLite
-   (Optional) Apache, Nginx, or Laravel Sail

Steps:

1. Install dependencies:

```bash
composer install
```

2. Copy environment file and set configuration:

```bash
cp .env.example .env
php artisan key:generate
```

3. Choose a database form (SQLite or MySQL) and update the `.env` accordingly.

4. Run migrations and seeders:

```bash
php artisan migrate
php artisan db:seed
```

5. Run the dev server:

```bash
php artisan serve
# API available at http://localhost:8000
```

---

## Configuration

Open `.env` and set your database and environment options. Example for MySQL:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ollyo_backend
DB_USERNAME=root
DB_PASSWORD=
```

To use SQLite (good for simple local dev), set:

```
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

Notes:

-   If using SQLite, create the `database/database.sqlite` file (touch the file).
-   After editing `.env`, clear config cache when necessary:

```bash
php artisan config:cache
php artisan optimize:clear
```

---

## Database

The app defines two main models and tables:

-   `devices` — stores device records with a JSON `settings` column.
-   `presets` — stores named presets with a JSON `devices` column.

Migrations in `database/migrations` create these tables.

---

## Seeding

Seeders populate the database for development. Run all seeders:

```bash
php artisan db:seed
```

To seed a specific class:

```bash
php artisan db:seed --class=PresetSeeder
```

Note: The DeviceSeeder may exist but is optional. The master `DatabaseSeeder` currently seeds only `PresetSeeder` — re-add `DeviceSeeder` to it if you want devices inserted automatically.

---

## API Endpoints

Base: `http://localhost:8000/api` (or your configured host)

Devices:

-   GET `/devices` — list devices
-   POST `/devices` — create device
-   GET `/devices/{id}` — show device
-   PUT `/devices/{id}` — update device
-   DELETE `/devices/{id}` — delete device

Presets:

-   GET `/presets`
-   POST `/presets`
-   GET `/presets/{id}`
-   PUT `/presets/{id}`
-   DELETE `/presets/{id}`

Request/Response format is JSON. Example device POST body:

```json
{
    "type": "light",
    "name": "Living Room Light",
    "settings": { "power": true, "brightness": 70 }
}
```

Validation errors return standard Laravel validation responses. Include the `Accept: application/json` header in your requests to force JSON error responses and avoid 302 redirects to web login pages.

---

## CORS

For local development `config/cors.php` allows all origins. For production, restrict `allowed_origins` to the frontend host and set `supports_credentials` to `true` only if needed:

```php
'allowed_origins' => [env('FRONTEND_URL', 'http://localhost:3000')],
```

---

## Testing

Use `php artisan test` or `vendor/bin/phpunit` for running tests. The repo includes example tests under `tests/` which can be modified as needed.

---

## Development & Debugging

-   To seed presets only:

```bash
php artisan db:seed --class=PresetSeeder
```

-   Clear configuration and caches:

```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

-   Logs are in `storage/logs/laravel.log` — keep this out of Git.

---

## Contributing

If you want to extend or modify the backend, please follow these steps:

1. Fork the repo.
2. Add a new branch for feature/fix.
3. Implement changes and add tests if relevant.
4. Submit a Pull Request with a description of the change.

---

## License

MIT. See LICENSE file for details.
# ollyo-task-Backend
