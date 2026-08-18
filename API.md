# API

## What actually exists today

Octavia's primary interface is server-rendered Blade + Livewire — that's how every mockup in `designs/` is implemented, and it's what the vast majority of the application logic serves. A **versioned JSON API seam** exists at `/api/v1`, authenticated via Sanctum, but today it exposes exactly one endpoint:

```
GET /api/v1/user   (auth:sanctum)   → the authenticated user's own record
```

This is deliberate, not an oversight: prompt.md §26 calls for the API to be versioned and Sanctum-authenticated so that a future mobile client or third-party integration has a stable, correctly-authenticated seam to build against — without speculatively building out a full parallel JSON API for every domain when nothing in this build consumes one yet. Building `/api/v1/courses`, `/api/v1/messages`, etc. ahead of an actual API consumer would mean guessing at response shapes, pagination conventions, and versioning boundaries with no real client to validate them against — exactly the kind of premature abstraction this codebase otherwise avoids.

## Conventions the seam already establishes, for whoever extends it

- **Prefix and namespace**: every route lives under `Route::prefix('v1')->name('api.v1.')`, in `routes/api.php`. A breaking `v2` would be a new prefix/group, not a modification of `v1` routes in place.
- **Auth**: `auth:sanctum` middleware, personal access tokens. Web session auth (the `web` guard) is never accepted on `/api/*` routes — API clients authenticate with a Sanctum token, full stop, keeping the two auth models from bleeding into each other.
- **Identifiers**: any resource the API exposes must serialize on `ulid`, never `id` — same rule as every Blade view and web route (see `DATABASE.md`). `$request->user()` returning the full model in the one existing endpoint is the one place this needs care if extended: reaching for an `Api\UserResource` (rather than serializing the model directly) before adding a second endpoint would enforce that boundary rather than relying on `$hidden`/discipline alone.
- **Realtime stays out of the JSON API's scope**: WebSocket channel auth (`routes/channels.php`) is a separate concern from `/api/v1` — see `REALTIME.md`.

## Extending it

When a real consumer for a given domain shows up (mobile app, partner integration), add that domain's endpoints under `v1` following the pattern above, backed by the same Actions the web controllers already call — an API controller should be a thin adapter over an existing Action, not a second implementation of the same business logic.
