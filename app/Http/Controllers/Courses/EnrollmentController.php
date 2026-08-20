<?php

namespace App\Http\Controllers\Courses;

use App\Domain\Courses\Models\Course;
use App\Domain\Learning\Actions\EnrollUserInCourse;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;

class EnrollmentController extends Controller
{
    public function store(Request $request, Course $course, EnrollUserInCourse $enrollUserInCourse): RedirectResponse
    {
        $this->authorize('enroll', $course);

        try {
            $enrollUserInCourse->handle($request->user(), $course);
        } catch (RuntimeException $exception) {
            return back()->withErrors(['enrollment' => $exception->getMessage()]);
        }

        return redirect()->route('courses.show', $course->slug)->with('status', 'enrolled');
    }
}
