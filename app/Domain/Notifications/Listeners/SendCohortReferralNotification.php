<?php

namespace App\Domain\Notifications\Listeners;

use App\Domain\Cohorts\Events\CohortReferralFlagged;
use App\Domain\Notifications\Notifications\CohortReferralNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendCohortReferralNotification implements ShouldQueue
{
    public function handle(CohortReferralFlagged $event): void
    {
        $event->enrollment->user->notify(new CohortReferralNotification($event->enrollment));
    }
}
