<?php

namespace App\Domain\Notifications\Listeners;

use App\Domain\Cohorts\Events\CohortEnrollmentCreated;
use App\Domain\Notifications\Notifications\CohortSignupConfirmationNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendCohortSignupConfirmation implements ShouldQueue
{
    public function handle(CohortEnrollmentCreated $event): void
    {
        $event->enrollment->user->notify(new CohortSignupConfirmationNotification($event->enrollment));
    }
}
