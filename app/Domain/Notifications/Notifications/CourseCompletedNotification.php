<?php

namespace App\Domain\Notifications\Notifications;

use App\Domain\Learning\Models\CourseProgress;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CourseCompletedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public CourseProgress $progress)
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
            ->subject('Course complete! 🎉')
            ->line("You've completed \"{$this->progress->course->title}\". Your certificate is on its way.")
            ->action('View course', route('courses.show', $this->progress->course->slug));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'course_completed',
            'course_title' => $this->progress->course->title,
            'course_slug' => $this->progress->course->slug,
        ];
    }
}
