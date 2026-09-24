<?php

namespace App\Domain\Notifications\Listeners;

use App\Domain\Cohorts\Events\CohortPaidTierUnlocked;
use App\Domain\Notifications\Notifications\CohortPaidTierUnlockedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendCohortPaidTierUnlockedNotification implements ShouldQueue
{
    public function handle(CohortPaidTierUnlocked $event): void
    {
        $event->enrollment->user->notify(new CohortPaidTierUnlockedNotification($event->enrollment));
    }
}
