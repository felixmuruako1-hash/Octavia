<?php

namespace App\Domain\Notifications\Notifications;

use App\Domain\Messaging\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewMessageNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Message $message)
    {
        $this->queue = 'notifications';
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("New message from {$this->message->sender->name}")
            ->line($this->message->body)
            ->action('Reply', route('messages.show', $this->message->conversation));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'new_message',
            'conversation_id' => $this->message->conversation->ulid,
            'sender_name' => $this->message->sender->name,
            'preview' => str($this->message->body)->limit(80)->toString(),
        ];
    }
}
