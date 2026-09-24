<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Runs once, early, well after midnight in any deployed timezone — the
// admin dashboard's "yesterday" numbers are always available by the
// time anyone in the morning looks at them (prompt.md §31).
Schedule::command('analytics:aggregate-daily')
    ->dailyAt('00:10')
    ->onOneServer()
    ->withoutOverlapping();

// Belt-and-braces cleanup for subscriptions whose lapse was never
// confirmed by a webhook (see ExpireStaleSubscriptions) — access itself
// never depends on this having run yet.
Schedule::command('subscriptions:expire-stale')
    ->dailyAt('00:20')
    ->onOneServer()
    ->withoutOverlapping();

// A live class is worth a reminder close to when it actually starts, not a
// daily digest — checked often enough that "starting within the hour"
// reliably catches every session once before it begins.
Schedule::command('cohorts:send-session-reminders')
    ->everyFifteenMinutes()
    ->onOneServer()
    ->withoutOverlapping();

Schedule::command('cohorts:send-trial-ending-reminders')
    ->dailyAt('09:00')
    ->onOneServer()
    ->withoutOverlapping();
