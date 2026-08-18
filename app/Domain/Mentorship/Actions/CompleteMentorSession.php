<?php

namespace App\Domain\Mentorship\Actions;

use App\Domain\Mentorship\Models\MentorSession;
use App\Support\Enums\MentorSessionStatus;

class CompleteMentorSession
{
    public function handle(MentorSession $session, MentorSessionStatus $status, ?string $notes = null): MentorSession
    {
        $session->update(['status' => $status, 'notes' => $notes ?? $session->notes]);

        return $session;
    }
}
