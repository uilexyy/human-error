# human-error

Laravel 12 project (PHP ^8.2, stock skeleton — no custom app code yet).

## Quick start

```bash
composer run setup    # install + .env + key + migrate + npm install + npm build
```

## Development

```bash
composer run dev      # concurrently: php artisan serve + queue:listen + pail + vite
```

## Testing

```bash
composer run test     # config:clear then artisan test (PHPUnit)
```

Tests use in-memory SQLite — no external DB needed.

## Database

- Default: SQLite (`database/database.sqlite`, file-based in dev, `:memory:` in tests)
- Session, cache, and queue all default to `database` driver (SQLite-backed)

## Linting

```bash
./vendor/bin/pint     # Laravel Pint (PHP CS Fixer wrapper)
```

## Frontend

- Vite 7 + Tailwind CSS 4 + `laravel-vite-plugin`
- Entrypoints: `resources/css/app.css`, `resources/js/app.js`
- Build: `npm run build`, dev: `npm run dev` (or via `composer run dev`)

## Structure

| Path | Purpose |
|---|---|
| `app/` | PHP app code (Models, Http/Controllers, Providers) |
| `routes/web.php` | Web routes |
| `routes/console.php` | Artisan commands |
| `tests/Feature/`, `tests/Unit/` | PHPUnit test suites |
| `resources/views/` | Blade templates |
| `database/migrations/` | DB migrations |
| `config/` | Laravel config files |
| `public/index.php` | HTTP entrypoint |
