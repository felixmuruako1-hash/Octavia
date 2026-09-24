<?php

namespace App\Domain\Cohorts\Actions;

use App\Domain\Cohorts\Events\CohortReferralFlagged;
use App\Domain\Cohorts\Models\CohortEnrollment;
use App\Models\User;

/**
 * Referral eligibility is always an admin's manual judgment call — no
 * automatic scoring. The notification only fires on a false-to-true
 * transition, so toggling it off (or re-saving the same note) never
 * re-sends the "you've been flagged" email.
 */
class FlagCohortReferralEligibility
{
    public function handle(CohortEnrollment $enrollment, bool $eligible, ?string $note, User $admin): CohortEnrollment
    {
        $wasEligible = $enrollment->referral_eligible;

        $enrollment->update([
            'referral_eligible' => $eligible,
            'referral_note' => $note,
            'flagged_by' => $admin->id,
            'flagged_at' => now(),
        ]);

        if ($eligible && ! $wasEligible) {
            CohortReferralFlagged::dispatch($enrollment->fresh());
        }

        return $enrollment;
    }
}
