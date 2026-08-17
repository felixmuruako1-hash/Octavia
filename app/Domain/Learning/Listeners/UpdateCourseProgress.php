<?php

namespace App\Domain\Learning\Listeners;

use App\Domain\Learning\Events\CourseCompleted;
use App\Domain\Learning\Events\LessonCompleted;
use App\Domain\Learning\Models\CourseProgress;
use App\Support\Enums\EnrollmentStatus;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\DB;

/**
 * Owns the only write path to course_progress's counters. Runs on the
 * `default` queue (cheap, idempotent — re-running it for the same lesson
 * just recomputes the same numbers) so a lesson-completion request never
 * pays for this itself.
 */
class UpdateCourseProgress implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(LessonCompleted $event): void
    {
        $progress = $event->progress;

        DB::transaction(function () use ($progress) {
            $courseProgress = CourseProgress::where([
                'user_id' => $progress->user_id,
                'course_id' => $progress->course_id,
            ])->lockForUpdate()->first();

            if (! $courseProgress) {
                return;
            }

            $completedLessons = DB::table('lesson_progress')
                ->where('user_id', $progress->user_id)
                ->where('course_id', $progress->course_id)
                ->where('status', 'completed')
                ->count();

            $percentage = $courseProgress->total_lessons > 0
                ? (int) round(($completedLessons / $courseProgress->total_lessons) * 100)
                : 0;

            $justCompleted = $percentage >= 100 && $courseProgress->completed_at === null;

            $courseProgress->update([
                'completed_lessons' => $completedLessons,
                'progress_percentage' => min($percentage, 100),
                'last_lesson_id' => $progress->lesson_id,
                'last_accessed_at' => now(),
                'completed_at' => $justCompleted ? now() : $courseProgress->completed_at,
            ]);

            if ($justCompleted) {
                DB::table('course_enrollments')
                    ->where(['user_id' => $progress->user_id, 'course_id' => $progress->course_id])
                    ->update(['status' => EnrollmentStatus::Completed->value, 'completed_at' => now()]);

                CourseCompleted::dispatch($courseProgress->fresh());
            }
        });
    }
}
