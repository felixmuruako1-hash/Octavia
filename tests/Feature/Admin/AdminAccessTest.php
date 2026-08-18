<?php

use App\Domain\Courses\Models\Course;
use App\Models\User;

test('a non-administrator cannot access any admin route', function () {
    $learner = User::factory()->learner()->create();

    foreach ([
        'admin.users.index',
        'admin.courses.index',
        'admin.mentorship.index',
        'admin.payments.index',
        'admin.analytics.index',
    ] as $route) {
        $this->actingAs($learner)->get(route($route))->assertForbidden();
    }
});

test('an administrator can access every admin route', function () {
    $admin = User::factory()->administrator()->create();

    foreach ([
        'admin.users.index',
        'admin.courses.index',
        'admin.mentorship.index',
        'admin.payments.index',
        'admin.analytics.index',
    ] as $route) {
        $this->actingAs($admin)->get(route($route))->assertOk();
    }
});

test('an administrator can publish a draft course', function () {
    $admin = User::factory()->administrator()->create();
    $course = Course::factory()->draft()->create();

    $this->actingAs($admin)
        ->put(route('admin.courses.status', $course->slug), ['status' => 'published'])
        ->assertRedirect();

    expect($course->fresh()->status->value)->toBe('published')
        ->and($course->fresh()->published_at)->not->toBeNull();
});

test('an administrator can suspend a user but not themselves', function () {
    $admin = User::factory()->administrator()->create();
    $learner = User::factory()->learner()->create();

    $this->actingAs($admin)
        ->put(route('admin.users.status', $learner), ['status' => 'suspended'])
        ->assertRedirect();

    expect($learner->fresh()->status->value)->toBe('suspended');

    $this->actingAs($admin)
        ->put(route('admin.users.status', $admin), ['status' => 'suspended'])
        ->assertForbidden();
});
