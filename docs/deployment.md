# Deployment & Operations Guide

## Environments
- **Local**: Laravel Sail (Docker) + Vite dev server.
- **Staging**: Single app server, managed MySQL/Redis, S3 bucket, queue worker, Horizon dashboard.
- **Production**: HA setup with 2+ app servers behind load balancer, RDS MySQL Multi-AZ, Redis cluster, S3, CloudFront CDN.

## Prerequisites
- PHP 8.2, Composer 2.6
- Node 20 LTS, npm 10
- MySQL 8 / MariaDB 10.6+
- Redis 6+
- Queue worker (Supervisor / systemd)
- Storage (local/public or S3)

## Build Pipeline
1. `composer install --no-dev --optimize-autoloader`
2. `php artisan config:cache route:cache event:cache view:cache`
3. `npm ci && npm run build`
4. `php artisan migrate --force`
5. `php artisan storage:link`
6. Restart queue workers + Horizon.

## Environment Variables (Highlights)
- `APP_URL`, `APP_ENV`, `APP_KEY`
- `DB_*`
- `QUEUE_CONNECTION=redis`
- `CACHE_STORE=redis`
- `FILESYSTEM_DISK=s3`
- `BROADCAST_DRIVER=pusher` (or `ably`, `laravel-websockets`)
- `SANCTUM_STATEFUL_DOMAINS`
- `MAIL_MAILER`, `MAIL_FROM_*`
- `GOOGLE_CALENDAR_*` (for optional integration)

## Queue & Scheduler
- Run `php artisan queue:work --tries=3 --backoff=10` under Supervisor.
- Run `php artisan schedule:work` or cron `* * * * * php /path/artisan schedule:run >> /dev/null 2>&1`.
- Horizon for monitoring queue throughput + failed jobs.

## Logging & Monitoring
- Laravel Log to stack channel (daily). Ship to CloudWatch/ELK via Fluent Bit.
- Health check endpoint `/health` returning app/db/cache status.
- Uptime monitoring with Pingdom.

## Backup & Disaster Recovery
- Nightly DB snapshots, object storage versioning.
- `php artisan backup:run` (spatie/laravel-backup) recommended.
- Document restore procedure and RPO/RTO targets (12h / 2h).

## Deployment Steps (Zero Downtime)
1. Push to `main` triggers CI pipeline.
2. Artifact built (vendor + public/build) and uploaded to storage.
3. Deploy script pulls artifact to servers, swaps symlink, runs migrations.
4. Warm caches (`php artisan optimize`), restart Horizon/queue workers.
5. Run smoke tests via HTTP or Dusk.

## Post-Deployment Checklist
- Verify Horizon + queue workers online.
- Check logs for errors.
- Confirm websockets + notifications functioning.
- Run `php artisan config:show app.name` to ensure env loaded.

## Rollback Strategy
- Keep last 3 releases.
- `php artisan migrate:rollback --step=1` if needed (ensure backward-compatible migrations).
- Restore DB snapshot for catastrophic failures (last resort).

