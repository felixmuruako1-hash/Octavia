<?php

namespace App\Domain\Cohorts\Policies;

use App\Domain\Cohorts\Models\Cohort;
use App\Models\User;

class CohortPolicy
{
    public function create(User $user): bool
    {
        return $user->can('manage-cohorts');
    }

    public function update(User $user, Cohort $cohort): bool
    {
        return $user->can('manage-cohorts');
    }

    public function delete(User $user, Cohort $cohort): bool
    {
        return $user->can('manage-cohorts');
    }

    /**
     * Governs the admin enrollment list/manual-payment-confirm/referral
     * screens — reused with this generic ability name rather than adding a
     * fourth near-empty policy class just for CohortEnrollment.
     */
    public function manageEnrollments(User $user): bool
    {
        return $user->can('manage-cohorts');
    }
}
