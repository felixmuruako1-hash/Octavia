# Scalability

prompt.md ranks priorities Scalability > Reliability > Maintainability > Feature completeness. This document is where that ordering shows up concretely.

## Stateless app tier

No PHP-FPM process holds state that the next request needs. Sessions, cache, and queues are all backed by an external store (Redis in production, MySQL in local dev — see below), never `file`/`array`/local disk. That means any number of app-tier instances can sit behind a load balancer with zero session-affinity requirement — a request can land on a different instance than the one that served the login, and it still works, because the session lives in Redis/DB, not in that process's memory.

The one place this is easy to get wrong is uploaded media: nothing is ever written to local disk as a durable store. `MediaUploadService` writes to the `public`/`s3` filesystem disk (S3-compatible object storage in production), and video/file delivery happens via **signed URLs generated against that disk**, never by a PHP controller streaming file bytes. A PHP-FPM worker holding a 500MB video response open for the duration of a download is exactly the kind of stateful, unscalable behavior this architecture avoids.

## Local dev vs. production: driver swap only

| Concern | Production | Local (this workstation) |
|---|---|---|
| Cache | `redis` | `database` |
| Session | `redis` | `database` |
| Queue | `redis` + Horizon | `database` + `queue:work` |
| Broadcasting | Reverb (WebSocket) | Reverb (WebSocket) — Reverb itself doesn't need Redis for single-instance use |

This is purely `.env` configuration (`CACHE_STORE`, `SESSION_DRIVER`, `QUEUE_CONNECTION`). No application code branches on which driver is active. The reason: this workstation has no Redis installed and native Windows PHP can't load `ext-pcntl`/`ext-posix`, which Horizon requires unconditionally to manage worker processes. The `database` driver is a legitimate, supported Laravel queue/cache/session backend — slower under high concurrency than Redis (real row-level contention on the `jobs`/`cache`/`sessions` tables), but correct, and it proves the app tier is genuinely driver-agnostic rather than secretly coupled to Redis.

## Cache invalidation without cache tags

Laravel's native cache tags (`Cache::tags([...])->flush()`) only work on Redis, Memcached, the array driver, and DynamoDB — not on `database`, which this environment relies on locally, and which some production deployments may also choose for operational simplicity. Relying on tags would mean cache invalidation silently stops working the moment someone runs this on an untagged driver.

Instead, `App\Support\Caching\CacheVersion` implements a versioned-bucket pattern: each logical cache "bucket" (e.g. `course-catalog`, `mentor-directory`) has a version counter stored in cache itself. Every cache key reads as `{bucket}:v{version}:{...specifics}`. To invalidate an entire bucket, `CacheVersion::bump($bucket)` increments the counter — every previously-cached key for that bucket is now simply unreachable (nothing ever looks it up again) and ages out of the cache store naturally via normal eviction/TTL, without a synchronous delete-everything-matching-a-pattern operation, which itself doesn't exist on most cache drivers. This works identically on `database`, `redis`, or any other `Illuminate\Contracts\Cache\Store` implementation — it's built entirely out of ordinary `get`/`put`/`increment`, not driver-specific features.

## Denormalized reads, aggregated writes

Covered in detail in `DATABASE.md` and `QUEUE_ARCHITECTURE.md`: course progress percentages, community post counters, and all analytics dashboards read from columns/tables maintained by dedicated write paths (queued listeners, a scheduled command), never by aggregating raw rows at request time. This is the single biggest lever against the "one popular course/thread makes every page view slow" failure mode.

## Horizontal scaling path

Because the app tier is stateless and media/realtime are already externalized (object storage, Reverb as its own process), scaling out is "run more `app` containers behind the load balancer" — see `DEPLOYMENT.md` for the concrete Docker topology. Horizon's queue workers scale independently of web workers (separate container/process, separate supervisor definitions per named queue — see `QUEUE_ARCHITECTURE.md`), so a spike in, say, certificate PDF generation doesn't starve web request handling or vice versa.
