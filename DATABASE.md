# Database

MySQL 8, `InnoDB`, `utf8mb4`. This document covers the schema decisions that aren't self-evident from the migrations.

## Bigint primary keys + ULID for public exposure

Every table keeps an ordinary auto-increment `id bigint` as its primary key and the target of every foreign key. User-facing models additionally carry a `ulid char(26)` (unique-indexed) via `App\Support\Concerns\HasUlidIdentifier`, which also overrides `getRouteKeyName()` so routes bind on `ulid`, not `id`.

Why not ULID-as-primary-key everywhere (the more "purist" reading of prompt.md §5): every first-party migration, plus Sanctum's `personal_access_tokens`, spatie/permission's `model_has_roles`/`model_has_permissions`, and Fortify's tables all assume integer/bigint foreign keys against `users.id`. Making `id` itself a ULID means either patching every vendor migration or living with a hybrid where some FKs are ULID and some aren't — worse than the current, consistent hybrid. Bigint FKs are also 8 bytes vs. 26-byte ULID strings: meaningfully smaller indexes and faster joins at the volumes this schema is built for (course catalogs, message history, analytics rollups). The public/private boundary is fully achieved by never selecting or exposing `id` in any route, API resource, or Blade view — `ulid` is the only identifier that leaves the server.

## Cursor pagination over offset pagination

Time-ordered, potentially large collections — `messages`, `community_posts`, `payments`, course listings — use Laravel's `cursorPaginate()` instead of `paginate()`. Offset pagination on a `messages` table degrades badly past a few thousand rows per conversation (`OFFSET 50000` still scans and discards 50,000 rows); cursor pagination seeks directly via an indexed `(conversation_id, id)` or `(conversation_id, created_at, id)` composite, so page N costs the same as page 1 regardless of how deep into history it is.

## Denormalized counters, not live aggregates

`community_posts.comments_count` and `community_posts.reactions_count` are real columns, maintained by the write paths that create/delete comments and reactions (`increment()`/`decrement()` inside the relevant Actions), not `withCount()` at read time. Same logic for `course_progress` (percentage complete, lessons completed) — maintained by `UpdateCourseProgress`, a queued listener on `LessonCompleted`, never recomputed by summing `lesson_progress` rows on every page view. This trades a small amount of write-path complexity (the counter and the source-of-truth rows can theoretically drift if a write path is ever added that forgets to update them) for read paths that stay O(1) regardless of course size or thread length. See `SCALABILITY.md`.

## `assignments.kind` instead of a separate `projects` table

Assignments and Projects (prompt.md's Assignments domain and Projects domain) share one table with a `kind` enum (`assignment` | `project`) because their schema and state machine (draft → submitted → under_review → approved / changes_requested) are identical; the only difference is how the mentorship/course workflow surfaces them. Splitting them would have meant duplicating the submission, review, and grading tables for no behavioral difference.

## Analytics tables are write-once-per-day, not views

`daily_platform_statistics`, `daily_course_statistics`, `daily_mentor_statistics`, `daily_revenue_statistics` are ordinary tables populated once daily by `AggregateDailyStatisticsCommand` (scheduled at `00:10`, `onOneServer()`, `withoutOverlapping()`), not database views or per-request aggregation queries. The admin analytics dashboard only ever reads these tables. This means analytics are up to 24h stale by design — an explicit tradeoff prompt.md's scalability priority calls for (never let a dashboard query scan `payments`/`lesson_progress` directly at read time).

One gotcha specific to these models: none of the 4 analytics models cast their `date` column to Eloquent's `'date'` cast. That cast re-serializes to a full datetime string (`2026-08-17 00:00:00`) on save/compare, which breaks an exact-match `where('date', $today->toDateString())` lookup used by the aggregation command's upsert-by-day logic. The column stays an uncast string compared against `Carbon::toDateString()` on both sides.

## Migration ordering

Laravel runs migrations in filename order, which is normally timestamp order — but several tables in this schema were authored in the same working session and given the same generated timestamp, so filename *alphabetical* order silently won over *declared* FK dependency order in a few cases (e.g. `..._community_post_tag_table.php` alphabetically preceding `..._community_posts_table.php` despite depending on it). Where this happened, the dependent migration's filename was manually suffixed (e.g. `..._212818b_...`) to force it after its dependency. If you add a migration with a foreign key, double-check its filename sorts after the table it references — Laravel will not reorder for you.

## Full-text and search

No dedicated search engine (Meilisearch/Algolia) is wired up. Course/community search uses indexed `LIKE`/`WHERE` filtering, which is adequate at the catalog sizes this platform targets at launch. If catalog size grows past a few thousand courses or posts, prompt.md §14/§37's "keep the app tier stateless, prefer horizontal scale" principle points at adding a dedicated search service behind a driver interface rather than MySQL full-text indexes — noted here as the natural next step, not built speculatively now.
