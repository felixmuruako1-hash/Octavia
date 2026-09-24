<?php

namespace App\Console\Commands;

use App\Domain\Cohorts\Actions\SendUpcomingCohortSessionReminders;
use Illuminate\Console\Command;

class SendCohortSessionRemindersCommand extends Command
{
    protected $signature = 'cohorts:send-session-reminders';

    protected $description = 'Notify enrolled students about cohort live classes starting within the hour.';

    public function handle(SendUpcomingCohortSessionReminders $action): int
    {
        $count = $action->handle();

        $this->info("Sent reminders for {$count} upcoming session(s).");

        return self::SUCCESS;
    }
}
