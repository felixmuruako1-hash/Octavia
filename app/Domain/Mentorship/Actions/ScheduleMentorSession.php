<?php

namespace App\Domain\Mentorship\Actions;

use App\Domain\Mentorship\Models\MentorSession;
use App\Models\User;
use Carbon\Carbon;

class ScheduleMentorSession
{
    public function handle(User $mentor, User $learner, Carbon $scheduledAt, int $durationMinutes, ?string $title = null, ?string $meetingUrl = null): MentorSession
    {
        return MentorSession::create([
            'mentor_id' => $mentor->id,
            'learner_id' => $learner->id,
            'title' => $title,
            'scheduled_at' => $scheduledAt,
            'duration_minutes' => $durationMinutes,
            'meeting_url' => $meetingUrl,
            'status' => 'scheduled',
        ]);
    }
}
