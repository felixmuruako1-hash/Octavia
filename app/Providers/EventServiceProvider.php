<?php

namespace App\Providers;

use App\Domain\Assessments\Events\QuizCompleted;
use App\Domain\Assignments\Events\AssignmentReviewed;
use App\Domain\Assignments\Events\AssignmentSubmitted;
use App\Domain\Certificates\Events\CertificateIssued;
use App\Domain\Certificates\Listeners\QueueCertificateGeneration;
use App\Domain\Cohorts\Events\CohortEnrollmentCreated;
use App\Domain\Cohorts\Events\CohortPaidTierUnlocked;
use App\Domain\Cohorts\Events\CohortRecordingAvailable;
use App\Domain\Cohorts\Events\CohortReferralFlagged;
use App\Domain\Learning\Events\CourseCompleted;
use App\Domain\Learning\Events\LessonCompleted;
use App\Domain\Learning\Listeners\UpdateCourseProgress;
use App\Domain\Mentorship\Events\MentorAssigned;
use App\Domain\Messaging\Events\MessageSent;
use App\Domain\Notifications\Listeners\SendAssignmentReviewedNotification;
use App\Domain\Notifications\Listeners\SendAssignmentSubmittedNotification;
use App\Domain\Notifications\Listeners\SendCertificateIssuedNotification;
use App\Domain\Notifications\Listeners\SendCohortPaidTierUnlockedNotification;
use App\Domain\Notifications\Listeners\SendCohortRecordingAvailableNotification;
use App\Domain\Notifications\Listeners\SendCohortReferralNotification;
use App\Domain\Notifications\Listeners\SendCohortSignupConfirmation;
use App\Domain\Notifications\Listeners\SendCourseCompletedNotification;
use App\Domain\Notifications\Listeners\SendMentorAssignedNotification;
use App\Domain\Notifications\Listeners\SendNewMessageNotification;
use App\Domain\Notifications\Listeners\SendQuizGradedNotification;
use App\Domain\Notifications\Listeners\SendSubscriptionActivatedNotification;
use App\Domain\Notifications\Listeners\SendSubscriptionCancelledNotification;
use App\Domain\Notifications\Listeners\SendSubscriptionPaymentFailedNotification;
use App\Domain\Notifications\Listeners\SendWelcomeNotification;
use App\Domain\Payments\Events\SubscriptionActivated;
use App\Domain\Payments\Events\SubscriptionCancelled;
use App\Domain\Payments\Events\SubscriptionPaymentFailed;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

/**
 * Domain models live outside app/Listeners (Laravel's auto-discovery
 * default), so every domain's event -> listener wiring is registered
 * here explicitly rather than relying on convention-based discovery.
 */
class EventServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        LessonCompleted::class => [
            UpdateCourseProgress::class,
        ],
        CourseCompleted::class => [
            SendCourseCompletedNotification::class,
            QueueCertificateGeneration::class,
        ],
        CertificateIssued::class => [
            SendCertificateIssuedNotification::class,
        ],
        AssignmentSubmitted::class => [
            SendAssignmentSubmittedNotification::class,
        ],
        AssignmentReviewed::class => [
            SendAssignmentReviewedNotification::class,
        ],
        MentorAssigned::class => [
            SendMentorAssignedNotification::class,
        ],
        MessageSent::class => [
            SendNewMessageNotification::class,
        ],
        QuizCompleted::class => [
            SendQuizGradedNotification::class,
        ],
        Verified::class => [
            SendWelcomeNotification::class,
        ],
        SubscriptionActivated::class => [
            SendSubscriptionActivatedNotification::class,
        ],
        SubscriptionPaymentFailed::class => [
            SendSubscriptionPaymentFailedNotification::class,
        ],
        SubscriptionCancelled::class => [
            SendSubscriptionCancelledNotification::class,
        ],
        CohortEnrollmentCreated::class => [
            SendCohortSignupConfirmation::class,
        ],
        CohortPaidTierUnlocked::class => [
            SendCohortPaidTierUnlockedNotification::class,
        ],
        CohortRecordingAvailable::class => [
            SendCohortRecordingAvailableNotification::class,
        ],
        CohortReferralFlagged::class => [
            SendCohortReferralNotification::class,
        ],
    ];
}
