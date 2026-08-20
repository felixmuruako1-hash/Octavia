<?php

use App\Domain\Courses\Models\Course;
use App\Domain\Courses\Models\Track;
use App\Domain\Learning\Actions\EnrollUserInCourse;
use App\Domain\Payments\Models\Subscription;
use App\Models\User;
use App\Support\Enums\PublishStatus;

test('a learner can search tracks by title', function () {
    $user = User::factory()->learner()->create();
    Track::factory()->create(['title' => 'Backend Engineering']);
    Track::factory()->create(['title' => 'Cloud & DevOps']);

    $this->actingAs($user)
        ->get(route('tracks.index', ['search' => 'Backend']))
        ->assertOk()
        ->assertSee('Backend Engineering')
        ->assertDontSee('Cloud & DevOps');
});

test('the tracks index only shows published tracks', function () {
    $user = User::factory()->learner()->create();
    Track::factory()->create(['title' => 'Published Track']);
    Track::factory()->create(['title' => 'Draft Track', 'status' => PublishStatus::Draft, 'published_at' => null]);

    $this->actingAs($user)
        ->get(route('tracks.index'))
        ->assertOk()
        ->assertSee('Published Track')
        ->assertDontSee('Draft Track');
});

test('a learner can view a track detail page with its courses', function () {
    $user = User::factory()->learner()->create();
    $track = Track::factory()->create(['title' => 'Backend Engineering']);
    $course = Course::factory()->create(['status' => PublishStatus::Published, 'published_at' => now(), 'track_id' => $track->id]);

    $this->actingAs($user)
        ->get(route('tracks.show', $track->slug))
        ->assertOk()
        ->assertSee('Backend Engineering')
        ->assertSee($course->title);
});

test('a track detail page shows subscribe when the learner has no active subscription', function () {
    $user = User::factory()->learner()->create();
    $track = Track::factory()->create();

    $this->actingAs($user)
        ->get(route('tracks.show', $track->slug))
        ->assertOk()
        ->assertSee('Subscribe')
        ->assertDontSee('Included in your membership');
});

test('a track detail page shows membership coverage when the learner is subscribed', function () {
    $user = User::factory()->learner()->create();
    Subscription::factory()->create(['user_id' => $user->id]);
    $track = Track::factory()->create();

    $this->actingAs($user)
        ->get(route('tracks.show', $track->slug))
        ->assertOk()
        ->assertSee('Included in your membership');
});

test('an enrolled course in a track shows as enrolled rather than its price', function () {
    $user = User::factory()->learner()->create();
    $track = Track::factory()->create();
    $course = Course::factory()->create(['status' => PublishStatus::Published, 'published_at' => now(), 'track_id' => $track->id, 'is_free' => false, 'price_cents' => 1500000]);
    app(EnrollUserInCourse::class)->handle($user, $course);

    $this->actingAs($user)
        ->get(route('tracks.show', $track->slug))
        ->assertOk()
        ->assertSee('Enrolled');
});

test('a draft track is not visible to a stranger but its category manager can preview it', function () {
    $admin = User::factory()->administrator()->create();
    $stranger = User::factory()->learner()->create();
    $track = Track::factory()->create(['status' => PublishStatus::Draft, 'published_at' => null]);

    $this->actingAs($stranger)->get(route('tracks.show', $track->slug))->assertNotFound();
    $this->actingAs($admin)->get(route('tracks.show', $track->slug))->assertOk();
});
