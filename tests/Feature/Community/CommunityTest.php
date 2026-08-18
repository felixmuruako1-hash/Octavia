<?php

use App\Domain\Community\Actions\CreateComment;
use App\Domain\Community\Actions\CreatePost;
use App\Domain\Community\Actions\ToggleBookmark;
use App\Domain\Community\Actions\ToggleReaction;
use App\Domain\Community\Models\CommunityPost;
use App\Models\User;

test('creating a post also creates and attaches tags', function () {
    $user = User::factory()->learner()->create();

    $post = app(CreatePost::class)->handle($user, 'How do I center a div', 'Please help', null, ['CSS', 'Frontend']);

    expect($post->tags()->count())->toBe(2);
});

test('commenting increments the denormalized comments_count', function () {
    $author = User::factory()->learner()->create();
    $commenter = User::factory()->learner()->create();
    $post = CommunityPost::factory()->create(['user_id' => $author->id]);

    app(CreateComment::class)->handle($commenter, $post, 'Great question!');

    expect($post->fresh()->comments_count)->toBe(1);
});

test('commenting on a locked post is blocked', function () {
    $post = CommunityPost::factory()->create(['locked' => true]);
    $user = User::factory()->learner()->create();

    app(CreateComment::class)->handle($user, $post, 'Too late?');
})->throws(RuntimeException::class);

test('toggling a reaction adds then removes it and updates the count', function () {
    $post = CommunityPost::factory()->create();
    $user = User::factory()->learner()->create();
    $action = app(ToggleReaction::class);

    $added = $action->handle($user, $post);
    expect($added)->toBeTrue()->and($post->fresh()->reactions_count)->toBe(1);

    $removed = $action->handle($user, $post);
    expect($removed)->toBeFalse()->and($post->fresh()->reactions_count)->toBe(0);
});

test('toggling a bookmark adds then removes it', function () {
    $post = CommunityPost::factory()->create();
    $user = User::factory()->learner()->create();
    $action = app(ToggleBookmark::class);

    expect($action->handle($user, $post))->toBeTrue();
    expect($action->handle($user, $post))->toBeFalse();
});

test('viewing a post increments its view count', function () {
    $post = CommunityPost::factory()->create();
    $user = User::factory()->learner()->create();

    $this->actingAs($user)->get(route('community.show', $post))->assertOk();

    expect($post->fresh()->views_count)->toBe(1);
});

test('only the author or a moderator can update a post', function () {
    $author = User::factory()->learner()->create();
    $stranger = User::factory()->learner()->create();
    $moderator = User::factory()->create();
    $moderator->assignRole('moderator');
    $post = CommunityPost::factory()->create(['user_id' => $author->id]);

    expect($author->can('update', $post))->toBeTrue()
        ->and($moderator->can('update', $post))->toBeTrue()
        ->and($stranger->can('update', $post))->toBeFalse();
});
