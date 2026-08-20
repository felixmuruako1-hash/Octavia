<?php

use App\Domain\Courses\Models\Course;
use App\Domain\Courses\Models\CourseModule;
use App\Domain\Courses\Models\Lesson;
use App\Domain\Learning\Actions\EnrollUserInCourse;
use App\Livewire\Admin\CourseBuilder;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

test('an administrator can create a course and is redirected to its builder', function () {
    $admin = User::factory()->administrator()->create();

    $response = $this->actingAs($admin)->post(route('admin.courses.store'), [
        'title' => 'Mastering Queues',
        'level' => 'beginner',
        'is_free' => '1',
    ]);

    $course = Course::where('title', 'Mastering Queues')->first();

    expect($course)->not->toBeNull()
        ->and($course->slug)->toBe('mastering-queues')
        ->and($course->status->value)->toBe('draft')
        ->and($course->created_by)->toBe($admin->id);

    $response->assertRedirect(route('admin.courses.builder', $course->slug));

    $this->actingAs($admin)->get($response->headers->get('Location'))->assertOk();
});

test('the builder page renders its stats header with modules, lessons, and a thumbnail', function () {
    $admin = User::factory()->administrator()->create();
    $course = Course::factory()->create(['thumbnail_path' => 'thumbnails/cover.jpg']);
    $module = CourseModule::factory()->create(['course_id' => $course->id]);
    Lesson::factory()->count(2)->create(['course_id' => $course->id, 'course_module_id' => $module->id, 'estimated_minutes' => 10]);

    $this->actingAs($admin)
        ->get(route('admin.courses.builder', $course->slug))
        ->assertOk()
        ->assertSee('2 lessons')
        ->assertSee('1 module');
});

test('marking a course free with a blank (but present) price field does not violate the not-null price column', function () {
    // The price input is only hidden with x-show when "free" is checked —
    // it's still in the DOM, so a real browser submits it as an empty
    // string rather than omitting the key entirely (unlike a hand-built
    // test payload that just leaves it out).
    $admin = User::factory()->administrator()->create();

    $response = $this->actingAs($admin)->post(route('admin.courses.store'), [
        'title' => 'Free Course With Blank Price Field',
        'level' => 'beginner',
        'is_free' => '1',
        'price_cents' => '',
        'currency' => '',
    ]);

    $course = Course::where('title', 'Free Course With Blank Price Field')->first();

    $response->assertRedirect(route('admin.courses.builder', $course->slug));
    expect($course->price_cents)->toBe(0)
        ->and($course->currency)->toBe('NGN')
        ->and($course->is_free)->toBeTrue();
});

test('an administrator can create a course with a thumbnail image', function () {
    Storage::fake('media');
    $admin = User::factory()->administrator()->create();

    $this->actingAs($admin)->post(route('admin.courses.store'), [
        'title' => 'Course With A Thumbnail',
        'level' => 'beginner',
        'is_free' => '1',
        'thumbnail' => UploadedFile::fake()->image('cover.jpg'),
    ])->assertRedirect();

    $course = Course::where('title', 'Course With A Thumbnail')->firstOrFail();

    expect($course->thumbnail_path)->not->toBeNull();
});

test('an administrator can create a paid course with a real price', function () {
    $admin = User::factory()->administrator()->create();

    $this->actingAs($admin)->post(route('admin.courses.store'), [
        'title' => 'Paid Course',
        'level' => 'intermediate',
        'is_free' => '0',
        'price_cents' => '2500000',
        'currency' => 'NGN',
    ])->assertRedirect();

    $course = Course::where('title', 'Paid Course')->first();

    expect($course->is_free)->toBeFalse()
        ->and($course->price_cents)->toBe(2500000);
});

test('a non-administrator cannot create or edit a course', function () {
    $learner = User::factory()->learner()->create();

    $this->actingAs($learner)->get(route('admin.courses.create'))->assertForbidden();
    $this->actingAs($learner)->post(route('admin.courses.store'), ['title' => 'Nope', 'level' => 'beginner'])->assertForbidden();
});

test('an administrator can update course details', function () {
    $admin = User::factory()->administrator()->create();
    $course = Course::factory()->create(['title' => 'Old title']);

    $this->actingAs($admin)
        ->put(route('admin.courses.update', $course->slug), [
            'title' => 'New title',
            'level' => 'advanced',
            'is_free' => '0',
            'price_cents' => 1500000,
            'currency' => 'NGN',
        ])
        ->assertRedirect(route('admin.courses.edit', $course->slug));

    expect($course->fresh()->title)->toBe('New title')
        ->and($course->fresh()->level->value)->toBe('advanced');
});

test('the course builder adds, renames, and deletes a module', function () {
    $admin = User::factory()->administrator()->create();
    $course = Course::factory()->create();

    Livewire::actingAs($admin)
        ->test(CourseBuilder::class, ['course' => $course])
        ->set('newModuleTitle', 'Getting started')
        ->call('addModule')
        ->assertSet('newModuleTitle', '');

    $module = $course->modules()->firstOrFail();
    expect($module->title)->toBe('Getting started');

    Livewire::actingAs($admin)
        ->test(CourseBuilder::class, ['course' => $course])
        ->call('startRenamingModule', $module->id)
        ->set('renamingModuleTitle', 'Foundations')
        ->call('saveModuleTitle');

    expect($module->fresh()->title)->toBe('Foundations');

    Livewire::actingAs($admin)
        ->test(CourseBuilder::class, ['course' => $course])
        ->call('deleteModule', $module->id);

    expect($course->modules()->count())->toBe(0);
});

test('the course builder adds and deletes a lesson within a module', function () {
    $admin = User::factory()->administrator()->create();
    $course = Course::factory()->create();
    $module = CourseModule::factory()->create(['course_id' => $course->id]);

    Livewire::actingAs($admin)
        ->test(CourseBuilder::class, ['course' => $course])
        ->call('startAddingLesson', $module->id)
        ->set('newLessonTitle', 'Intro to Redis')
        ->set('newLessonType', 'text')
        ->call('addLesson');

    $lesson = $module->lessons()->firstOrFail();
    expect($lesson->title)->toBe('Intro to Redis')
        ->and($lesson->course_id)->toBe($course->id);

    Livewire::actingAs($admin)
        ->test(CourseBuilder::class, ['course' => $course])
        ->call('deleteLesson', $lesson->id);

    expect($module->lessons()->count())->toBe(0);
});

test('the course builder cannot create a lesson of a domain-owned type like quiz', function () {
    $admin = User::factory()->administrator()->create();
    $course = Course::factory()->create();
    $module = CourseModule::factory()->create(['course_id' => $course->id]);

    Livewire::actingAs($admin)
        ->test(CourseBuilder::class, ['course' => $course])
        ->call('startAddingLesson', $module->id)
        ->set('newLessonTitle', 'Sneaky quiz')
        ->set('newLessonType', 'quiz')
        ->call('addLesson');

    expect($module->lessons()->count())->toBe(0);
});

test('the course builder reorders modules and lessons', function () {
    $admin = User::factory()->administrator()->create();
    $course = Course::factory()->create();
    $moduleA = CourseModule::factory()->create(['course_id' => $course->id, 'order' => 1]);
    $moduleB = CourseModule::factory()->create(['course_id' => $course->id, 'order' => 2]);
    $lessonA = Lesson::factory()->create(['course_id' => $course->id, 'course_module_id' => $moduleA->id, 'order' => 1]);
    $lessonB = Lesson::factory()->create(['course_id' => $course->id, 'course_module_id' => $moduleA->id, 'order' => 2]);

    Livewire::actingAs($admin)
        ->test(CourseBuilder::class, ['course' => $course])
        ->call('reorderModules', [$moduleB->id, $moduleA->id])
        ->call('reorderLessons', $moduleA->id, [$lessonB->id, $lessonA->id]);

    expect($moduleB->fresh()->order)->toBe(1)
        ->and($moduleA->fresh()->order)->toBe(2)
        ->and($lessonB->fresh()->order)->toBe(1)
        ->and($lessonA->fresh()->order)->toBe(2);
});

test('a non-administrator cannot mount the course builder', function () {
    $learner = User::factory()->learner()->create();
    $course = Course::factory()->create();

    Livewire::actingAs($learner)
        ->test(CourseBuilder::class, ['course' => $course])
        ->assertForbidden();
});

test('an administrator can open the lesson editor page, including a video lesson with a youtube video attached', function () {
    $admin = User::factory()->administrator()->create();
    $course = Course::factory()->create();
    $module = CourseModule::factory()->create(['course_id' => $course->id]);
    $textLesson = Lesson::factory()->create(['course_id' => $course->id, 'course_module_id' => $module->id, 'type' => 'text']);
    $textLesson->contentBlocks()->create(['type' => 'html', 'body' => '<p>Hello</p>', 'order' => 0]);
    $videoLesson = Lesson::factory()->create(['course_id' => $course->id, 'course_module_id' => $module->id, 'type' => 'video']);
    $videoLesson->video()->create(['provider' => 'youtube', 'external_id' => 'dQw4w9WgXcQ', 'external_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ']);

    $this->actingAs($admin)
        ->get(route('admin.lessons.edit', ['course' => $course->slug, 'lesson' => $textLesson->ulid]))
        ->assertOk();

    $this->actingAs($admin)
        ->get(route('admin.lessons.edit', ['course' => $course->slug, 'lesson' => $videoLesson->ulid]))
        ->assertOk();
});

test('an administrator can edit lesson details and it reflects immediately', function () {
    $admin = User::factory()->administrator()->create();
    $course = Course::factory()->create();
    $module = CourseModule::factory()->create(['course_id' => $course->id]);
    $lesson = Lesson::factory()->create(['course_id' => $course->id, 'course_module_id' => $module->id]);

    $this->actingAs($admin)
        ->put(route('admin.lessons.update', ['course' => $course->slug, 'lesson' => $lesson->ulid]), [
            'title' => 'Updated title',
            'estimated_minutes' => 12,
            'is_preview' => '1',
        ])
        ->assertRedirect();

    expect($lesson->fresh()->title)->toBe('Updated title')
        ->and($lesson->fresh()->estimated_minutes)->toBe(12)
        ->and($lesson->fresh()->is_preview)->toBeTrue();
});

test('an administrator can attach an external video URL to a lesson', function () {
    $admin = User::factory()->administrator()->create();
    $course = Course::factory()->create();
    $module = CourseModule::factory()->create(['course_id' => $course->id]);
    $lesson = Lesson::factory()->create(['course_id' => $course->id, 'course_module_id' => $module->id, 'type' => 'video']);

    $this->actingAs($admin)
        ->post(route('admin.lessons.video.attach', ['course' => $course->slug, 'lesson' => $lesson->ulid]), [
            'source' => 'url',
            'external_url' => 'https://cdn.example.com/lesson.mp4',
        ])
        ->assertRedirect();

    expect($lesson->video()->first())
        ->provider->toBe('external')
        ->external_url->toBe('https://cdn.example.com/lesson.mp4');
});

test('an administrator can upload a video file for a lesson', function () {
    Storage::fake('media');
    $admin = User::factory()->administrator()->create();
    $course = Course::factory()->create();
    $module = CourseModule::factory()->create(['course_id' => $course->id]);
    $lesson = Lesson::factory()->create(['course_id' => $course->id, 'course_module_id' => $module->id, 'type' => 'video']);

    $this->actingAs($admin)
        ->post(route('admin.lessons.video.attach', ['course' => $course->slug, 'lesson' => $lesson->ulid]), [
            'source' => 'upload',
            'video' => UploadedFile::fake()->create('lesson.mp4', 1000, 'video/mp4'),
        ])
        ->assertRedirect();

    expect($lesson->video()->first())->provider->toBe('upload')
        ->and($lesson->video->media)->not->toBeNull();
});

test('an administrator can attach a youtube link to a lesson', function () {
    $admin = User::factory()->administrator()->create();
    $course = Course::factory()->create();
    $module = CourseModule::factory()->create(['course_id' => $course->id]);
    $lesson = Lesson::factory()->create(['course_id' => $course->id, 'course_module_id' => $module->id, 'type' => 'video']);

    $this->actingAs($admin)
        ->post(route('admin.lessons.video.attach', ['course' => $course->slug, 'lesson' => $lesson->ulid]), [
            'source' => 'youtube',
            'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
        ])
        ->assertRedirect();

    expect($lesson->video()->first())
        ->provider->toBe('youtube')
        ->external_id->toBe('dQw4w9WgXcQ');
});

test('an invalid youtube link is rejected with a validation error', function () {
    $admin = User::factory()->administrator()->create();
    $course = Course::factory()->create();
    $module = CourseModule::factory()->create(['course_id' => $course->id]);
    $lesson = Lesson::factory()->create(['course_id' => $course->id, 'course_module_id' => $module->id, 'type' => 'video']);

    $this->actingAs($admin)
        ->post(route('admin.lessons.video.attach', ['course' => $course->slug, 'lesson' => $lesson->ulid]), [
            'source' => 'youtube',
            'youtube_url' => 'https://example.com/not-youtube',
        ])
        ->assertSessionHasErrors('youtube_url');

    expect($lesson->video()->first())->toBeNull();
});

test('a youtube link pasted into the direct url field is still recognized as youtube', function () {
    $admin = User::factory()->administrator()->create();
    $course = Course::factory()->create();
    $module = CourseModule::factory()->create(['course_id' => $course->id]);
    $lesson = Lesson::factory()->create(['course_id' => $course->id, 'course_module_id' => $module->id, 'type' => 'video']);

    $this->actingAs($admin)
        ->post(route('admin.lessons.video.attach', ['course' => $course->slug, 'lesson' => $lesson->ulid]), [
            'source' => 'url',
            'external_url' => 'https://youtu.be/dQw4w9WgXcQ',
        ])
        ->assertRedirect();

    expect($lesson->video()->first())
        ->provider->toBe('youtube')
        ->external_id->toBe('dQw4w9WgXcQ');
});

test('an administrator can add a written content block and it is sanitized', function () {
    $admin = User::factory()->administrator()->create();
    $course = Course::factory()->create();
    $module = CourseModule::factory()->create(['course_id' => $course->id]);
    $lesson = Lesson::factory()->create(['course_id' => $course->id, 'course_module_id' => $module->id]);

    $this->actingAs($admin)
        ->post(route('admin.lessons.content-blocks.add', ['course' => $course->slug, 'lesson' => $lesson->ulid]), [
            'block_type' => 'html',
            'body' => '<p>Hello <strong>world</strong></p><script>alert(1)</script>',
        ])
        ->assertRedirect();

    $block = $lesson->contentBlocks()->first();

    expect($block->type)->toBe('html')
        ->and($block->body)->toContain('<strong>world</strong>')
        ->and($block->body)->not->toContain('script');
});

test('an administrator can add a content block by uploading a raw html file', function () {
    $admin = User::factory()->administrator()->create();
    $course = Course::factory()->create();
    $module = CourseModule::factory()->create(['course_id' => $course->id]);
    $lesson = Lesson::factory()->create(['course_id' => $course->id, 'course_module_id' => $module->id]);

    $html = '<h2>From a file</h2><p>Uploaded raw HTML.</p><script>alert(1)</script>';
    $file = UploadedFile::fake()->createWithContent('snippet.html', $html);

    $this->actingAs($admin)
        ->post(route('admin.lessons.content-blocks.add', ['course' => $course->slug, 'lesson' => $lesson->ulid]), [
            'block_type' => 'html_file',
            'html_file' => $file,
        ])
        ->assertRedirect();

    $block = $lesson->contentBlocks()->first();

    expect($block->type)->toBe('html')
        ->and($block->body)->toContain('<h2>From a file</h2>')
        ->and($block->body)->not->toContain('script');
});

test('an administrator can add an image content block with a caption', function () {
    Storage::fake('media');
    $admin = User::factory()->administrator()->create();
    $course = Course::factory()->create();
    $module = CourseModule::factory()->create(['course_id' => $course->id]);
    $lesson = Lesson::factory()->create(['course_id' => $course->id, 'course_module_id' => $module->id]);

    $this->actingAs($admin)
        ->post(route('admin.lessons.content-blocks.add', ['course' => $course->slug, 'lesson' => $lesson->ulid]), [
            'block_type' => 'image',
            'image' => UploadedFile::fake()->image('diagram.png'),
            'caption' => 'System overview',
        ])
        ->assertRedirect();

    $block = $lesson->contentBlocks()->first();

    expect($block->type)->toBe('image')
        ->and($block->caption)->toBe('System overview')
        ->and($block->media)->not->toBeNull();
});

test('an administrator can edit an existing html content block', function () {
    $admin = User::factory()->administrator()->create();
    $course = Course::factory()->create();
    $module = CourseModule::factory()->create(['course_id' => $course->id]);
    $lesson = Lesson::factory()->create(['course_id' => $course->id, 'course_module_id' => $module->id]);
    $block = $lesson->contentBlocks()->create(['type' => 'html', 'body' => '<p>Original</p>', 'order' => 0]);

    $this->actingAs($admin)
        ->put(route('admin.lessons.content-blocks.update', ['course' => $course->slug, 'lesson' => $lesson->ulid, 'block' => $block->id]), [
            'body' => '<p>Edited</p>',
        ])
        ->assertRedirect();

    expect($block->fresh()->body)->toContain('Edited');
});

test('an administrator can remove a content block', function () {
    $admin = User::factory()->administrator()->create();
    $course = Course::factory()->create();
    $module = CourseModule::factory()->create(['course_id' => $course->id]);
    $lesson = Lesson::factory()->create(['course_id' => $course->id, 'course_module_id' => $module->id]);
    $block = $lesson->contentBlocks()->create(['type' => 'html', 'body' => '<p>Bye</p>', 'order' => 0]);

    $this->actingAs($admin)
        ->delete(route('admin.lessons.content-blocks.remove', ['course' => $course->slug, 'lesson' => $lesson->ulid, 'block' => $block->id]))
        ->assertRedirect();

    expect($lesson->contentBlocks()->count())->toBe(0);
});

test('a content block can be moved above the video and the learner page renders in that order', function () {
    $admin = User::factory()->administrator()->create();
    $course = Course::factory()->create();
    $module = CourseModule::factory()->create(['course_id' => $course->id]);
    $lesson = Lesson::factory()->create(['course_id' => $course->id, 'course_module_id' => $module->id, 'type' => 'video']);
    $lesson->video()->create(['provider' => 'youtube', 'external_id' => 'dQw4w9WgXcQ', 'external_url' => 'https://youtu.be/dQw4w9WgXcQ', 'order' => 0]);
    $block = $lesson->contentBlocks()->create(['type' => 'html', 'body' => '<p>Intro before the video</p>', 'order' => 1]);

    expect($lesson->fresh()->orderedContent()->pluck('key')->all())->toBe(['video', "block:{$block->id}"]);

    $this->actingAs($admin)
        ->post(route('admin.lessons.content-order.move', ['course' => $course->slug, 'lesson' => $lesson->ulid]), [
            'key' => "block:{$block->id}",
            'direction' => 'up',
        ])
        ->assertRedirect();

    $lesson->refresh();
    $lesson->load(['video', 'contentBlocks']);
    expect($lesson->orderedContent()->pluck('key')->all())->toBe(["block:{$block->id}", 'video']);

    // The learner page reflects the same order the admin just set.
    $learner = User::factory()->learner()->create();
    app(EnrollUserInCourse::class)->handle($learner, $course);

    $response = $this->actingAs($learner)->get(route('lessons.show', $lesson));
    $response->assertOk();
    $contentPosition = strpos($response->getContent(), 'Intro before the video');
    $videoPosition = strpos($response->getContent(), 'youtube-nocookie.com');

    expect($contentPosition)->not->toBeFalse()
        ->and($videoPosition)->not->toBeFalse()
        ->and($contentPosition)->toBeLessThan($videoPosition);
});

test('an administrator can preview a lesson without being enrolled in the course', function () {
    $admin = User::factory()->administrator()->create();
    $course = Course::factory()->create();
    $module = CourseModule::factory()->create(['course_id' => $course->id]);
    $lesson = Lesson::factory()->create(['course_id' => $course->id, 'course_module_id' => $module->id]);
    $lesson->contentBlocks()->create(['type' => 'html', 'body' => '<p>Preview me</p>', 'order' => 0]);

    $this->actingAs($admin)
        ->get(route('admin.lessons.preview', ['course' => $course->slug, 'lesson' => $lesson->ulid]))
        ->assertOk()
        ->assertSee('Preview me', false);
});

test('an administrator can upload an inline content image for the lesson editor', function () {
    Storage::fake('media');
    $admin = User::factory()->administrator()->create();
    $course = Course::factory()->create();
    $module = CourseModule::factory()->create(['course_id' => $course->id]);
    $lesson = Lesson::factory()->create(['course_id' => $course->id, 'course_module_id' => $module->id]);

    $response = $this->actingAs($admin)
        ->postJson(route('admin.lessons.content-image', ['course' => $course->slug, 'lesson' => $lesson->ulid]), [
            'image' => UploadedFile::fake()->image('diagram.png'),
        ])
        ->assertOk();

    expect($response->json('url'))->not->toBeNull();
});

test('an administrator can add and remove a lesson resource', function () {
    $admin = User::factory()->administrator()->create();
    $course = Course::factory()->create();
    $module = CourseModule::factory()->create(['course_id' => $course->id]);
    $lesson = Lesson::factory()->create(['course_id' => $course->id, 'course_module_id' => $module->id]);

    $this->actingAs($admin)->post(route('admin.lessons.resources.add', ['course' => $course->slug, 'lesson' => $lesson->ulid]), [
        'title' => 'Cheat sheet',
        'kind' => 'link',
        'url' => 'https://example.com/cheatsheet',
    ])->assertRedirect();

    $resource = $lesson->resources()->firstOrFail();
    expect($resource->title)->toBe('Cheat sheet');

    $this->actingAs($admin)->delete(route('admin.lessons.resources.remove', ['course' => $course->slug, 'lesson' => $lesson->ulid, 'resource' => $resource->id]))
        ->assertRedirect();

    expect($lesson->resources()->count())->toBe(0);
});
