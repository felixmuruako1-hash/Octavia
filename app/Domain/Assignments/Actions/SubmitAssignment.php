<?php

namespace App\Domain\Assignments\Actions;

use App\Domain\Assignments\Events\AssignmentSubmitted;
use App\Domain\Assignments\Models\Assignment;
use App\Domain\Assignments\Models\AssignmentSubmission;
use App\Models\User;
use App\Support\Enums\SubmissionStatus;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SubmitAssignment
{
    /**
     * @param  array{content_text?: ?string, github_url?: ?string, live_url?: ?string}  $input
     */
    public function handle(User $user, Assignment $assignment, array $input): AssignmentSubmission
    {
        $latest = AssignmentSubmission::where(['assignment_id' => $assignment->id, 'user_id' => $user->id])
            ->orderByDesc('attempt_number')
            ->first();

        if ($latest && ! in_array($latest->status, [SubmissionStatus::ResubmissionRequired], true) && $latest->status !== SubmissionStatus::Draft) {
            throw new RuntimeException('This assignment has already been submitted and is awaiting review.');
        }

        $isDraftBeingFinalized = $latest?->status === SubmissionStatus::Draft;

        $attributes = [
            'status' => SubmissionStatus::Submitted,
            'content_text' => $input['content_text'] ?? null,
            'github_url' => $input['github_url'] ?? null,
            'live_url' => $input['live_url'] ?? null,
            'submitted_at' => now(),
        ];

        return DB::transaction(function () use ($user, $assignment, $attributes, $isDraftBeingFinalized, $latest) {
            if ($isDraftBeingFinalized) {
                $latest->update($attributes);
                $submission = $latest;
            } else {
                $submission = AssignmentSubmission::create([
                    ...$attributes,
                    'assignment_id' => $assignment->id,
                    'user_id' => $user->id,
                    'attempt_number' => ($latest?->attempt_number ?? 0) + 1,
                ]);
            }

            AssignmentSubmitted::dispatch($submission);

            return $submission;
        });
    }
}
