<?php

namespace App\Domain\Messaging\Policies;

use App\Domain\Messaging\Models\Conversation;
use App\Models\User;

class ConversationPolicy
{
    public function view(User $user, Conversation $conversation): bool
    {
        return $conversation->participants()->where('users.id', $user->id)->exists();
    }
}
