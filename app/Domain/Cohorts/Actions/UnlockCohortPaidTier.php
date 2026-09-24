<?php

namespace App\Domain\Cohorts\Actions;

use App\Domain\Cohorts\Events\CohortPaidTierUnlocked;
use App\Domain\Cohorts\Models\CohortEnrollment;
use App\Support\Enums\CohortEnrollmentStatus;

/**
 * Called only from FulfillPayment::fulfill() once Paystack has independently
 * verified the charge — never marks an enrollment paid on its own say-so.
 */
class UnlockCohortPaidTier
{
    public function handle(CohortEnrollment $enrollment): void
    {
        $enrollment->update([
            'status' => CohortEnrollmentStatus::Paid,
            'paid_at' => now(),
        ]);

        CohortPaidTierUnlocked::dispatch($enrollment->fresh());
    }
}
