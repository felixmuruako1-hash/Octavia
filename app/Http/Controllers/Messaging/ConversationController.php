<?php

namespace App\Http\Controllers\Messaging;

use App\Domain\Messaging\Actions\StartConversation;
use App\Domain\Messaging\Services\UnreadMessageCounter;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ConversationController extends Controller
{
    public function index(Request $request, UnreadMessageCounter $unreadMessageCounter): View
    {
        $conversations = $request->user()->conversations()
            ->with([
                'participants' => fn ($q) => $q->where('users.id', '!=', $request->user()->id),
                'messages' => fn ($q) => $q->latest('id')->limit(1),
            ])
            ->orderByDesc('last_message_at')
            ->get()
            ->map(fn ($conversation) => [
                'conversation' => $conversation,
                'unread' => $unreadMessageCounter->forConversation($request->user(), $conversation),
            ]);

        return view('messages.index', ['conversations' => $conversations]);
    }

    public function start(Request $request, User $user, StartConversation $startConversation): RedirectResponse
    {
        $conversation = $startConversation->direct($request->user(), $user);

        return redirect()->route('messages.show', $conversation);
    }
}
