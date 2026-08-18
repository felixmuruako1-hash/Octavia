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
