<?php

namespace App\Domain\Messaging\Services;

use App\Domain\Messaging\Models\Conversation;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Every count here is a single indexed query against
 * (conversation_id, created_at) / the per-participant
 * last_read_message_id — never a full messages-table scan
 * (prompt.md §16/§45).
 */
class UnreadMessageCounter
{
    public function forConversation(User $user, Conversation $conversation): int
    {
        $lastRead = DB::table('conversation_participants')
            ->where(['conversation_id' => $conversation->id, 'user_id' => $user->id])
            ->value('last_read_message_id');

        return $conversation->messages()
            ->when($lastRead, fn ($query) => $query->where('id', '>', $lastRead))
            ->where('sender_id', '!=', $user->id)
            ->count();
    }

    public function total(User $user): int
    {
        return (int) DB::table('conversation_participants as cp')
            ->join('messages as m', function ($join) {
                $join->on('m.conversation_id', '=', 'cp.conversation_id')
                    ->whereColumn('m.sender_id', '!=', 'cp.user_id');
            })
            ->where('cp.user_id', $user->id)
            ->where(function ($query) {
                $query->whereNull('cp.last_read_message_id')
                    ->orWhereColumn('m.id', '>', 'cp.last_read_message_id');
            })
            ->count();
    }
}
