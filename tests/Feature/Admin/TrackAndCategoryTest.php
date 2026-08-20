<?php

use App\Domain\Courses\Models\Course;
use App\Domain\Courses\Models\CourseCategory;
use App\Domain\Courses\Models\Track;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('a learner cannot access track or category admin routes', function () {
    $learner = User::factory()->learner()->create();

    $this->actingAs($learner)->get(route('admin.tracks.index'))->assertForbidden();
    $this->actingAs($learner)->get(route('admin.categories.index'))->assertForbidden();
    $this->actingAs($learner)->get(route('admin.tracks.create'))->assertForbidden();
    $this->actingAs($learner)->get(route('admin.categories.create'))->assertForbidden();
});

test('an administrator can view the tracks and categories index pages', function () {
    $admin = User::factory()->administrator()->create();

    $this->actingAs($admin)->get(route('admin.tracks.index'))->assertOk();
    $this->actingAs($admin)->get(route('admin.categories.index'))->assertOk();
});

test('an administrator can open the edit page for a track when a course belongs to a different track', function () {
    $admin = User::factory()->administrator()->create();
    $otherTrack = Track::factory()->create();
    Course::factory()->create(['track_id' => $otherTrack->id, 'path_order' => 0]);
    $track = Track::factory()->create();

    $this->actingAs($admin)
        ->get(route('admin.tracks.edit', $track->slug))
        ->assertOk();
});

test('an administrator can create a track', function () {
    $admin = User::factory()->administrator()->create();

    $response = $this->actingAs($admin)->post(route('admin.tracks.store'), [
        'title' => 'Backend Engineering',
        'description' => 'From fundamentals to a job-ready backend developer.',
    ]);

    $track = Track::where('title', 'Backend Engineering')->first();

    expect($track)->not->toBeNull()
        ->and($track->slug)->toBe('backend-engineering')
        ->and($track->status->value)->toBe('draft');

    $response->assertRedirect(route('admin.tracks.edit', $track->slug));
});

test('an administrator can create a track with a thumbnail image', function () {
    Storage::fake('media');
    $admin = User::factory()->administrator()->create();

    $this->actingAs($admin)->post(route('admin.tracks.store'), [
        'title' => 'Track With A Thumbnail',
        'thumbnail' => UploadedFile::fake()->image('cover.jpg'),
    ])->assertRedirect();

    $track = Track::where('title', 'Track With A Thumbnail')->firstOrFail();

    expect($track->thumbnail_path)->not->toBeNull();
});

test('an instructor can also create and manage a track', function () {
    $instructor = User::factory()->instructor()->create();

    $this->actingAs($instructor)->post(route('admin.tracks.store'), [
        'title' => 'Data Engineering',
    ])->assertRedirect();

    $track = Track::where('title', 'Data Engineering')->firstOrFail();

    $this->actingAs($instructor)
        ->put(route('admin.tracks.status', $track->slug), ['status' => 'published'])
        ->assertRedirect();

    expect($track->fresh()->status->value)->toBe('published')
        ->and($track->fresh()->published_at)->not->toBeNull();
});

test('assigning courses to a track sets their order and releases courses left unchecked', function () {
    $admin = User::factory()->administrator()->create();
    $track = Track::factory()->create();
    $courseA = Course::factory()->create(['track_id' => $track->id, 'path_order' => 0]);
    $courseB = Course::factory()->create();
    $courseC = Course::factory()->create();

    $this->actingAs($admin)->put(route('admin.tracks.update', $track->slug), [
        'title' => $track->title,
        'course_ids' => [$courseB->id, $courseC->id],
        'course_order' => [$courseB->id => 1, $courseC->id => 0],
    ])->assertRedirect();

    expect($courseA->fresh()->track_id)->toBeNull()
        ->and($courseB->fresh()->track_id)->toBe($track->id)
        ->and($courseB->fresh()->path_order)->toBe(1)
        ->and($courseC->fresh()->track_id)->toBe($track->id)
        ->and($courseC->fresh()->path_order)->toBe(0);
});

test('a non-administrator cannot create a track or category', function () {
    $learner = User::factory()->learner()->create();

    $this->actingAs($learner)->post(route('admin.tracks.store'), ['title' => 'Nope'])->assertForbidden();
    $this->actingAs($learner)->post(route('admin.categories.store'), ['name' => 'Nope'])->assertForbidden();
});

test('an instructor can create a category', function () {
    $instructor = User::factory()->instructor()->create();

    $response = $this->actingAs($instructor)->post(route('admin.categories.store'), [
        'name' => 'Backend',
        'icon' => 'storage',
    ]);

    $category = CourseCategory::where('name', 'Backend')->first();

    expect($category)->not->toBeNull()
        ->and($category->slug)->toBe('backend');

    $response->assertRedirect(route('admin.categories.edit', $category->slug));
});

test('deleting a category leaves its courses uncategorized rather than failing', function () {
    $admin = User::factory()->administrator()->create();
    $category = CourseCategory::factory()->create();
    $course = Course::factory()->create(['category_id' => $category->id]);

    $this->actingAs($admin)
        ->delete(route('admin.categories.destroy', $category->slug))
        ->assertRedirect(route('admin.categories.index'));

    expect(CourseCategory::find($category->id))->toBeNull()
        ->and($course->fresh()->category_id)->toBeNull();
});
