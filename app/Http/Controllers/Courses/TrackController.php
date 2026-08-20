<?php

namespace App\Http\Controllers\Courses;

use App\Domain\Courses\Models\Track;
use App\Http\Controllers\Controller;
use App\Support\Enums\PublishStatus;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TrackController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->value() ?: null;

        $tracks = Track::published()
            ->with('category')
            ->withCount('courses')
            ->when($search, fn ($query, $search) => $query->where('title', 'like', "%{$search}%"))
            ->orderBy('order')
            ->cursorPaginate(12, ['*'], 'cursor', $request->string('cursor')->value() ?: null);

        return view('tracks.index', [
            'tracks' => $tracks,
            'search' => $search,
        ]);
    }

    public function show(string $slug): View
    {
        // Same published-vs-preview split as CourseController::show(): a
        // published track is world-readable, a draft is only visible to
        // its manager (Gate::allows, not authorize(), so a stranger gets a
        // plain 404 rather than a 403 confirming the slug is real).
        $track = Track::published()->with(['category'])->where('slug', $slug)->first()
            ?? (auth()->check() ? Track::with('category')->where('slug', $slug)->first() : null);

        abort_unless($track, 404);
        abort_unless(Gate::allows('view', $track), 404);

        $track->load(['courses' => fn ($query) => $query->where('status', PublishStatus::Published)->with('category')->withCount('enrollments')]);

        $user = auth()->user();
        $enrolledCourseIds = $user
            ? $user->courseEnrollments()->whereIn('course_id', $track->courses->pluck('id'))->pluck('course_id')
            : collect();

        return view('tracks.show', [
            'track' => $track,
            'enrolledCourseIds' => $enrolledCourseIds,
            'hasActiveSubscription' => $user?->hasActiveSubscription() ?? false,
        ]);
    }
}
