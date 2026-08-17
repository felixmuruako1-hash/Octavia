<?php

use App\Models\User;

test('learners land on the student dashboard', function () {
    $user = User::factory()->learner()->create();

    $this->actingAs($user)->get(route('dashboard'))
        ->assertOk()
        ->assertViewIs('dashboard.student');
});

test('mentors land on the mentor dashboard', function () {
    $user = User::factory()->mentor()->create();

    $this->actingAs($user)->get(route('dashboard'))
        ->assertOk()
        ->assertViewIs('dashboard.mentor');
});

test('administrators land on the admin dashboard', function () {
    $user = User::factory()->administrator()->create();

    $this->actingAs($user)->get(route('dashboard'))
        ->assertOk()
        ->assertViewIs('dashboard.admin');
});

test('a user may hold more than one role simultaneously', function () {
    $user = User::factory()->learner()->create();
    $user->assignRole('mentor');

    expect($user->hasRole('learner'))->toBeTrue()
        ->and($user->hasRole('mentor'))->toBeTrue();
});

test('administrators bypass ordinary policy checks via Gate::before', function () {
    $admin = User::factory()->administrator()->create();
    $otherUser = User::factory()->learner()->create();

    expect($admin->can('update', $otherUser))->toBeTrue();
});

test('a learner cannot update another learner\'s profile', function () {
    $user = User::factory()->learner()->create();
    $otherUser = User::factory()->learner()->create();

    expect($user->can('update', $otherUser))->toBeFalse();
});
