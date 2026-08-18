<?php

namespace App\Domain\Notifications\Listeners;

use App\Domain\Messaging\Events\MessageSent;
use App\Domain\Notifications\Notifications\NewMessageNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;

class SendNewMessageNotification implements ShouldQueue
{
    public function handle(MessageSent $event): void
    {
        $recipients = $event->message->conversation->participants()
            ->where('users.id', '!=', $event->message->sender_id)
            ->get();

        Notification::send($recipients, new NewMessageNotification($event->message));
    }
}
