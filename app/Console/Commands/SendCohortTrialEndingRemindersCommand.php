<?php

namespace App\Console\Commands;

use App\Domain\Cohorts\Actions\SendCohortFreeTrialEndingReminders;
use Illuminate\Console\Command;

class SendCohortTrialEndingRemindersCommand extends Command
{
    protected $signature = 'cohorts:send-trial-ending-reminders';

    protected $description = 'Notify trial-tier cohort students that their free weeks are almost over.';

    public function handle(SendCohortFreeTrialEndingReminders $action): int
    {
        $count = $action->handle();

        $this->info("Sent trial-ending reminders to {$count} student(s).");

        return self::SUCCESS;
    }
}
