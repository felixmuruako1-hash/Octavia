# Realtime

Laravel Reverb (self-hosted WebSocket server, Pusher-protocol-compatible) on the server; `laravel-echo` + `pusher-js` on the client.

## Persist-then-broadcast, never realtime-as-source-of-truth

The governing rule (prompt.md, and reinforced by the `ShouldBroadcastNow` bug described in `QUEUE_ARCHITECTURE.md`): a WebSocket message is always a *notification that a write already happened*, never the write itself. A client that never receives a broadcast (page was closed, Reverb was briefly down, connection dropped) must still see correct state on next page load, because that load reads from the database — the exact same rows the broadcast was describing. Nothing in this app treats a broadcast payload as data to be trusted or persisted client-side beyond optimistic UI rendering.

Concretely: `App\Domain\Messaging\Actions\SendMessage` writes the `messages` row inside a transaction, and only after that succeeds does the controller return a response; the `MessageSent` event (which triggers the broadcast) fires from the same action but is queued (see `QUEUE_ARCHITECTURE.md`) — its delivery is decoupled from, and can never roll back or fail, the write that already committed.

## Channels

All realtime channels are **private**, authorized in `routes/channels.php`:

| Channel | Authorization |
|---|---|
| `conversations.{ulid}` | requesting user must be a participant (`conversation_participants` row exists) |
| `code-submissions.{ulid}` | requesting user must own the submission |
| `App.Models.User.{id}` | Laravel's default private user notification channel — requesting user must be that user |

`routes/channels.php` is the single source of truth for these. `conversations`/`code-submissions` are named on the model's `ulid`, not `id` — consistent with the rule that `id` never leaves the server (see `DATABASE.md`); the Echo client only ever sees the same public identifier already present in the page's Blade-rendered data. The one exception is the built-in `App.Models.User.{id}` notification channel, which is Laravel/Echo's own convention (`notifiable->id` is baked into `Notifiable::receivesBroadcastNotificationsOn()`) and stays on the internal `id` rather than being overridden.

## What's broadcast

- `MessageSent` → new message appears in an open conversation without a page reload; unread counters update via the same event on the recipient's side.
- `CodeExecutionCompleted` → the coding sandbox UI (polling-free) flips from "running" to showing stdout/stderr/exit code the moment the queued execution job finishes.
- Queued database notifications (assignment reviewed, mentor assigned, quiz graded, ...) broadcast on the recipient's private `App.Models.User.{id}` channel, giving live notification-bell updates without polling.

Each of these follows the same shape: an Action performs the write, fires a domain event, `EventServiceProvider` maps a queued listener (or the event itself is `ShouldBroadcast + ShouldQueue`) that serializes only the public-safe fields (`ulid`s, not `id`s; no unrelated user data) into the broadcast payload via `broadcastWith()`.

## Local development without Reverb running

Because broadcasting is always queued, the app is fully functional with Reverb simply not running — queued broadcast jobs will fail and retry (or sit failed) but every persisted write already succeeded and is visible on normal page loads. This was verified directly during the build (the smoke test that caught the `ShouldBroadcastNow` bug ran with no Reverb process at all). `composer run dev` starts Reverb alongside the app for local development, but its absence is a degraded-realtime failure mode, not a broken-app failure mode.
