<?php

use App\Domain\Certificates\Jobs\GenerateCertificate;
use App\Domain\Certificates\Models\Certificate;
use App\Domain\Courses\Models\Course;
use App\Domain\Courses\Models\CourseModule;
use App\Domain\Courses\Models\Lesson;
use App\Domain\Learning\Actions\EnrollUserInCourse;
use App\Domain\Learning\Actions\RecordLessonCompletion;
use App\Domain\Learning\Models\CourseProgress;
use App\Domain\Notifications\Notifications\CertificateIssuedNotification;
use App\Models\User;
use App\Support\Enums\PublishStatus;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

test('completing a course generates a certificate PDF and notifies the learner', function () {
    Storage::fake('media');
    Notification::fake();

    $user = User::factory()->learner()->create();
    $course = Course::factory()->create(['status' => PublishStatus::Published, 'published_at' => now()]);
    $module = CourseModule::factory()->create(['course_id' => $course->id]);
    $lesson = Lesson::factory()->create(['course_module_id' => $module->id, 'course_id' => $course->id]);

    app(EnrollUserInCourse::class)->handle($user, $course);
    app(RecordLessonCompletion::class)->handle($user, $lesson);

    // LessonCompleted -> UpdateCourseProgress -> CourseCompleted ->
    // QueueCertificateGeneration -> GenerateCertificate, all queued.
    foreach (['default', 'notifications'] as $queue) {
        Artisan::call('queue:work', ['--stop-when-empty' => true, '--queue' => $queue]);
    }

    $certificate = Certificate::where(['user_id' => $user->id, 'course_id' => $course->id])->first();

    expect($certificate)->not->toBeNull()
        ->and($certificate->media)->not->toBeNull();

    Storage::disk('media')->assertExists($certificate->media->path);
    Notification::assertSentTo($user, CertificateIssuedNotification::class);
});

test('generating a certificate twice for the same completion is a no-op', function () {
    Storage::fake('media');

    $user = User::factory()->learner()->create();
    $course = Course::factory()->create();
    $progress = CourseProgress::create([
        'user_id' => $user->id,
        'course_id' => $course->id,
        'total_lessons' => 1,
        'completed_lessons' => 1,
        'progress_percentage' => 100,
    ]);

    app(GenerateCertificate::class, ['progress' => $progress])->handle();
    app(GenerateCertificate::class, ['progress' => $progress])->handle();

    expect(Certificate::where(['user_id' => $user->id, 'course_id' => $course->id])->count())->toBe(1);
});

test('a learner can view and download their own certificate but not someone else\'s', function () {
    Storage::fake('media');

    $owner = User::factory()->learner()->create();
    $stranger = User::factory()->learner()->create();
    $certificate = Certificate::factory()->create(['user_id' => $owner->id]);

    $this->actingAs($owner)->get(route('certificates.index'))->assertOk();
    $this->actingAs($stranger)
        ->get(route('certificates.download', $certificate))
        ->assertForbidden();
});
