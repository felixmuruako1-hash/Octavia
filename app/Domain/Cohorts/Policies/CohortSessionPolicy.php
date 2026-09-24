<?php

namespace App\Domain\Cohorts\Policies;

use App\Domain\Cohorts\Models\CohortSession;
use App\Models\User;

class CohortSessionPolicy
{
    public function create(User $user): bool
    {
        return $user->can('manage-cohorts');
    }

    public function update(User $user, CohortSession $session): bool
    {
        return $user->can('manage-cohorts');
    }

    public function delete(User $user, CohortSession $session): bool
    {
        return $user->can('manage-cohorts');
    }
}
