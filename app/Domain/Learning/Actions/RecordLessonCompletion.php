<?php

namespace App\Domain\Learning\Actions;

use App\Domain\Courses\Models\Lesson;
use App\Domain\Learning\Events\LessonCompleted;
use App\Domain\Learning\Models\LessonProgress;
use App\Models\User;
use App\Support\Enums\ProgressStatus;

/**
 * Deliberately cheap: one upsert, one event dispatch. The aggregate
 * course_progress row is updated by the queued UpdateCourseProgress
 * listener, not here — prompt.md §9/§50 rule out expensive synchronous
 * work on the request that just finished a lesson.
 */
class RecordLessonCompletion
{
    public function handle(User $user, Lesson $lesson): LessonProgress
    {
        $progress = LessonProgress::updateOrCreate(
            ['user_id' => $user->id, 'lesson_id' => $lesson->id],
            [
                'course_id' => $lesson->course_id,
                'status' => ProgressStatus::Completed,
                'completed_at' => now(),
                'last_accessed_at' => now(),
            ]
        );

        LessonCompleted::dispatch($progress);

        return $progress;
    }
}
