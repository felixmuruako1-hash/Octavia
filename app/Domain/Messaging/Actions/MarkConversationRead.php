<?php

namespace App\Domain\Messaging\Actions;

use App\Domain\Messaging\Models\Conversation;
use App\Models\User;

class MarkConversationRead
{
    public function handle(User $user, Conversation $conversation): void
    {
        $lastMessageId = $conversation->messages()->latest('id')->value('id');

        if ($lastMessageId === null) {
            return;
        }

        $conversation->participants()->updateExistingPivot($user->id, [
            'last_read_message_id' => $lastMessageId,
            'last_read_at' => now(),
        ]);
    }
}
