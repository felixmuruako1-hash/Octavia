<?php

use App\Domain\Assessments\Models\Quiz;
use App\Domain\Assignments\Models\Assignment;
use App\Domain\Coding\Models\CodeExercise;
use App\Domain\Courses\Models\Course;
use App\Domain\Courses\Models\CourseCategory;
use App\Domain\Courses\Models\Track;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('an administrator can import a full course from the shipped sample file', function () {
    $admin = User::factory()->administrator()->create();

    $file = new UploadedFile(base_path('sample-course-import.json'), 'sample-course-import.json', 'application/json', null, true);

    $response = $this->actingAs($admin)->post(route('admin.courses.import.store'), [
        'course_file' => $file,
    ]);

    $course = Course::where('title', 'Full-Stack JavaScript: From Fundamentals to Deployment')->first();

    expect($course)->not->toBeNull()
        ->and($course->created_by)->toBe($admin->id)
        ->and($course->status->value)->toBe('published')
        ->and($course->level->value)->toBe('beginner')
        ->and($course->is_free)->toBeFalse()
        ->and($course->price_cents)->toBe(1500000)
        ->and($course->category?->name)->toBe('Web Development')
        ->and($course->track?->title)->toBe('Full-Stack Web Development')
        ->and($course->tags()->pluck('name')->all())->toContain('javascript');

    $response->assertRedirect(route('admin.courses.builder', $course->slug));

    expect($course->modules()->count())->toBe(2);

    $firstModule = $course->modules()->orderBy('order')->first();
    expect($firstModule->lessons()->count())->toBe(5);

    $textLesson = $firstModule->lessons()->where('type', 'text')->first();
    expect($textLesson->is_preview)->toBeTrue()
        ->and($textLesson->contentBlocks()->count())->toBe(2);

    $videoLesson = $firstModule->lessons()->where('type', 'video')->where('title', 'Variables and Types')->first();
    expect($videoLesson->video)->not->toBeNull()
        ->and($videoLesson->video->provider)->toBe('youtube');

    $resourceLesson = $firstModule->lessons()->where('type', 'resource')->first();
    expect($resourceLesson->resources()->count())->toBe(2);

    $quizLesson = $firstModule->lessons()->where('type', 'quiz')->first();
    $quiz = $quizLesson->quiz;
    expect($quiz)->not->toBeNull()
        ->and($quiz->questions()->count())->toBe(4);

    $mcQuestion = $quiz->questions()->where('type', 'multiple_choice')->first();
    expect($mcQuestion->options()->where('is_correct', true)->count())->toBe(1);

    $secondModule = $course->modules()->orderBy('order')->skip(1)->first();
    $codeLesson = $secondModule->lessons()->where('type', 'code')->first();
    expect(CodeExercise::where('lesson_id', $codeLesson->id)->exists())->toBeTrue();

    $projectLesson = $secondModule->lessons()->where('type', 'project')->first();
    $project = Assignment::where('lesson_id', $projectLesson->id)->first();
    expect($project->kind->value)->toBe('project');

    // Course-wide quiz/assignment/code exercise (no lesson_id) are also created.
    expect(Quiz::where('course_id', $course->id)->whereNull('lesson_id')->exists())->toBeTrue()
        ->and(Assignment::where('course_id', $course->id)->whereNull('lesson_id')->exists())->toBeTrue()
        ->and(CodeExercise::where('course_id', $course->id)->whereNull('lesson_id')->exists())->toBeTrue();
});

test('importing the same category and track names twice reuses the existing rows instead of duplicating them', function () {
    $admin = User::factory()->administrator()->create();
    CourseCategory::factory()->create(['name' => 'Web Development', 'slug' => 'web-development']);
    Track::factory()->create(['title' => 'Full-Stack Web Development', 'slug' => 'full-stack-web-development']);

    $file = new UploadedFile(base_path('sample-course-import.json'), 'sample-course-import.json', 'application/json', null, true);

    $this->actingAs($admin)->post(route('admin.courses.import.store'), ['course_file' => $file])->assertRedirect();

    expect(CourseCategory::where('slug', 'web-development')->count())->toBe(1)
        ->and(Track::where('slug', 'full-stack-web-development')->count())->toBe(1);
});

test('an administrator can attach a thumbnail while importing a course', function () {
    Storage::fake('media');
    $admin = User::factory()->administrator()->create();

    $file = new UploadedFile(base_path('sample-course-import.json'), 'sample-course-import.json', 'application/json', null, true);

    $this->actingAs($admin)->post(route('admin.courses.import.store'), [
        'course_file' => $file,
        'thumbnail' => UploadedFile::fake()->image('cover.jpg'),
    ])->assertRedirect();

    $course = Course::where('title', 'Full-Stack JavaScript: From Fundamentals to Deployment')->firstOrFail();

    expect($course->thumbnail_path)->not->toBeNull();
});

test('a non-administrator cannot import a course', function () {
    $learner = User::factory()->learner()->create();

    $file = new UploadedFile(base_path('sample-course-import.json'), 'sample-course-import.json', 'application/json', null, true);

    $this->actingAs($learner)->get(route('admin.courses.import.create'))->assertForbidden();
    $this->actingAs($learner)->post(route('admin.courses.import.store'), ['course_file' => $file])->assertForbidden();
});

test('invalid json is rejected with a validation error and nothing is created', function () {
    $admin = User::factory()->administrator()->create();

    $file = UploadedFile::fake()->createWithContent('broken.json', '{ this is not valid json');

    $this->actingAs($admin)
        ->post(route('admin.courses.import.store'), ['course_file' => $file])
        ->assertSessionHasErrors('course_file');

    expect(Course::count())->toBe(0);
});

test('a course missing required fields is rejected with validation errors', function () {
    $admin = User::factory()->administrator()->create();

    $payload = ['course' => ['title' => 'Missing modules and level']];
    $file = UploadedFile::fake()->createWithContent('incomplete.json', json_encode($payload));

    $this->actingAs($admin)
        ->post(route('admin.courses.import.store'), ['course_file' => $file])
        ->assertSessionHasErrors(['course.level', 'modules']);

    expect(Course::count())->toBe(0);
});
