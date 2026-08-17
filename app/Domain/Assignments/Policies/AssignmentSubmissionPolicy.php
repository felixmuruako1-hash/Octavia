<?php

namespace App\Domain\Assignments\Policies;

use App\Domain\Assignments\Models\AssignmentSubmission;
use App\Models\User;

class AssignmentSubmissionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('review-assignments');
    }

    public function view(User $user, AssignmentSubmission $submission): bool
    {
        return $user->id === $submission->user_id || $user->can('review-assignments');
    }

    public function review(User $user, AssignmentSubmission $submission): bool
    {
        return $user->can('review-assignments') && $user->id !== $submission->user_id;
    }
}
