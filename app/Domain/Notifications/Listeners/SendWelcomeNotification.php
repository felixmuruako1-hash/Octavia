<?php

namespace App\Domain\Notifications\Listeners;

use App\Domain\Notifications\Notifications\WelcomeNotification;
use App\Support\Enums\UserRole;
use Illuminate\Auth\Events\Verified;
use Illuminate\Contracts\Queue\ShouldQueue;

/**
 * Fires once a learner finishes onboarding — self-registration always
 * yields a Learner role (CreateNewUser), and email verification is the
 * last step of that flow, so "onboarding complete" is exactly the
 * built-in Verified event. Scoped to Learner because staff accounts
 * (mentor/instructor/moderator/administrator) are provisioned by an
 * admin rather than self-registered, and a "welcome, you're a learner"
 * email would be wrong for them.
 */
class SendWelcomeNotification implements ShouldQueue
{
    public function handle(Verified $event): void
    {
        if ($event->user->hasRole(UserRole::Learner->value)) {
            $event->user->notify(new WelcomeNotification);
        }
    }
}
