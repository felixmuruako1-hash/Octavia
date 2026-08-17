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

        $lesson->load(['video', 'resources.media', 'attachments.media', 'module.lessons']);

        $recordLessonVisit->handle($request->user(), $lesson);

        return view('courses.lesson', [
            'course' => $course,
            'lesson' => $lesson,
            'completed' => $request->user()
                ->lessonProgress()
                ->where('lesson_id', $lesson->id)
                ->where('status', 'completed')
                ->exists(),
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
            : redirect()->route('courses.show', $course)->with('status', 'course-completed');
    }
}
