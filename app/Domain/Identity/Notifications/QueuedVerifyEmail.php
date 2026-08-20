<?php

namespace App\Domain\Identity\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

/**
 * Same reasoning as QueuedResetPassword: Laravel's built-in VerifyEmail
 * notification sends synchronously by default, which means a slow or
 * unreachable mail transport hangs registration itself rather than just
 * delaying the email.
 */
class QueuedVerifyEmail extends VerifyEmail implements ShouldQueue
{
    use Queueable;

    public function __construct()
    {
        $this->queue = 'notifications';
    }
}
