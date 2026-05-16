# Production Checklist

## Route fix
- Admin routes use the `admin.` prefix from `web.php`; route names in `routes/admin.php` are relative (e.g. `dashboard` → `admin.dashboard`).

## Queue
- Set `QUEUE_CONNECTION=database` or `redis`. Run a worker: `php artisan queue:work` (or use Supervisor for a long-running process).
- Failed jobs: `php artisan queue:failed` and `php artisan queue:retry all`.

## Cache
- Prefer `CACHE_STORE=redis` in production. Use `CACHE_PREFIX` if multiple apps share Redis.

## Storage
- Run `php artisan storage:link` so `public/storage` points to `storage/app/public` for public uploads.

## Logging
- Set `LOG_CHANNEL=production` (daily + stderr) or `LOG_CHANNEL=daily`. Use `LOG_DAILY_DAYS=14` to retain logs.

## Central error handling
- Exceptions (except validation) are reported to the `daily` log with URL, method, and user id in `bootstrap/app.php`.
