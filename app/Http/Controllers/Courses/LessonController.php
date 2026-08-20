<?php

namespace App\Http\Controllers\Courses;

use App\Domain\Courses\Models\Lesson;
use App\Domain\Learning\Actions\RecordLessonCompletion;
use App\Domain\Learning\Actions\RecordLessonVisit;
use App\Http\Controllers\Controller;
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

        $recordLessonCompletion->handle($request->user(), $lesson);

        $next = $lesson->module->lessons()->where('order', '>', $lesson->order)->first()
            ?? $course->modules()->where('order', '>', $lesson->module->order)->with('lessons')->first()?->lessons->first();

        return $next
            ? redirect()->route('lessons.show', $next)->with('status', 'lesson-completed')
            : redirect()->route('courses.show', $course->slug)->with('status', 'course-completed');
    }
}
