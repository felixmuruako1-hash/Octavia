<?php

namespace App\Domain\Identity\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

/**
 * Laravel's built-in ResetPassword notification sends synchronously —
 * fine for local/array mail, but a real SMTP transport that's slow or
 * unreachable then blocks the entire request behind it (this is exactly
 * what happened creating a user while Gmail SMTP was hanging: the
 * request ran until PHP's max_execution_time killed it with a fatal
 * error, well after the user row had already been committed). Every
 * other notification in this app is queued (see QUEUE_ARCHITECTURE.md);
 * this one now is too, so "email trouble" can never turn into "the
 * request itself failed."
 */
class QueuedResetPassword extends ResetPassword implements ShouldQueue
{
    use Queueable;

    public function __construct(#[\SensitiveParameter] string $token)
    {
        parent::__construct($token);

        $this->queue = 'notifications';
    }
}
