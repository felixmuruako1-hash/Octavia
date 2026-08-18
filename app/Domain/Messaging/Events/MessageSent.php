<?php

namespace App\Domain\Messaging\Events;

use App\Domain\Messaging\Models\Message;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Persist message first, then broadcast (prompt.md §15) — queued
 * (ShouldBroadcast, not ShouldBroadcastNow) specifically so that a
 * Reverb outage retries in the background instead of throwing back
 * through SendMessage and failing the HTTP request for a message that
 * is, in fact, already safely committed. "Realtime must never be the
 * source of truth" cuts both ways: it also must never be able to make
 * sending fail.
 */
class MessageSent implements ShouldBroadcast, ShouldQueue
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public string $queue = 'high';

    public function __construct(public Message $message) {}

    public function broadcastOn(): array
    {
        return [new PrivateChannel('conversations.'.$this->message->conversation->ulid)];
    }

    public function broadcastAs(): string
    {
        return 'message.sent';
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->message->ulid,
            'body' => $this->message->body,
            'type' => $this->message->type,
            'sender_id' => $this->message->sender->ulid,
            'sender_name' => $this->message->sender->name,
            'created_at' => $this->message->created_at->toIso8601String(),
        ];
    }
}
