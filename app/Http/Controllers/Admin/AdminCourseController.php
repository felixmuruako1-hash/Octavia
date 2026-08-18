<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Courses\Models\Course;
use App\Domain\Courses\Services\CourseCatalog;
use App\Http\Controllers\Controller;
use App\Support\Enums\PublishStatus;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminCourseController extends Controller
{
    public function index(Request $request): View
    {
        $courses = Course::with(['category', 'creator'])
            ->withCount('enrollments')
            ->when($request->string('status')->value(), fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.courses.index', ['courses' => $courses]);
    }

    public function updateStatus(Request $request, Course $course): RedirectResponse
    {
        $validated = $request->validate(['status' => ['required', 'in:draft,review,published,archived']]);

        $status = PublishStatus::from($validated['status']);

        $course->update([
            'status' => $status,
            'published_at' => $status === PublishStatus::Published ? ($course->published_at ?? now()) : $course->published_at,
        ]);

        CourseCatalog::invalidate();

        return back()->with('status', 'course-updated');
    }
}
