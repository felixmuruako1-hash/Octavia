<?php

namespace App\Domain\Mentorship\Actions;

use App\Domain\Mentorship\Events\MentorAssigned;
use App\Domain\Mentorship\Models\MentorAssignment;
use App\Models\User;
use RuntimeException;

class AssignMentorToLearner
{
    public function handle(User $mentor, User $learner): MentorAssignment
    {
        if (! $mentor->hasRole('mentor')) {
            throw new RuntimeException('The target user is not a mentor.');
        }

        $existing = MentorAssignment::where(['mentor_id' => $mentor->id, 'learner_id' => $learner->id, 'status' => 'active'])->first();

        if ($existing) {
            return $existing;
        }

        $assignment = MentorAssignment::create([
            'mentor_id' => $mentor->id,
            'learner_id' => $learner->id,
            'status' => 'active',
            'assigned_at' => now(),
        ]);

        MentorAssigned::dispatch($assignment);

        return $assignment;
    }
}
