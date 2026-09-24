<?php

namespace App\Providers;

use App\Domain\Assignments\Models\AssignmentSubmission;
use App\Domain\Assignments\Policies\AssignmentSubmissionPolicy;
use App\Domain\Cohorts\Models\Cohort;
use App\Domain\Cohorts\Models\CohortEnrollment;
use App\Domain\Cohorts\Models\CohortSession;
use App\Domain\Cohorts\Policies\CohortPolicy;
use App\Domain\Cohorts\Policies\CohortSessionPolicy;
use App\Domain\Community\Models\CommunityPost;
use App\Domain\Community\Policies\CommunityPostPolicy;
use App\Domain\Courses\Models\Course;
use App\Domain\Courses\Models\CourseCategory;
use App\Domain\Courses\Models\Track;
use App\Domain\Courses\Policies\CourseCategoryPolicy;
use App\Domain\Courses\Policies\CoursePolicy;
use App\Domain\Courses\Policies\TrackPolicy;
use App\Domain\Identity\Policies\UserPolicy;
use App\Domain\Media\Models\Media;
use App\Domain\Media\Policies\MediaPolicy;
use App\Domain\Messaging\Models\Conversation;
use App\Domain\Messaging\Policies\ConversationPolicy;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

/**
 * Central place to wire cross-domain bindings: event/listener maps, policy
 * registrations, and service-interface bindings (e.g. CodeExecutionService)
 * accumulate here as each app/Domain/* module is built, keeping individual
 * domains free of framework bootstrapping concerns.
 */
class DomainServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $policies = [
        User::class => UserPolicy::class,
        Course::class => CoursePolicy::class,
        Track::class => TrackPolicy::class,
        CourseCategory::class => CourseCategoryPolicy::class,
        AssignmentSubmission::class => AssignmentSubmissionPolicy::class,
        Media::class => MediaPolicy::class,
        Conversation::class => ConversationPolicy::class,
        CommunityPost::class => CommunityPostPolicy::class,
        Cohort::class => CohortPolicy::class,
        CohortSession::class => CohortSessionPolicy::class,
        CohortEnrollment::class => CohortPolicy::class,
    ];

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        foreach ($this->policies as $model => $policy) {
            Gate::policy($model, $policy);
        }

        // Administrators bypass every policy check. Individual policies stay
        // free of `if ($user->isAdministrator())` boilerplate; this is the
        // one place that rule lives.
        Gate::before(fn (User $user, string $ability) => $user->isAdministrator() ? true : null);
    }
}
