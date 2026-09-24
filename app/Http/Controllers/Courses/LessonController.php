<?php

namespace App\Http\Controllers\Courses;

use App\Domain\Courses\Models\Course;
use App\Domain\Courses\Models\Lesson;
use App\Domain\Learning\Actions\RecordLessonCompletion;
use App\Domain\Learning\Actions\RecordLessonVisit;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function show(Request $request, Lesson $lesson, RecordLessonVisit $recordLessonVisit): View
    {
        $course = $lesson->course()->firstOrFail();

        abort_unless($course->isEnrolledBy($request->user()) || $lesson->is_preview, 403);

        $lesson->load(['video', 'contentBlocks.media', 'resources.media', 'attachments.media', 'module.lessons', 'quiz']);

        $this->abortIfCohortLocked($course, $lesson, $request->user());
        $course->load('modules.lessons');

        $recordLessonVisit->handle($request->user(), $lesson);

        $lessonProgress = $request->user()->lessonProgress()
            ->where('course_id', $course->id)
            ->pluck('status', 'lesson_id');

        $orderedLessons = $course->modules->flatMap->lessons->values();
        $currentIndex = $orderedLessons->search(fn ($sibling) => $sibling->is($lesson));

        return view('courses.lesson', [
            'course' => $course,
            'lesson' => $lesson,
            'completed' => ($lessonProgress->get($lesson->id))?->value === 'completed',
            'lessonProgress' => $lessonProgress,
            'courseProgress' => $request->user()->courseProgress()->where('course_id', $course->id)->first(),
            'previous' => $currentIndex > 0 ? $orderedLessons->get($currentIndex - 1) : null,
            'next' => $currentIndex !== false ? $orderedLessons->get($currentIndex + 1) : null,
            'mentor' => $request->user()->mentors()->first(),
        ]);
    }

    public function complete(Request $request, Lesson $lesson, RecordLessonCompletion $recordLessonCompletion): RedirectResponse
    {
        $course = $lesson->course()->firstOrFail();

        abort_unless($course->isEnrolledBy($request->user()), 403);

        $lesson->loadMissing('module');
        $this->abortIfCohortLocked($course, $lesson, $request->user());

        $recordLessonCompletion->handle($request->user(), $lesson);

        $next = $lesson->module->lessons()->where('order', '>', $lesson->order)->first()
            ?? $course->modules()->where('order', '>', $lesson->module->order)->with('lessons')->first()?->lessons->first();

        return $next
            ? redirect()->route('lessons.show', $next)->with('status', 'lesson-completed')
            : redirect()->route('courses.show', $course->slug)->with('status', 'course-completed');
    }

    /**
     * Layered on top of the ordinary enrollment check above: a cohort
     * student is enrolled in the course either way, but a module that
     * unlocks after their cohort's free weeks stays behind a 402 (not the
     * 403 above, which means something different — "not your course") until
     * they've paid. No-op for every non-cohort course/enrollment.
     */
    private function abortIfCohortLocked(Course $course, Lesson $lesson, User $user): void
    {
        $cohortEnrollment = $course->cohortEnrollmentFor($user);

        if (! $cohortEnrollment) {
            return;
        }

        $unlockWeek = $lesson->module->unlock_week;

        if ($unlockWeek && $unlockWeek > $cohortEnrollment->cohort->free_weeks) {
            abort_unless($cohortEnrollment->hasAccess(), 402);
        }
    }
}
