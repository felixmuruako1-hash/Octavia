<?php

namespace App\Domain\Messaging\Actions;

use App\Domain\Messaging\Events\MessageSent;
use App\Domain\Messaging\Models\Conversation;
use App\Domain\Messaging\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SendMessage
{
    public function handle(User $sender, Conversation $conversation, string $body, string $type = 'text'): Message
    {
        $message = DB::transaction(function () use ($sender, $conversation, $body, $type) {
            $message = Message::create([
                'conversation_id' => $conversation->id,
                'sender_id' => $sender->id,
                'type' => $type,
                'body' => $body,
            ]);

            $conversation->update(['last_message_at' => $message->created_at]);

            // Sending counts as having read up to your own message —
            // avoids the sender seeing their own message as "unread".
            $conversation->participants()->updateExistingPivot($sender->id, [
                'last_read_message_id' => $message->id,
                'last_read_at' => now(),
            ]);

            return $message;
        });

        // Broadcast only after the transaction commits — realtime is
        // never the source of truth (prompt.md §15).
        MessageSent::dispatch($message->fresh(['sender', 'conversation']));

        return $message;
    }
}
