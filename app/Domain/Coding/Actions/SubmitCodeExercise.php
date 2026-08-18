<?php

namespace App\Domain\Coding\Actions;

use App\Domain\Coding\Jobs\ExecuteCodeSubmission;
use App\Domain\Coding\Models\CodeExercise;
use App\Domain\Coding\Models\CodeSubmission;
use App\Models\User;

class SubmitCodeExercise
{
    public function handle(User $user, CodeExercise $exercise, string $code): CodeSubmission
    {
        $submission = CodeSubmission::create([
            'code_exercise_id' => $exercise->id,
            'user_id' => $user->id,
            'code' => $code,
            'status' => 'queued',
            'queued_at' => now(),
        ]);

        ExecuteCodeSubmission::dispatch($submission)->onQueue('coding');

        return $submission;
    }
}
