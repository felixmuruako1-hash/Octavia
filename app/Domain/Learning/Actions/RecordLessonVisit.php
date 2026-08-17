<?php

namespace App\Domain\Learning\Actions;

use App\Domain\Courses\Models\Lesson;
use App\Domain\Learning\Models\CourseProgress;
use App\Domain\Learning\Models\LessonProgress;
use App\Models\User;
use App\Support\Enums\ProgressStatus;

class RecordLessonVisit
{
    public function handle(User $user, Lesson $lesson): void
    {
        $progress = LessonProgress::firstOrNew(['user_id' => $user->id, 'lesson_id' => $lesson->id]);

        if (! $progress->exists) {
            $progress->course_id = $lesson->course_id;
            $progress->status = ProgressStatus::InProgress;
        }

        $progress->last_accessed_at = now();
        $progress->save();

        CourseProgress::where(['user_id' => $user->id, 'course_id' => $lesson->course_id])
            ->update(['last_lesson_id' => $lesson->id, 'last_accessed_at' => now()]);
    }
}
