<?php

namespace App\Domain\Cohorts\Actions;

use App\Domain\Cohorts\Events\CohortEnrollmentCreated;
use App\Domain\Cohorts\Models\Cohort;
use App\Domain\Cohorts\Models\CohortEnrollment;
use App\Domain\Courses\Models\Course;
use App\Domain\Learning\Actions\EnrollUserInCourse;
use App\Models\User;
use App\Support\Enums\CohortEnrollmentStatus;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * The write behind the public cohort signup form. The picked course also
 * goes through the normal EnrollUserInCourse action, so cohort students get
 * completely ordinary CourseEnrollment/CourseProgress rows and the rest of
 * the Learning domain (progress tracking, "continue learning", certificates)
 * needs no cohort-specific branching — only Lesson-level access checks do.
 */
class SubmitCohortSignup
{
    public const CAREER_TOOLKIT_SLUG = 'cohort-career-toolkit';

    public function __construct(private readonly EnrollUserInCourse $enrollUserInCourse) {}

    public function handle(Cohort $cohort, User $user, Course $course): CohortEnrollment
    {
        $pivot = $cohort->courses()->where('course_id', $course->id)->first()?->pivot;

        if (! $pivot) {
            throw new RuntimeException('That track is not part of this cohort.');
        }

        $enrollment = DB::transaction(function () use ($cohort, $user, $course, $pivot) {
            $enrollment = CohortEnrollment::firstOrCreate(
                ['cohort_id' => $cohort->id, 'user_id' => $user->id],
                [
                    'course_id' => $course->id,
                    'status' => CohortEnrollmentStatus::Trial,
                    'price_cents' => $pivot->price_cents,
                    'currency' => $pivot->currency,
                ]
            );

            $this->enrollUserInCourse->handle($user, $course);

            $toolkit = Course::where('slug', self::CAREER_TOOLKIT_SLUG)->first();
            if ($toolkit) {
                $this->enrollUserInCourse->handle($user, $toolkit);
            }

            return $enrollment;
        });

        if ($enrollment->wasRecentlyCreated) {
            CohortEnrollmentCreated::dispatch($enrollment);
        }

        return $enrollment;
    }
}
