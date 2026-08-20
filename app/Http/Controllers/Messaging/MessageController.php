<?php

namespace App\Http\Controllers\Messaging;

use App\Domain\Messaging\Actions\MarkConversationRead;
use App\Domain\Messaging\Actions\SendMessage;
use App\Domain\Messaging\Models\Conversation;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function show(Request $request, Conversation $conversation, MarkConversationRead $markConversationRead): View
    {
        $this->authorize('view', $conversation);

        $messages = $conversation->messages()
            ->with(['sender', 'attachments.media'])
            ->latest('id')
            ->cursorPaginate(30, ['*'], 'before');

        $markConversationRead->handle($request->user(), $conversation);

        return view('messages.show', [
            'conversation' => $conversation->load('participants.mentorProfile'),
            'messages' => $messages,
        ]);
    }

    public function store(Request $request, Conversation $conversation, SendMessage $sendMessage): JsonResponse
    {
        $this->authorize('view', $conversation);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
            'type' => ['nullable', 'in:text,code,link'],
        ]);

        $message = $sendMessage->handle($request->user(), $conversation, $validated['body'], $validated['type'] ?? 'text');

        return response()->json([
            'id' => $message->ulid,
            'body' => $message->body,
            'created_at' => $message->created_at->toIso8601String(),
        ], 201);
    }
}
