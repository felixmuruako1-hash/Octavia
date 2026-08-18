# Security

## Authentication & sessions

Laravel Fortify handles registration, login, password reset, email verification, and two-factor authentication (TOTP, via `TwoFactorAuthenticatable`). Passkeys (WebAuthn) are supported via `laravel/passkeys` (`PasskeyAuthenticatable` + `PasskeyUser` contract on `User`). API access uses Sanctum personal access tokens, scoped per token.

`App\Http\Middleware\ThrottleGuestAuthActions` adds rate limits Fortify doesn't ship with by default — specifically on registration and password-reset requests, keyed by IP, to blunt account-enumeration and mass-registration abuse. Named rate limiters (`App\Providers\RateLimiterServiceProvider`) also cover login attempts, messaging send rate, community post rate, and coding-submission rate — each tuned to the abuse pattern it's stopping (login: brute force; messaging/posting: spam; coding submissions: resource exhaustion against the execution driver).

## Authorization: policies + the administrator bypass

Every domain model with meaningful access control has a Policy (`app/Domain/*/Policies`), registered in `App\Providers\DomainServiceProvider`. That provider also registers one blanket rule:

```php
Gate::before(fn (User $user) => $user->isAdministrator() ? true : null);
```

This keeps individual policies free of repeated `if ($user->isAdministrator()) return true;` boilerplate. **The tradeoff is real, not theoretical**: `Gate::before` runs before any specific policy method, so an administrator bypasses every check that policy would otherwise make — including checks that exist specifically to protect the administrator's own account. This was caught by a test (`tests/Feature/Admin/AdminAccessTest.php`, "an administrator can suspend a user but not themselves") that expected a 403 from `UserPolicy::suspend()`'s self-check and got a redirect instead, because the bypass short-circuited before the policy method ever ran.

The fix is deliberately **not** "make the bypass smarter" — a `Gate::before` that starts inspecting *which* permission is being checked reintroduces the boilerplate it exists to remove, and every future safety invariant would need the same treatment. Instead, invariants that must hold *even for administrators* are enforced directly in the controller, redundantly with (and independent of) the policy layer:

```php
// AdminUserController::updateStatus
abort_if($request->user()->is($user), 403, 'You cannot change your own account status.');
```

If you add a new admin-facing destructive action, ask whether an administrator acting on their own account is a case that must be blocked — if so, guard it explicitly in the controller; do not assume the policy will catch it.

## Payments: the Paystack webhook trust boundary

`PaystackWebhookController` is the only way a payment is ever marked fulfilled — the client-side "payment successful" redirect is purely UX and never fulfills anything. The webhook handler:

1. Verifies the `x-paystack-signature` header as `HMAC-SHA512(rawRequestBody, secretKey)`, constant-time compared. Requests that fail this check are rejected before any other processing — the raw body is never parsed or trusted first.
2. **Re-verifies the transaction server-to-server** against Paystack's `/transaction/verify/{reference}` API rather than trusting the webhook payload's `status` field outright. A webhook payload can in principle be replayed or (if the signature check were ever weakened) forged; the second server-to-server call closes that gap by asking Paystack directly, using the secret key, whether the transaction really succeeded.
3. Fulfillment (`FulfillPayment` action) runs inside a DB transaction and is **idempotent, keyed by `reference`** — Paystack retries webhooks on non-2xx responses, and a payment already marked fulfilled short-circuits rather than double-granting access or double-issuing a certificate.

The webhook route is CSRF-exempt (`bootstrap/app.php`) because Paystack's servers can't supply a Laravel CSRF token — this is safe specifically because signature verification (step 1) replaces CSRF as the trust mechanism for this route, not because the route is otherwise unprotected.

## Untrusted code never runs in PHP-FPM

Covered in full in `CODING_EXECUTION.md`. The short version: user-submitted code for the coding-sandbox feature is never `eval`'d, `exec`'d, or otherwise run inside a web-request process. It's queued, picked up by a worker, and executed only through the `CodeExecutionDriver` abstraction — the `NullCodeExecutionDriver` (safe no-op, the default until a real sandbox is provisioned) or `DockerCodeExecutionDriver` (network-isolated, resource-limited container).

## Mass assignment

Every model's `$fillable` is an explicit allow-list, never `$guarded = []`. The one attribute worth calling out is `User::$fillable` including `status` — deliberately, with a comment at the point of declaration explaining that it's only ever written through the admin-only, policy-gated `AdminUserController::updateStatus` path, never through user self-service profile updates (which use a separate, narrower validated request).

## Strict Eloquent mode

`Model::preventLazyLoading()` and `Model::preventSilentlyDiscardingAttributes()` are enabled outside production (`AppServiceProvider`) — lazy loading is a scalability footgun (N+1 queries), and silently discarding attributes not in `$fillable` hides mass-assignment bugs that would otherwise fail loudly in development. `preventAccessingMissingAttributes()` is deliberately **not** enabled — it fires on ordinary `Model::create()` calls that omit a nullable column, which is normal, correct usage, not a bug.
