<?php

use App\Domain\Coding\Models\CodeSubmission;
use App\Domain\Messaging\Models\Conversation;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('code-submissions.{ulid}', function ($user, $ulid) {
    return CodeSubmission::where('ulid', $ulid)->where('user_id', $user->id)->exists();
});

Broadcast::channel('conversations.{ulid}', function ($user, $ulid) {
    $conversation = Conversation::where('ulid', $ulid)->first();

    return $conversation && $conversation->participants()->where('users.id', $user->id)->exists();
});
