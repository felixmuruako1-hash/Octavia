<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Courses\Models\Course;
use App\Domain\Courses\Models\CourseCategory;
use App\Domain\Courses\Models\Track;
use App\Domain\Courses\Services\CourseCatalog;
use App\Domain\Media\Services\MediaUploadService;
use App\Http\Controllers\Controller;
use App\Support\Enums\PublishStatus;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminTrackController extends Controller
{
    public function index(): View
    {
        $tracks = Track::with('category')
            ->withCount('courses')
            ->orderBy('order')
            ->paginate(20);

        return view('admin.tracks.index', ['tracks' => $tracks]);
    }

    public function create(): View
    {
        $this->authorize('create', Track::class);

        return view('admin.tracks.create', [
            'track' => new Track,
            'categories' => CourseCategory::orderBy('order')->get(),
            'courses' => Course::with('track')->orderBy('title')->get(),
        ]);
    }

    public function store(Request $request, MediaUploadService $mediaUploadService): RedirectResponse
    {
        $this->authorize('create', Track::class);

        $validated = $this->validated($request);

        $track = Track::create([
            ...$validated,
            'slug' => $this->uniqueSlug($validated['title']),
            'status' => PublishStatus::Draft,
        ]);

        if ($request->hasFile('thumbnail')) {
            $this->storeThumbnail($track, $request, $mediaUploadService);
        }

        $this->syncCourses($track, $request);

        CourseCatalog::invalidate();

        return redirect()->route('admin.tracks.edit', $track)->with('status', 'track-created');
    }

    public function edit(Track $track): View
    {
        $this->authorize('update', $track);

        return view('admin.tracks.edit', [
            'track' => $track,
            'categories' => CourseCategory::orderBy('order')->get(),
            'courses' => Course::with('track')->orderBy('title')->get(),
            'trackCourseIds' => $track->courses()->pluck('courses.id')->all(),
        ]);
    }

    public function update(Request $request, Track $track, MediaUploadService $mediaUploadService): RedirectResponse
    {
        $this->authorize('update', $track);

        $validated = $this->validated($request);

        $track->update($validated);

        if ($request->hasFile('thumbnail')) {
            $this->storeThumbnail($track, $request, $mediaUploadService);
        }

        $this->syncCourses($track, $request);

        CourseCatalog::invalidate();

        return redirect()->route('admin.tracks.edit', $track)->with('status', 'track-updated');
    }

    public function updateStatus(Request $request, Track $track): RedirectResponse
    {
        $this->authorize('update', $track);

        $validated = $request->validate(['status' => ['required', 'in:draft,review,published,archived']]);

        $status = PublishStatus::from($validated['status']);

        $track->update([
            'status' => $status,
            'published_at' => $status === PublishStatus::Published ? ($track->published_at ?? now()) : $track->published_at,
        ]);

        CourseCatalog::invalidate();

        return back()->with('status', 'track-updated');
    }

    public function destroy(Track $track): RedirectResponse
    {
        $this->authorize('delete', $track);

        $track->delete();

        CourseCatalog::invalidate();

        return redirect()->route('admin.tracks.index')->with('status', 'track-deleted');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category_id' => ['nullable', Rule::exists(CourseCategory::class, 'id')],
            'order' => ['nullable', 'integer', 'min:0'],
            'thumbnail' => ['nullable', 'image', 'max:5120'],
        ]) + ['order' => (int) ($request->input('order') ?: 0)];

        // The uploaded file itself isn't a Track column — storeThumbnail()
        // persists it separately as thumbnail_path — so it must not reach
        // Track::create()/update() or mass assignment rejects it.
        unset($validated['thumbnail']);

        return $validated;
    }

    /**
     * Courses live one-per-track (`courses.track_id`), so building a track
     * from the list of checked course ids means: claim the checked ones
     * (in the submitted order) and release any course this track already
     * had that was unchecked — never touch a course that belongs to a
     * different track and wasn't checked here.
     */
    private function syncCourses(Track $track, Request $request): void
    {
        $request->validate([
            'course_ids' => ['nullable', 'array'],
            'course_ids.*' => [Rule::exists(Course::class, 'id')],
            'course_order' => ['nullable', 'array'],
            'course_order.*' => ['integer', 'min:0'],
        ]);

        $courseIds = collect($request->input('course_ids', []))
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->values();

        $orderByCourseId = collect($request->input('course_order', []))
            ->map(fn ($order) => (int) $order);

        DB::transaction(function () use ($track, $courseIds, $orderByCourseId) {
            $track->courses()->whereNotIn('id', $courseIds)->update(['track_id' => null]);

            foreach ($courseIds as $courseId) {
                Course::whereKey($courseId)->update([
                    'track_id' => $track->id,
                    'path_order' => $orderByCourseId->get($courseId, 0),
                ]);
            }
        });
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $suffix = 1;

        while (Track::where('slug', $slug)->exists()) {
            $slug = "{$base}-".++$suffix;
        }

        return $slug;
    }

    private function storeThumbnail(Track $track, Request $request, MediaUploadService $mediaUploadService): void
    {
        $media = $mediaUploadService->store($request->user(), $request->file('thumbnail'), 'image', 'public');

        $track->update(['thumbnail_path' => $media->path]);
    }
}
