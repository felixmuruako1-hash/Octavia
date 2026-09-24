<?php

namespace App\Domain\Courses\Policies;

use App\Domain\Courses\Models\Course;
use App\Models\User;
use App\Support\Enums\PublishStatus;

class CoursePolicy
{
    public function view(?User $user, Course $course): bool
    {
        if ($course->status === PublishStatus::Published) {
            return true;
        }

        return $user && ($user->id === $course->created_by || $user->can('manage-courses'));
    }

    public function create(User $user): bool
    {
        return $user->can('manage-courses');
    }

    public function update(User $user, Course $course): bool
    {
        return $user->can('manage-courses') || $user->id === $course->created_by;
    }

    public function delete(User $user, Course $course): bool
    {
        return $user->can('manage-courses');
    }

    /**
     * Direct (unpaid) enrollment — free courses, or a paid course covered
     * by an active subscription. A paid course outside the subscription
     * (or with no subscription active) must go through CoursePurchaseController
     * instead; this previously didn't check price at all, which would have
     * let anyone free-enroll into a paid course via a direct POST.
     */
    public function enroll(User $user, Course $course): bool
    {
        if ($course->is_cohort_exclusive) {
            return false;
        }

        if ($course->status !== PublishStatus::Published || $course->isEnrolledBy($user)) {
            return false;
        }

        return $course->is_free
            || (! $course->excluded_from_subscription && $user->hasActiveSubscription());
    }
}
