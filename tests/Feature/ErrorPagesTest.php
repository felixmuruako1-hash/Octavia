<?php

use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Session\TokenMismatchException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\ServiceUnavailableHttpException;

test('a missing course renders the custom 404 page', function () {
    $user = User::factory()->learner()->create();

    $this->actingAs($user)
        ->get('/courses/this-course-does-not-exist')
        ->assertNotFound()
        ->assertSee('Page not found')
        ->assertSee('OCTAVIA');
});

test('a policy-denied action renders the custom 403 page with a generic message', function () {
    $learner = User::factory()->learner()->create();

    $this->actingAs($learner)
        ->get(route('admin.users.create'))
        ->assertForbidden()
        ->assertSee('Access denied')
        ->assertSee('OCTAVIA');
});

test('an abort with a specific message shows that exact message on the 403 page', function () {
    $admin = User::factory()->administrator()->create();

    // AdminUserController::updateStatus aborts with a specific message
    // when an admin tries to change their own status — the Gate::before
    // bypass would otherwise allow it (see SECURITY.md).
    $this->actingAs($admin)
        ->put(route('admin.users.status', $admin), ['status' => 'suspended'])
        ->assertForbidden()
        ->assertSee('You cannot change your own account status.');
});

test('the 401 view renders with a sign-in action', function () {
    $html = view('errors.401', ['exception' => new AuthorizationException])->render();

    expect($html)->toContain('Sign in required')
        ->and($html)->toContain('Sign in')
        ->and($html)->toContain('OCTAVIA');
});

test('the 419 view renders with a refresh action', function () {
    $html = view('errors.419', ['exception' => new TokenMismatchException])->render();

    expect($html)->toContain('Session expired')
        ->and($html)->toContain('Refresh page');
});

test('the 429 view renders', function () {
    $html = view('errors.429', ['exception' => new ThrottleRequestsException])->render();

    expect($html)->toContain('Too many requests');
});

test('the 500 view never leaks the exception message', function () {
    $html = view('errors.500', ['exception' => new Exception('leaked db credentials or stack info')])->render();

    expect($html)->toContain('Something went wrong')
        ->and($html)->not->toContain('leaked db credentials or stack info');
});

test('the 503 view shows an admin-set maintenance message when present', function () {
    $html = view('errors.503', ['exception' => new ServiceUnavailableHttpException(null, 'Back at 3pm UTC.')])->render();

    expect($html)->toContain('Back at 3pm UTC.');
});

test('the 503 view falls back to a generic message with no custom message set', function () {
    $html = view('errors.503', ['exception' => new ServiceUnavailableHttpException])->render();

    expect($html)->toContain('scheduled maintenance');
});

test('the 4xx and 5xx family fallbacks render with the real status code', function () {
    $notFound = view('errors.4xx', ['exception' => new NotFoundHttpException('nope')])->render();
    expect($notFound)->toContain('Error 404');

    $unavailable = view('errors.5xx', ['exception' => new ServiceUnavailableHttpException])->render();
    expect($unavailable)->toContain('Error 503')
        ->and($unavailable)->not->toContain('leaked');
});
