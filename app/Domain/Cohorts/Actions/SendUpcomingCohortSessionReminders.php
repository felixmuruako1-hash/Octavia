<?php

namespace App\Domain\Cohorts\Actions;

use App\Domain\Cohorts\Models\CohortEnrollment;
use App\Domain\Cohorts\Models\CohortSession;
use App\Domain\Notifications\Notifications\CohortSessionReminderNotification;
use App\Support\Enums\CohortSessionStatus;
use Illuminate\Support\Facades\Notification;

/**
 * A single "class is starting soon" broadcast per session, not a per-student
 * event — reminder_sent_at dedupes on the session row itself.
 */
class SendUpcomingCohortSessionReminders
{
    public function handle(): int
    {
        $sessions = CohortSession::where('status', CohortSessionStatus::Scheduled)
            ->whereNull('reminder_sent_at')
            ->whereBetween('scheduled_at', [now(), now()->addHour()])
            ->get();

        foreach ($sessions as $session) {
            $students = CohortEnrollment::where('cohort_id', $session->cohort_id)
                ->where('course_id', $session->course_id)
                ->with('user')
                ->get()
                ->pluck('user');

            Notification::send($students, new CohortSessionReminderNotification($session));

            $session->update(['reminder_sent_at' => now()]);
        }

        return $sessions->count();
    }
}
