<?php

namespace App\Domain\Notifications\Listeners;

use App\Domain\Cohorts\Events\CohortRecordingAvailable;
use App\Domain\Cohorts\Models\CohortEnrollment;
use App\Domain\Notifications\Notifications\CohortRecordingAvailableNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;

class SendCohortRecordingAvailableNotification implements ShouldQueue
{
    public function handle(CohortRecordingAvailable $event): void
    {
        $students = CohortEnrollment::where('cohort_id', $event->session->cohort_id)
            ->where('course_id', $event->session->course_id)
            ->with('user')
            ->get()
            ->pluck('user');

        Notification::send($students, new CohortRecordingAvailableNotification($event->session));
    }
}
