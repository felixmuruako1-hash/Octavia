# Architecture

Octavia is a **modular monolith**: one Laravel codebase, one deployable artifact, but domain boundaries are real and enforced by directory structure and namespacing, not just convention.

## Domain layout

```
app/Domain/{Identity,Learning,Courses,Assessments,Assignments,Coding,
  Mentorship,Messaging,Community,Notifications,Payments,Certificates,
  Analytics,Media,Administration}/
    Models/       Eloquent models owned by this domain
    Actions/       single-purpose classes: the actual business logic
    Services/      stateful/external-facing helpers (PaystackClient, CourseCatalog)
    Events/        domain events other modules react to
    Listeners/      reactions to events, often queued
    Jobs/           queued work (PDF generation, code execution, ...)
    Policies/       authorization rules for this domain's models
```

One exception: `App\Models\User` stays in the Laravel-conventional `app/Models` location rather than under `app/Domain/Identity/Models` — Sanctum, Fortify, spatie/permission, and `config/auth.php` all assume `App\Models\User` by convention, and fighting that convention would cost more than the domain-purity gain. The **Identity domain's logic** (policies, the `HasUlidIdentifier` concern, role/permission wiring) still lives under `app/Domain/Identity` and `app/Support` — only the model class itself stays put.

## Why Actions, not Services-for-everything or Repositories

Controllers are thin. Each meaningful write operation is a single-method `Action` class (`EnrollUserInCourse`, `SubmitQuizAttempt`, `FulfillPayment`, ...) — easy to unit test, easy to call from a controller, a console command, or a queued job without duplicating logic. Repositories were deliberately skipped: Eloquent already is the repository layer for a monolith this size, and an extra abstraction over it would have added indirection without adding real flexibility (per prompt.md §2: "avoid unnecessary repository patterns").

`Services` are used only where there's real state or an external boundary to wrap: `PaystackClient` (HTTP API), `CourseCatalog` (caching layer), `MediaUploadService` (validation + disk abstraction), `UnreadMessageCounter` (a query worth naming and reusing).

## Cross-domain wiring

Domains talk to each other through **events**, registered centrally in `App\Providers\EventServiceProvider` (not via Laravel's directory-based auto-discovery, since domain listeners don't live under `app/Listeners`). Example chain:

```
LessonCompleted → UpdateCourseProgress (queued) → may fire CourseCompleted
CourseCompleted → SendCourseCompletedNotification (queued)
                → QueueCertificateGeneration → GenerateCertificate (queued)
                                              → CertificateIssued
                                              → SendCertificateIssuedNotification (queued)
```

No domain reaches into another domain's Eloquent internals to make this happen — Assessments doesn't know Notifications exists; it only fires `QuizCompleted` and lets `EventServiceProvider` decide who's listening.

Authorization policies are registered the same way, in `App\Providers\DomainServiceProvider`, which is also where the one blanket rule lives: `Gate::before` lets administrators bypass ordinary policy checks, so individual policies stay free of `if ($user->isAdministrator())` boilerplate. (One consequence of that blanket bypass — an admin could otherwise suspend their own account — is guarded explicitly in `AdminUserController` rather than relying on the bypassable policy layer; see `SECURITY.md`.)

## Public identifiers: ULID alongside bigint, not instead of it

`App\Support\Concerns\HasUlidIdentifier` adds a `ulid` column to user-facing models (`users`, `courses`, `lessons`, `messages`, ...) and makes it the route-model-binding key. Internal foreign keys and joins still use the ordinary auto-increment `id` — narrower, faster to index and join, and it doesn't require touching every migration and every third-party package's own migration (Sanctum's `personal_access_tokens`, spatie/permission's `model_has_roles`, ...) to switch to ULID primary keys. This is the pragmatic reading of prompt.md §5 ("prefer ULIDs for public-facing identifiers... do not expose sequential IDs unnecessarily") without paying the cost of ULID primary keys across the entire schema. See `DATABASE.md` for the full reasoning.

## Assignments and Projects share one schema

`assignments` has a `kind` column (`assignment` | `project`) rather than two near-identical tables. Prompt.md's project submission fields (GitHub repo, live URL, files) are the same fields an assignment submission needs, and the review workflow (submit → under review → approved/resubmission required) is identical. Duplicating it would have been two schemas and two controllers maintaining the same state machine.
