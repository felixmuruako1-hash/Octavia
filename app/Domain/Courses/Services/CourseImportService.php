<?php

namespace App\Domain\Courses\Services;

use App\Domain\Assessments\Models\Quiz;
use App\Domain\Assignments\Models\Assignment;
use App\Domain\Coding\Models\CodeExercise;
use App\Domain\Courses\Models\Course;
use App\Domain\Courses\Models\CourseCategory;
use App\Domain\Courses\Models\CourseModule;
use App\Domain\Courses\Models\CourseTag;
use App\Domain\Courses\Models\Lesson;
use App\Domain\Courses\Models\LessonVideo;
use App\Domain\Courses\Models\Track;
use App\Domain\Media\Services\MediaUploadService;
use App\Models\User;
use App\Support\Enums\AssignmentKind;
use App\Support\Enums\CourseLevel;
use App\Support\Enums\LessonType;
use App\Support\Enums\PublishStatus;
use App\Support\Html\HtmlSanitizer;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Builds a whole course object graph (category/track/tags/prerequisites,
 * modules, lessons of every type, content blocks, video, resources,
 * quizzes+questions+options, assignments/projects, code exercises) from one
 * validated array — normally the decoded contents of an uploaded JSON
 * course package. This is the only bulk/programmatic way to populate a
 * course; every other admin flow (AdminCourseController, AdminLessonController,
 * CourseBuilder) authors one piece of the graph at a time.
 *
 * Binary assets (uploaded video files, lesson attachments) still go through
 * their existing per-lesson upload endpoints after import — a JSON payload
 * has nowhere sensible to carry a video file, and base64-inlining one would
 * balloon the package for no benefit. The course thumbnail is the one
 * exception, accepted as a sibling multipart field alongside the JSON file.
 */
class CourseImportService
{
    public function __construct(private readonly HtmlSanitizer $sanitizer, private readonly MediaUploadService $mediaUploadService) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function import(array $data, User $creator, ?UploadedFile $thumbnail = null): Course
    {
        return DB::transaction(function () use ($data, $creator, $thumbnail) {
            $course = $this->createCourse($data['course'], $creator);

            $this->attachTags($course, $data['course']['tags'] ?? []);
            $this->attachPrerequisites($course, $data['course']['prerequisites'] ?? []);

            foreach ($data['modules'] ?? [] as $moduleIndex => $moduleData) {
                $this->createModule($course, $moduleData, $moduleIndex + 1);
            }

            foreach ($data['quizzes'] ?? [] as $quizData) {
                $this->createQuiz($course, null, $quizData);
            }

            foreach ($data['assignments'] ?? [] as $assignmentData) {
                $this->createAssignment($course, null, $assignmentData);
            }

            foreach ($data['code_exercises'] ?? [] as $codeExerciseData) {
                $this->createCodeExercise($course, null, $codeExerciseData);
            }

            if ($thumbnail) {
                $media = $this->mediaUploadService->store($creator, $thumbnail, 'image', 'public');
                $course->update(['thumbnail_path' => $media->path]);
            }

            CourseCatalog::invalidate();

            return $course->fresh(['category', 'track', 'tags', 'modules.lessons', 'quizzes', 'assignments']);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function createCourse(array $data, User $creator): Course
    {
        $category = $this->resolveCategory($data['category'] ?? null);
        $track = $this->resolveTrack($data['track'] ?? null, $category);

        $level = CourseLevel::from($data['level']);
        $status = isset($data['status']) ? PublishStatus::from($data['status']) : PublishStatus::Draft;
        $isFree = (bool) ($data['is_free'] ?? true);

        return Course::create([
            'track_id' => $track?->id,
            'category_id' => $category?->id,
            'created_by' => $creator->id,
            'title' => $data['title'],
            'slug' => $this->uniqueCourseSlug($data['title']),
            'subtitle' => $data['subtitle'] ?? null,
            'description' => $data['description'] ?? null,
            'level' => $level,
            'status' => $status,
            'price_cents' => $isFree ? 0 : (int) ($data['price_cents'] ?? 0),
            'currency' => $data['currency'] ?? 'NGN',
            'is_free' => $isFree,
            'excluded_from_subscription' => (bool) ($data['excluded_from_subscription'] ?? false),
            'is_cohort_exclusive' => (bool) ($data['is_cohort_exclusive'] ?? false),
            'estimated_minutes' => $data['estimated_minutes'] ?? 0,
            'published_at' => $status === PublishStatus::Published ? now() : null,
        ]);
    }

    private function resolveCategory(?string $name): ?CourseCategory
    {
        if (! $name) {
            return null;
        }

        return CourseCategory::firstOrCreate(
            ['slug' => Str::slug($name)],
            ['name' => $name, 'order' => 0]
        );
    }

    private function resolveTrack(?string $title, ?CourseCategory $category): ?Track
    {
        if (! $title) {
            return null;
        }

        return Track::firstOrCreate(
            ['slug' => Str::slug($title)],
            ['title' => $title, 'category_id' => $category?->id, 'status' => PublishStatus::Draft, 'order' => 0]
        );
    }

    /**
     * @param  list<string>  $tagNames
     */
    private function attachTags(Course $course, array $tagNames): void
    {
        $tagIds = collect($tagNames)->map(fn (string $name) => CourseTag::firstOrCreate(
            ['slug' => Str::slug($name)],
            ['name' => $name]
        )->id);

        if ($tagIds->isNotEmpty()) {
            $course->tags()->attach($tagIds);
        }
    }

    /**
     * Prerequisite courses are referenced by slug and must already exist —
     * an import package can't forward-reference a course that hasn't been
     * created yet, so an unknown slug is silently skipped rather than
     * failing the whole import.
     *
     * @param  list<string>  $slugs
     */
    private function attachPrerequisites(Course $course, array $slugs): void
    {
        $ids = Course::whereIn('slug', $slugs)->pluck('id');

        if ($ids->isNotEmpty()) {
            $course->prerequisites()->attach($ids);
        }
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function createModule(Course $course, array $data, int $order): CourseModule
    {
        $module = CourseModule::create([
            'course_id' => $course->id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'order' => $data['order'] ?? $order,
            // Which cohort week this module unlocks in (1-6) — null for
            // every non-cohort course, entirely inert outside the Cohort
            // gating check in LessonController.
            'unlock_week' => $data['unlock_week'] ?? null,
        ]);

        foreach ($data['lessons'] ?? [] as $lessonIndex => $lessonData) {
            $this->createLesson($course, $module, $lessonData, $lessonIndex + 1);
        }

        return $module;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function createLesson(Course $course, CourseModule $module, array $data, int $order): Lesson
    {
        $lesson = Lesson::create([
            'course_module_id' => $module->id,
            'course_id' => $course->id,
            'title' => $data['title'],
            'slug' => $this->uniqueLessonSlug($course, $data['title']),
            'type' => LessonType::from($data['type']),
            'order' => $data['order'] ?? $order,
            'estimated_minutes' => $data['estimated_minutes'] ?? 0,
            'is_preview' => (bool) ($data['is_preview'] ?? false),
        ]);

        foreach ($data['content_blocks'] ?? [] as $blockIndex => $blockData) {
            $this->createContentBlock($lesson, $blockData, $blockIndex);
        }

        if (! empty($data['video'])) {
            $this->createVideo($lesson, $data['video']);
        }

        foreach ($data['resources'] ?? [] as $resourceIndex => $resourceData) {
            $lesson->resources()->create([
                'title' => $resourceData['title'],
                'type' => 'link',
                'url' => $resourceData['url'],
                'order' => $resourceData['order'] ?? $resourceIndex + 1,
            ]);
        }

        if (! empty($data['quiz'])) {
            $this->createQuiz($course, $lesson, $data['quiz']);
        }

        if (! empty($data['assignment'])) {
            $this->createAssignment($course, $lesson, $data['assignment']);
        }

        if (! empty($data['code_exercise'])) {
            $this->createCodeExercise($course, $lesson, $data['code_exercise']);
        }

        return $lesson;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function createContentBlock(Lesson $lesson, array $data, int $order): void
    {
        $body = $this->sanitizer->sanitize($data['body'] ?? null);

        if (! $body) {
            return;
        }

        $lesson->contentBlocks()->create([
            'type' => 'html',
            'body' => $body,
            'order' => $data['order'] ?? $order,
        ]);
    }

    /**
     * Mirrors AdminLessonController::attachVideo's YouTube-vs-plain-URL
     * detection, so a YouTube link accidentally filed under "external"
     * still ends up embedded instead of rendered as a dead <video> tag.
     *
     * @param  array<string, mixed>  $data
     */
    private function createVideo(Lesson $lesson, array $data): void
    {
        $url = $data['url'];
        $videoId = LessonVideo::parseYoutubeId($url);

        $lesson->video()->create($videoId ? [
            'provider' => 'youtube',
            'external_id' => $videoId,
            'external_url' => $url,
            'duration_seconds' => $data['duration_seconds'] ?? null,
            'order' => $data['order'] ?? 0,
        ] : [
            'provider' => 'external',
            'external_id' => null,
            'external_url' => $url,
            'duration_seconds' => $data['duration_seconds'] ?? null,
            'order' => $data['order'] ?? 0,
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function createQuiz(Course $course, ?Lesson $lesson, array $data): Quiz
    {
        $quiz = Quiz::create([
            'course_id' => $course->id,
            'lesson_id' => $lesson?->id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'time_limit_minutes' => $data['time_limit_minutes'] ?? null,
            'passing_score_percentage' => $data['passing_score_percentage'] ?? 70,
            'max_attempts' => $data['max_attempts'] ?? null,
            'shuffle_questions' => (bool) ($data['shuffle_questions'] ?? false),
        ]);

        foreach ($data['questions'] ?? [] as $questionIndex => $questionData) {
            $question = $quiz->questions()->create([
                'type' => $questionData['type'],
                'prompt' => $questionData['prompt'],
                'code_language' => $questionData['code_language'] ?? null,
                'expected_answer' => $questionData['expected_answer'] ?? null,
                'order' => $questionData['order'] ?? $questionIndex + 1,
                'points' => $questionData['points'] ?? 1,
            ]);

            foreach ($questionData['options'] ?? [] as $optionIndex => $optionData) {
                $question->options()->create([
                    'text' => $optionData['text'],
                    'is_correct' => (bool) ($optionData['is_correct'] ?? false),
                    'order' => $optionData['order'] ?? $optionIndex,
                ]);
            }
        }

        return $quiz;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function createAssignment(Course $course, ?Lesson $lesson, array $data): Assignment
    {
        return Assignment::create([
            'kind' => isset($data['kind']) ? AssignmentKind::from($data['kind']) : AssignmentKind::Assignment,
            'course_id' => $course->id,
            'lesson_id' => $lesson?->id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'instructions' => $data['instructions'] ?? null,
            'requirements' => $data['requirements'] ?? null,
            'deadline' => $data['deadline'] ?? null,
            'max_score' => $data['max_score'] ?? 100,
            'difficulty' => $data['difficulty'] ?? 'beginner',
            'estimated_minutes' => $data['estimated_minutes'] ?? 60,
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function createCodeExercise(Course $course, ?Lesson $lesson, array $data): CodeExercise
    {
        return CodeExercise::create([
            'course_id' => $course->id,
            'lesson_id' => $lesson?->id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'language' => $data['language'],
            'starter_code' => $data['starter_code'] ?? null,
            'solution_code' => $data['solution_code'] ?? null,
            'test_cases' => $data['test_cases'] ?? [],
            'time_limit_seconds' => $data['time_limit_seconds'] ?? 10,
            'memory_limit_mb' => $data['memory_limit_mb'] ?? 128,
        ]);
    }

    private function uniqueCourseSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $suffix = 1;

        while (Course::where('slug', $slug)->exists()) {
            $slug = "{$base}-".++$suffix;
        }

        return $slug;
    }

    private function uniqueLessonSlug(Course $course, string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $suffix = 1;

        while (Lesson::where('course_id', $course->id)->where('slug', $slug)->exists()) {
            $slug = "{$base}-".++$suffix;
        }

        return $slug;
    }
}
