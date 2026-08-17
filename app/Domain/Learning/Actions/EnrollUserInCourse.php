<?php

namespace App\Domain\Learning\Actions;

use App\Domain\Courses\Models\Course;
use App\Domain\Learning\Events\CourseEnrolled;
use App\Domain\Learning\Models\CourseEnrollment;
use App\Domain\Learning\Models\CourseProgress;
use App\Models\User;
use App\Support\Enums\EnrollmentStatus;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class EnrollUserInCourse
{
    public function handle(User $user, Course $course): CourseEnrollment
    {
        if ($this->hasIncompletePrerequisite($user, $course)) {
            throw new RuntimeException('Complete the prerequisite course(s) first.');
        }

        $enrollment = DB::transaction(function () use ($user, $course) {
            $enrollment = CourseEnrollment::firstOrCreate(
                ['user_id' => $user->id, 'course_id' => $course->id],
                ['status' => EnrollmentStatus::Active, 'enrolled_at' => now()]
            );

            CourseProgress::firstOrCreate(
                ['user_id' => $user->id, 'course_id' => $course->id],
                [
                    'total_lessons' => $course->lessons()->count(),
                    'started_at' => now(),
                    'last_accessed_at' => now(),
                ]
            );

            return $enrollment;
        });

        if ($enrollment->wasRecentlyCreated) {
            CourseEnrolled::dispatch($enrollment);
        }

        return $enrollment;
    }

    private function hasIncompletePrerequisite(User $user, Course $course): bool
    {
        if (! $course->prerequisites()->exists()) {
            return false;
        }

        return $course->prerequisites()
            ->whereDoesntHave('progressRecords', fn ($query) => $query->where('user_id', $user->id)->whereNotNull('completed_at'))
            ->exists();
    }
}
