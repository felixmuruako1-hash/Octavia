<?php

use App\Models\User;
use App\Support\Enums\UserRole;

test('a visitor can register and is assigned the learner role', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Grace Hopper',
        'email' => 'grace@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $user = User::where('email', 'grace@example.com')->firstOrFail();

    $this->assertAuthenticatedAs($user);
    $response->assertRedirect(route('dashboard', absolute: false));
    expect($user->hasRole(UserRole::Learner->value))->toBeTrue();
});

test('registration is throttled', function () {
    for ($i = 0; $i < 5; $i++) {
        $this->post(route('register.store'), [
            'name' => 'Flooder',
            'email' => "flood{$i}@example.com",
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
    }

    $response = $this->post(route('register.store'), [
        'name' => 'One More',
        'email' => 'onemore@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertStatus(429);
});

test('registration requires matching password confirmation', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Grace Hopper',
        'email' => 'grace@example.com',
        'password' => 'password123',
        'password_confirmation' => 'not-matching',
    ]);

    $response->assertSessionHasErrors('password');
    $this->assertGuest();
});
