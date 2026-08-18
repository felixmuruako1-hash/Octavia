# Testing

Pest 3 on top of PHPUnit. `tests/Pest.php` binds every `Feature` test to `RefreshDatabase` and seeds `RolesAndPermissionsSeeder` before each test — every feature test starts from a clean, migrated database with roles/permissions already registered (so `User::factory()->learner()->create()` etc. can assign a real Spatie role immediately, without each test file re-seeding it).

## Organization

```
tests/Feature/{Auth,Courses,Assessments,Assignments,Media,Coding,
  Mentorship,Messaging,Notifications,Community,Payments,
  Certificates,Analytics,Admin}/*.php
tests/Unit/...
```

One directory per domain, mirroring `app/Domain/*`. Feature tests drive through real HTTP requests (`$this->actingAs($user)->post(route(...))`, `->assertOk()`/`assertForbidden()`/etc.) rather than calling Actions directly wherever an HTTP boundary exists to test — this is deliberate: several real bugs found during the build (missing `AuthorizesRequests` trait, the `ShouldBroadcastNow` reliability issue) only manifest at the HTTP-request layer and would have passed a test that called the underlying Action directly. Where a test does exercise an Action or Job directly, it's because the thing under test genuinely has no HTTP surface (e.g. a queued listener's side effects).

78 tests / 177 assertions at the time of writing, covering every domain's core business rules: enrollment and prerequisite gating, progress aggregation, quiz auto-grading, assignment/project submission and review state transitions, media upload validation and signed-URL delivery, coding-submission queuing (with `Queue::fake()` — no real Docker execution in the test suite, see below), mentor assignment, message delivery and cursor pagination, notification fan-out, community post/comment/reaction counters, Paystack webhook signature verification and fulfillment idempotency, certificate issuance, daily analytics aggregation, and admin authorization (including the self-suspension guard covered in `SECURITY.md`).

## What's faked vs. real

- `Queue::fake()` / `Notification::fake()` / `Mail::fake()` / `Event::fake()` (selectively, only for the assertion the test actually needs) — a test asserting "submitting an assignment notifies the mentor" fakes the queue and asserts the job/notification was dispatched with the right arguments, rather than actually draining a queue mid-test.
- `Http::fake()` — used for Paystack: tests assert the webhook signature-verification and re-verification-call logic against a faked Paystack HTTP response, without ever hitting Paystack's real API. Paystack itself is configured with stubbed test-mode keys (see `README.md`); no test suite run makes a real payment API call.
- `Storage::fake()` — media upload tests assert against a faked disk, checking the right disk/path/visibility rules were applied without writing to real storage.
- **Not faked**: the database. Every feature test runs against a real (SQLite-in-memory or MySQL, per `phpunit.xml`/`.env.testing`) migrated schema via `RefreshDatabase`, specifically so migration-level bugs (the alphabetical-ordering FK issues documented in `DATABASE.md`, the MySQL identifier-length issue) surface in the test suite rather than only in manual `migrate:fresh` runs. One portability fix worth calling out: `StartConversation::direct()` originally used `withCount('participants')->having(...)`, which MySQL accepts but SQLite rejects ("HAVING clause on non-aggregate query") — rewritten as an explicit `groupBy`/`havingRaw` query that both drivers execute identically, so the test suite's SQLite runs and a real MySQL environment behave the same way.

## Static analysis and style

```bash
./vendor/bin/pint            # fix
./vendor/bin/pint --test     # check only, used in CI
./vendor/bin/phpstan analyse # Larastan, config in phpstan.neon
```

Both run in CI (`.github/workflows/ci.yml`) before the test job, so a style violation or a type error is reported in seconds rather than after waiting for the full Pest suite.

## Manual verification beyond Pest

Pest's test environment uses different config than local/production (`.env.testing` typically sets `QUEUE_CONNECTION=sync`, `BROADCAST_CONNECTION=null` or similar) — which is exactly why it didn't catch the `ShouldBroadcastNow` synchronous-broadcast-failure bug during the build. Whenever a change touches queueing, broadcasting, or anything else sensitive to which driver is active, it's worth also running a live smoke test against `php artisan serve` with the actual local `.env` drivers (`database` queue, real Reverb process) rather than trusting Pest alone — see the bug's writeup in `QUEUE_ARCHITECTURE.md` for the concrete example of what that class of gap looks like.
