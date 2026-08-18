<?php

use App\Domain\Coding\Models\CodeSubmission;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('code-submissions.{ulid}', function ($user, $ulid) {
    return CodeSubmission::where('ulid', $ulid)->where('user_id', $user->id)->exists();
});
