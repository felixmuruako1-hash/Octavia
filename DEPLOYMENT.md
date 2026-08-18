# Deployment

## Docker topology

`docker-compose.yml` defines six services, each a separate scalable unit — this is the production shape even though it isn't runnable on the local workstation this was built on (no Docker installed there; see `README.md`'s environment-reality note).

| Service | Image | Role |
|---|---|---|
| `app` | built, `app` stage | PHP-FPM, executes application code, talks FastCGI to `nginx` |
| `nginx` | built, `web` stage | serves static assets directly, proxies PHP requests to `app:9000` |
| `horizon` | same image as `app` | `php artisan horizon` — all queue workers, per named supervisor (see `QUEUE_ARCHITECTURE.md`) |
| `reverb` | same image as `app` | `php artisan reverb:start` — the WebSocket server |
| `scheduler` | same image as `app` | loops `php artisan schedule:run` every 60s (no system cron inside the container) |
| `mysql` | `mysql:8.4` | primary datastore, with a healthcheck other services `depends_on` |
| `redis` | `redis:7-alpine` | cache/session/queue backend |

`app`, `horizon`, `reverb`, and `scheduler` all run from the **same built image** (`octavia-app:local`) with different `command`/`entrypoint` — one Dockerfile target, four different processes, so there's no risk of the queue worker running different application code than the web tier.

## Multi-stage Dockerfile

1. **`vendor`** (composer:2) — installs PHP dependencies only, `--no-dev --optimize-autoloader`. Requires `--ignore-platform-req=ext-pcntl --ignore-platform-req=ext-posix` at build time too, since the Composer image's PHP doesn't carry those extensions either — the *runtime* image (`app` stage, `php:8.3-fpm-alpine`) does install `pcntl` for real, which is what Horizon actually needs at runtime.
2. **`frontend`** (node:22-alpine) — `npm ci && npm run build`, producing the versioned Vite manifest and hashed assets under `public/build`.
3. **`app`** (php:8.3-fpm-alpine) — the runtime image. Installs only the PHP extensions actually used (`pdo_mysql`, `intl`, `zip`, `gd`, `pcntl`, `opcache`, `redis` via PECL, ...), copies in vendor/ and built assets from the earlier stages (source code and node_modules never touch this final image), drops root (`USER octavia`, uid 1000), and runs as `php-fpm` listening on 9000.
4. **`web`** (nginx:1.27-alpine) — serves `public/` directly for static assets and proxies everything else to `app` over FastCGI. Nginx never executes PHP itself and never has the application source mounted read-write.

Each build stage only copies what it needs (e.g. `frontend` doesn't get the full app source until it needs to run `vite build` against Blade's asset references), keeping the final `app` image lean and keeping a change to, say, a Blade template from invalidating the `vendor` layer's build cache.

## Zero/minimal-downtime deploys

The stateless app tier (`SCALABILITY.md`) is what makes this possible: because no request-serving container holds session/cache state locally, a rolling deploy — bring up new `app`/`nginx` containers, health-check them, drain and stop the old ones — never drops an in-flight user session. The one process that *does* need care during a deploy is `horizon`: a job mid-execution when its container is replaced should be allowed to finish. `php artisan horizon:terminate` (rather than a hard `docker stop`) tells Horizon to stop accepting new jobs and exit once current jobs complete, which the deploy orchestrator should call before replacing the `horizon` container, with a grace period before the hard kill.

`reverb` is the one genuinely stateful-in-memory service (open WebSocket connections). Replacing it drops connected clients' sockets; Echo's client-side reconnect logic re-subscribes automatically, and because broadcasting is never the source of truth (`REALTIME.md`), a brief reconnect window loses no data — clients that missed a broadcast still see correct state on their next fetch/page load.

## CI/CD

`.github/workflows/ci.yml` runs on every push/PR: install dependencies → code style check (Pint, `--test`) → static analysis (Larastan/PHPStan) → Pest test suite (SQLite in-memory, per `phpunit.xml` — no service container needed) → build frontend assets (`npm run build`) → build the Docker image (validates the Dockerfile itself stays buildable). See the workflow file for the exact job graph; it intentionally fails fast (style/analysis before the slower test/build steps) so a trivial style violation doesn't wait on a full test run to be reported.
