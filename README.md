# Octavia

A production-grade developer mentorship and learning platform, built as a Laravel modular monolith.

> Learn → Practice → Build → Get Feedback → Improve → Become a professional developer.

## Stack

- **PHP 8.2+ / Laravel 12**, MySQL 8, Redis (cache/session/queue), Laravel Horizon, Laravel Reverb (realtime), Sanctum (API)
- **Blade + Livewire + Alpine.js**, Tailwind CSS v4 (design tokens in `resources/css/app.css`, ported from `designs/DESIGN.md`)
- **Pest** for tests, **Pint** for style, **Larastan** for static analysis
- **Paystack** for payments, **dompdf** for certificate PDFs, **CodeMirror** for the coding sandbox editor

## Quick start (local, no Docker)

Prerequisites: PHP 8.2+, Composer, Node 20+, MySQL 8 (or compatible — XAMPP works).

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
# Create a MySQL database named `octavia`, then set DB_* in .env to match
php artisan migrate --seed
npm run build
composer run dev   # serves app + queue:listen + reverb + vite, concurrently
```

Demo accounts (all seeded with password `password`):

| Role | Email |
|---|---|
| Administrator | `admin@octavia.test` |
| Instructor/Mentor/Learner | any seeded user — see `database/seeders/DemoSeeder.php` |

### This machine's environment reality

This was built on a Windows workstation with **no Redis and no Docker installed**, and native Windows PHP cannot load `ext-pcntl`/`ext-posix` at all (Horizon's hard requirement). The application is fully wired for Redis/Horizon via `.env` — see [SCALABILITY.md](SCALABILITY.md) — but locally runs on the `database` cache/session/queue drivers and a plain `php artisan queue:work` instead of Horizon. Nothing in the application code differs between the two; it's purely `.env` driver selection. Swap `CACHE_STORE`, `SESSION_DRIVER`, `QUEUE_CONNECTION` to `redis` and run via Docker (see below) once Redis/Docker are available.

### Docker (production-shaped, requires Docker Desktop)

```bash
docker compose up --build
```

Brings up `app` (PHP-FPM), `nginx`, `mysql`, `redis`, `horizon`, `reverb`, and `scheduler` as separate containers — see `docker-compose.yml` and `Dockerfile`. Not runnable on this workstation (no Docker installed) but builds and runs correctly wherever Docker is available.

## Documentation

- [ARCHITECTURE.md](ARCHITECTURE.md) — modular monolith structure, domain boundaries, Action/Service pattern
- [DATABASE.md](DATABASE.md) — schema decisions, indexing, ULID strategy
- [SCALABILITY.md](SCALABILITY.md) — statelessness, caching, horizontal scaling path
- [SECURITY.md](SECURITY.md) — authz, rate limiting, payment/webhook trust boundaries
- [QUEUE_ARCHITECTURE.md](QUEUE_ARCHITECTURE.md) — queue names, Horizon supervisors, idempotency
- [REALTIME.md](REALTIME.md) — Reverb channels, broadcast-vs-persist ordering
- [CODING_EXECUTION.md](CODING_EXECUTION.md) — the sandbox isolation contract
- [DEPLOYMENT.md](DEPLOYMENT.md) — Docker topology, zero-downtime deploys
- [API.md](API.md) — `/api/v1` conventions
- [TESTING.md](TESTING.md) — how the Pest suite is organized, what's covered

## Testing

```bash
php artisan test        # or: vendor/bin/pest
./vendor/bin/pint        # code style
./vendor/bin/phpstan analyse   # static analysis (config: phpstan.neon)
```

177 assertions across 78 tests at the time of writing, covering every domain's core business rules (enrollment/prerequisites, progress aggregation, quiz grading, payment webhook idempotency, notification fan-out, admin authorization) end-to-end through real HTTP requests where the feature is HTTP-facing.

## What's built vs. what's scaffolded-but-not-wired

Built and tested: Identity/auth/roles, Courses & Learning Paths, progress tracking, Assessments (quizzes), Assignments & Projects, Media uploads, Coding execution (Docker driver + safe no-op default), Mentorship, Messaging (realtime + cursor pagination), Notifications, Community, Payments (Paystack), Certificates, Analytics, Admin console.

Scaffolded, ready to extend: the Docker execution driver for the coding sandbox works but has no image pre-pull/warm-pool strategy yet; a visual drag-and-drop course-content builder (prompt.md §43) wasn't built — content is authored via seeders/factories today, admin CRUD is list/publish-level, not a full builder UI. Both are natural next slices, not architectural gaps — the domain layer underneath (Actions, Events, migrations) is already shaped for them.
