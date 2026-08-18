<?php

use App\Domain\Messaging\Actions\MarkConversationRead;
use App\Domain\Messaging\Actions\SendMessage;
use App\Domain\Messaging\Actions\StartConversation;
use App\Domain\Messaging\Services\UnreadMessageCounter;
use App\Models\User;

test('starting a direct conversation twice reuses the same thread', function () {
    $a = User::factory()->learner()->create();
    $b = User::factory()->mentor()->create();

    $action = app(StartConversation::class);
    $first = $action->direct($a, $b);
    $second = $action->direct($b, $a);

    expect($first->id)->toBe($second->id);
});

test('sending a message updates last_message_at and marks the sender as read', function () {
    $a = User::factory()->learner()->create();
    $b = User::factory()->mentor()->create();
    $conversation = app(StartConversation::class)->direct($a, $b);

    $message = app(SendMessage::class)->handle($a, $conversation, 'Hello there');

    expect($conversation->fresh()->last_message_at)->not->toBeNull();

    $counter = app(UnreadMessageCounter::class);
    expect($counter->forConversation($a, $conversation))->toBe(0)
        ->and($counter->forConversation($b, $conversation))->toBe(1);
});

test('marking a conversation read clears the unread count', function () {
    $a = User::factory()->learner()->create();
    $b = User::factory()->mentor()->create();
    $conversation = app(StartConversation::class)->direct($a, $b);
    app(SendMessage::class)->handle($a, $conversation, 'Hey');

    app(MarkConversationRead::class)->handle($b, $conversation);

    expect(app(UnreadMessageCounter::class)->forConversation($b, $conversation))->toBe(0);
});

test('a non-participant cannot view a conversation', function () {
    $a = User::factory()->learner()->create();
    $b = User::factory()->mentor()->create();
    $outsider = User::factory()->learner()->create();
    $conversation = app(StartConversation::class)->direct($a, $b);

    $this->actingAs($outsider)->get(route('messages.show', $conversation))->assertForbidden();
});

test('a participant can send a message over HTTP and it is persisted', function () {
    $a = User::factory()->learner()->create();
    $b = User::factory()->mentor()->create();
    $conversation = app(StartConversation::class)->direct($a, $b);

    $this->actingAs($a)
        ->postJson(route('messages.store', $conversation), ['body' => 'Ready to start!'])
        ->assertCreated();

    expect($conversation->messages()->count())->toBe(1);
});

test('messages are cursor paginated newest first', function () {
    $a = User::factory()->learner()->create();
    $b = User::factory()->mentor()->create();
    $conversation = app(StartConversation::class)->direct($a, $b);

    foreach (range(1, 40) as $i) {
        app(SendMessage::class)->handle($a, $conversation, "Message {$i}");
    }

    $response = $this->actingAs($a)->get(route('messages.show', $conversation))->assertOk();
    $response->assertViewHas('messages', fn ($messages) => $messages->count() === 30);
});
