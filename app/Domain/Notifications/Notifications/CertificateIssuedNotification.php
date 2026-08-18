<?php

namespace App\Domain\Notifications\Notifications;

use App\Domain\Certificates\Models\Certificate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CertificateIssuedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Certificate $certificate)
    {
        $this->queue = 'notifications';
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your certificate is ready 🎓')
            ->line("Your certificate for \"{$this->certificate->course->title}\" is ready to download.")
            ->action('Download certificate', route('certificates.download', $this->certificate));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'certificate_issued',
            'certificate_id' => $this->certificate->ulid,
            'course_title' => $this->certificate->course->title,
        ];
    }
}
