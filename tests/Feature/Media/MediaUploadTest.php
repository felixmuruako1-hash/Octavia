<?php

use App\Domain\Media\Services\MediaUploadService;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpKernel\Exception\HttpException;

beforeEach(function () {
    Storage::fake('media');
});

test('a valid image upload is stored and creates a media record', function () {
    $user = User::factory()->learner()->create();
    $file = UploadedFile::fake()->image('avatar.jpg', 200, 200)->size(100);

    $media = app(MediaUploadService::class)->store($user, $file, 'image', 'public');

    expect($media->owner_id)->toBe($user->id)
        ->and($media->visibility)->toBe('public');

    Storage::disk('media')->assertExists($media->path);
});

test('an oversized file is rejected', function () {
    $user = User::factory()->learner()->create();
    $file = UploadedFile::fake()->image('big.jpg')->size(6000);

    app(MediaUploadService::class)->store($user, $file, 'image', 'public');
})->throws(HttpException::class);

test('a disallowed mime type is rejected', function () {
    $user = User::factory()->learner()->create();
    $file = UploadedFile::fake()->create('script.exe', 100, 'application/x-msdownload');

    app(MediaUploadService::class)->store($user, $file, 'image', 'public');
})->throws(HttpException::class);

test('a user can upload their avatar through the profile page', function () {
    $user = User::factory()->learner()->create();
    $file = UploadedFile::fake()->image('avatar.jpg')->size(100);

    $this->actingAs($user)
        ->post(route('profile.avatar.update'), ['avatar' => $file])
        ->assertRedirect();

    expect($user->fresh()->avatar_path)->not->toBeNull();
});
