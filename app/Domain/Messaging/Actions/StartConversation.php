<?php

namespace App\Domain\Messaging\Actions;

use App\Domain\Messaging\Models\Conversation;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class StartConversation
{
    /**
     * Reuses an existing direct conversation between exactly these two
     * users rather than creating a duplicate thread every time someone
     * clicks "Message" on a profile.
     */
    public function direct(User $initiator, User $recipient): Conversation
    {
        if ($initiator->is($recipient)) {
            throw new \InvalidArgumentException('Cannot start a conversation with yourself.');
        }

        // A direct conversation between exactly these two: every
        // participant row for the conversation must have a user_id in
        // {initiator, recipient}, and there must be exactly 2 such rows.
        $conversationId = DB::table('conversation_participants')
            ->select('conversation_id')
            ->groupBy('conversation_id')
            ->havingRaw('COUNT(*) = 2')
            ->havingRaw('SUM(CASE WHEN user_id IN (?, ?) THEN 1 ELSE 0 END) = 2', [$initiator->id, $recipient->id])
            ->value('conversation_id');

        $existing = $conversationId ? Conversation::where('type', 'direct')->find($conversationId) : null;

        if ($existing) {
            return $existing;
        }

        return DB::transaction(function () use ($initiator, $recipient) {
            $conversation = Conversation::create([
                'type' => 'direct',
                'created_by' => $initiator->id,
            ]);

            $conversation->participants()->attach([
                $initiator->id => ['joined_at' => now()],
                $recipient->id => ['joined_at' => now()],
            ]);

            return $conversation;
        });
    }
}
