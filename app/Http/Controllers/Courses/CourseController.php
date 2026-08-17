<?php

namespace App\Http\Controllers\Courses;

use App\Domain\Courses\Models\CourseCategory;
use App\Domain\Courses\Services\CourseCatalog;
use App\Domain\Learning\Models\CourseProgress;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function __construct(private readonly CourseCatalog $catalog) {}

    public function index(Request $request): View
    {
        $courses = $this->catalog->published(
            $request->string('category')->value() ?: null,
            $request->string('cursor')->value() ?: null,
        );

        return view('courses.index', [
            'courses' => $courses,
            'categories' => CourseCategory::orderBy('order')->get(),
        ]);
    }

    public function show(string $slug): View
    {
        $course = $this->catalog->bySlug($slug);

        abort_unless($course, 404);

        $this->authorize('view', $course);

        $progress = auth()->check()
            ? CourseProgress::where(['user_id' => auth()->id(), 'course_id' => $course->id])->first()
            : null;

        return view('courses.show', [
            'course' => $course,
            'progress' => $progress,
            'isEnrolled' => auth()->check() && $course->isEnrolledBy(auth()->user()),
        ]);
    }
}
