<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Courses\Models\Course;
use App\Domain\Courses\Services\CourseImportService;
use App\Http\Controllers\Controller;
use App\Support\Enums\AssignmentKind;
use App\Support\Enums\CourseLevel;
use App\Support\Enums\LessonType;
use App\Support\Enums\PublishStatus;
use App\Support\Enums\QuizQuestionType;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AdminCourseImportController extends Controller
{
    public function create(): View
    {
        $this->authorize('create', Course::class);

        return view('admin.courses.import');
    }

    public function store(Request $request, CourseImportService $importer): RedirectResponse
    {
        $this->authorize('create', Course::class);

        $request->validate([
            'course_file' => ['required', 'file', 'mimes:json,txt', 'max:2048'],
            'thumbnail' => ['nullable', 'image', 'max:5120'],
        ]);

        $contents = file_get_contents($request->file('course_file')->getRealPath());
        $data = json_decode($contents, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return back()->withErrors(['course_file' => 'That file is not valid JSON: '.json_last_error_msg()])->withInput();
        }

        $validated = $this->validateImportPayload((array) $data);

        $course = $importer->import($validated, $request->user(), $request->file('thumbnail'));

        return redirect()->route('admin.courses.builder', $course)->with('status', 'course-imported');
    }

    /**
     * The uploaded JSON describes a whole course graph — course metadata
     * plus nested modules/lessons/quizzes/assignments/code exercises — so
     * this validates it with dot-notation rules against the decoded array
     * rather than $request->validate(), which only sees top-level form
     * fields.
     *
     * `video`/`quiz`/`assignment`/`code_exercise` are each a single object
     * nested directly under one lesson (not an array), so a blanket
     * `modules.*.lessons.*.quiz.title` rule would apply to every lesson
     * regardless of whether that lesson has a `quiz` key at all — Laravel's
     * wildcard expansion only skips a path for lessons that don't exist,
     * not for a key that's merely absent on a lesson that does. Rules for
     * those four are built by walking the actual payload below and are
     * only added for the lessons that actually contain the key, so a text
     * lesson with no `quiz` never has a required `quiz.title` sprung on it.
     *
     * @return array<string, mixed>
     */
    private function validateImportPayload(array $data): array
    {
        $rules = [
            'course' => ['required', 'array'],
            'course.title' => ['required', 'string', 'max:255'],
            'course.subtitle' => ['nullable', 'string', 'max:255'],
            'course.description' => ['nullable', 'string'],
            'course.category' => ['nullable', 'string', 'max:255'],
            'course.track' => ['nullable', 'string', 'max:255'],
            'course.level' => ['required', Rule::enum(CourseLevel::class)],
            'course.status' => ['nullable', Rule::enum(PublishStatus::class)],
            'course.is_free' => ['nullable', 'boolean'],
            'course.price_cents' => ['nullable', 'integer', 'min:0'],
            'course.currency' => ['nullable', 'string', 'size:3'],
            'course.excluded_from_subscription' => ['nullable', 'boolean'],
            'course.is_cohort_exclusive' => ['nullable', 'boolean'],
            'course.estimated_minutes' => ['nullable', 'integer', 'min:0'],
            'course.tags' => ['nullable', 'array'],
            'course.tags.*' => ['string', 'max:255'],
            'course.prerequisites' => ['nullable', 'array'],
            'course.prerequisites.*' => ['string', 'max:255'],

            'modules' => ['required', 'array', 'min:1'],
            'modules.*.title' => ['required', 'string', 'max:255'],
            'modules.*.description' => ['nullable', 'string'],
            'modules.*.order' => ['nullable', 'integer'],
            'modules.*.unlock_week' => ['nullable', 'integer', 'min:1', 'max:6'],
            'modules.*.lessons' => ['required', 'array', 'min:1'],
            'modules.*.lessons.*.title' => ['required', 'string', 'max:255'],
            'modules.*.lessons.*.type' => ['required', Rule::enum(LessonType::class)],
            'modules.*.lessons.*.order' => ['nullable', 'integer'],
            'modules.*.lessons.*.is_preview' => ['nullable', 'boolean'],
            'modules.*.lessons.*.estimated_minutes' => ['nullable', 'integer', 'min:0'],

            'modules.*.lessons.*.content_blocks' => ['nullable', 'array'],
            'modules.*.lessons.*.content_blocks.*.body' => ['required', 'string'],

            'modules.*.lessons.*.resources' => ['nullable', 'array'],
            'modules.*.lessons.*.resources.*.title' => ['required', 'string', 'max:255'],
            'modules.*.lessons.*.resources.*.url' => ['required', 'url', 'max:2048'],

            'quizzes' => ['nullable', 'array'],
            'assignments' => ['nullable', 'array'],
            'code_exercises' => ['nullable', 'array'],
        ];

        foreach ((array) ($data['assignments'] ?? []) as $assignmentIndex => $assignment) {
            $rules = array_merge($rules, $this->assignmentRules("assignments.{$assignmentIndex}"));
        }

        foreach ((array) ($data['code_exercises'] ?? []) as $codeExerciseIndex => $codeExercise) {
            $rules = array_merge($rules, $this->codeExerciseRules("code_exercises.{$codeExerciseIndex}"));
        }

        foreach ((array) ($data['modules'] ?? []) as $moduleIndex => $module) {
            foreach ((array) ($module['lessons'] ?? []) as $lessonIndex => $lesson) {
                $prefix = "modules.{$moduleIndex}.lessons.{$lessonIndex}";

                if (! empty($lesson['video'])) {
                    $rules["{$prefix}.video.url"] = ['required', 'url', 'max:2048'];
                    $rules["{$prefix}.video.duration_seconds"] = ['nullable', 'integer', 'min:0'];
                }

                if (! empty($lesson['quiz'])) {
                    $rules = array_merge($rules, $this->quizRules("{$prefix}.quiz"));
                }

                if (! empty($lesson['assignment'])) {
                    $rules = array_merge($rules, $this->assignmentRules("{$prefix}.assignment"));
                }

                if (! empty($lesson['code_exercise'])) {
                    $rules = array_merge($rules, $this->codeExerciseRules("{$prefix}.code_exercise"));
                }
            }
        }

        foreach ((array) ($data['quizzes'] ?? []) as $quizIndex => $quiz) {
            $rules = array_merge($rules, $this->quizRules("quizzes.{$quizIndex}"));
        }

        return Validator::make($data, $rules)->validate();
    }

    /**
     * @return array<string, mixed>
     */
    private function quizRules(string $prefix): array
    {
        return [
            "{$prefix}.title" => ['required', 'string', 'max:255'],
            "{$prefix}.description" => ['nullable', 'string'],
            "{$prefix}.time_limit_minutes" => ['nullable', 'integer', 'min:0'],
            "{$prefix}.passing_score_percentage" => ['nullable', 'integer', 'min:0', 'max:100'],
            "{$prefix}.max_attempts" => ['nullable', 'integer', 'min:1'],
            "{$prefix}.shuffle_questions" => ['nullable', 'boolean'],
            "{$prefix}.questions" => ['required', 'array', 'min:1'],
            "{$prefix}.questions.*.type" => ['required', Rule::enum(QuizQuestionType::class)],
            "{$prefix}.questions.*.prompt" => ['required', 'string'],
            "{$prefix}.questions.*.code_language" => ['nullable', 'string', 'max:50'],
            "{$prefix}.questions.*.expected_answer" => ['nullable', 'string'],
            "{$prefix}.questions.*.points" => ['nullable', 'integer', 'min:1'],
            "{$prefix}.questions.*.options" => ['nullable', 'array'],
            "{$prefix}.questions.*.options.*.text" => ['required', 'string'],
            "{$prefix}.questions.*.options.*.is_correct" => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function assignmentRules(string $prefix): array
    {
        return [
            "{$prefix}.kind" => ['nullable', Rule::enum(AssignmentKind::class)],
            "{$prefix}.title" => ['required', 'string', 'max:255'],
            "{$prefix}.description" => ['nullable', 'string'],
            "{$prefix}.instructions" => ['nullable', 'string'],
            "{$prefix}.requirements" => ['nullable', 'string'],
            "{$prefix}.deadline" => ['nullable', 'date'],
            "{$prefix}.max_score" => ['nullable', 'integer', 'min:0'],
            "{$prefix}.difficulty" => ['nullable', 'string', 'max:50'],
            "{$prefix}.estimated_minutes" => ['nullable', 'integer', 'min:0'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function codeExerciseRules(string $prefix): array
    {
        return [
            "{$prefix}.title" => ['required', 'string', 'max:255'],
            "{$prefix}.description" => ['nullable', 'string'],
            "{$prefix}.language" => ['required', 'string', 'max:50'],
            "{$prefix}.starter_code" => ['nullable', 'string'],
            "{$prefix}.solution_code" => ['nullable', 'string'],
            "{$prefix}.test_cases" => ['nullable', 'array'],
            "{$prefix}.test_cases.*.stdin" => ['nullable', 'string'],
            "{$prefix}.test_cases.*.expected_stdout" => ['nullable', 'string'],
            "{$prefix}.time_limit_seconds" => ['nullable', 'integer', 'min:1'],
            "{$prefix}.memory_limit_mb" => ['nullable', 'integer', 'min:1'],
        ];
    }
}
