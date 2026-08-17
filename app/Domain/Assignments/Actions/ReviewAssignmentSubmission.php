<?php

namespace App\Domain\Assignments\Actions;

use App\Domain\Assignments\Events\AssignmentReviewed;
use App\Domain\Assignments\Models\AssignmentSubmission;
use App\Models\User;
use App\Support\Enums\SubmissionStatus;

class ReviewAssignmentSubmission
{
    public function handle(User $reviewer, AssignmentSubmission $submission, SubmissionStatus $status, ?int $score, ?string $feedback): AssignmentSubmission
    {
        $submission->update([
            'status' => $status,
            'score' => $score,
            'feedback' => $feedback,
            'reviewed_by' => $reviewer->id,
            'reviewed_at' => now(),
        ]);

        AssignmentReviewed::dispatch($submission->fresh());

        return $submission;
    }
}
