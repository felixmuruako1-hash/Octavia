<?php

use App\Models\User;

test('a user can sign in with correct credentials', function () {
    $user = User::factory()->learner()->create(['password' => bcrypt('correct-password')]);

    $response = $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'correct-password',
    ]);

    $this->assertAuthenticatedAs($user);
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('a user cannot sign in with an incorrect password', function () {
    $user = User::factory()->learner()->create(['password' => bcrypt('correct-password')]);

    $response = $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
    $response->assertSessionHasErrors('email');
});

test('login is throttled per email+ip after 5 attempts', function () {
    $user = User::factory()->learner()->create(['password' => bcrypt('correct-password')]);

    for ($i = 0; $i < 5; $i++) {
        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'wrong-password']);
    }

    $response = $this->post(route('login.store'), ['email' => $user->email, 'password' => 'correct-password']);

    $response->assertStatus(429);
    $this->assertGuest();
});

test('guests are redirected away from the dashboard', function () {
    $this->get(route('dashboard'))->assertRedirect(route('login'));
});

test('unverified users cannot access the dashboard', function () {
    $user = User::factory()->learner()->unverified()->create();

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertRedirect(route('verification.notice'));
});
