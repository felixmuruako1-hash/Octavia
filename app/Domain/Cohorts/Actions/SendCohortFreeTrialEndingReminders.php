<?php

namespace App\Domain\Cohorts\Actions;

use App\Domain\Cohorts\Models\Cohort;
use App\Domain\Notifications\Notifications\CohortFreeTrialEndingSoonNotification;
use App\Support\Enums\CohortEnrollmentStatus;

/**
 * currentWeek() is derived, not a database column, so this walks currently
 * running cohorts in PHP rather than expressing "last free week" as a
 * single query — cohort counts stay small enough that this is cheap.
 */
class SendCohortFreeTrialEndingReminders
{
    public function handle(): int
    {
        $notified = 0;

        $runningCohorts = Cohort::whereNotNull('starts_at')
            ->whereNotNull('ends_at')
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now())
            ->get();

        foreach ($runningCohorts as $cohort) {
            if ($cohort->currentWeek() !== $cohort->free_weeks) {
                continue;
            }

            $enrollments = $cohort->enrollments()
                ->where('status', CohortEnrollmentStatus::Trial)
                ->whereNull('free_trial_reminder_sent_at')
                ->with(['user', 'course'])
                ->get();

            foreach ($enrollments as $enrollment) {
                $enrollment->user->notify(new CohortFreeTrialEndingSoonNotification($enrollment));
                $enrollment->update(['free_trial_reminder_sent_at' => now()]);
                $notified++;
            }
        }

        return $notified;
    }
}
