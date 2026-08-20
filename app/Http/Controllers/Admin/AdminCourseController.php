<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Courses\Models\Course;
use App\Domain\Courses\Models\CourseCategory;
use App\Domain\Courses\Models\Track;
use App\Domain\Courses\Services\CourseCatalog;
use App\Domain\Media\Services\MediaUploadService;
use App\Http\Controllers\Controller;
use App\Support\Enums\CourseLevel;
use App\Support\Enums\PublishStatus;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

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

    public function create(Request $request): View
    {
        $this->authorize('create', Course::class);

        return view('admin.courses.create', [
            'course' => new Course(['currency' => 'NGN', 'level' => CourseLevel::Beginner]),
            'categories' => CourseCategory::orderBy('order')->get(),
            'tracks' => Track::orderBy('title')->get(),
            'levels' => CourseLevel::cases(),
        ]);
    }

    public function store(Request $request, MediaUploadService $mediaUploadService): RedirectResponse
    {
        $this->authorize('create', Course::class);

        $validated = $this->validated($request);

        $course = Course::create([
            ...$validated,
            'slug' => $this->uniqueSlug($validated['title']),
            'created_by' => $request->user()->id,
            'status' => PublishStatus::Draft,
        ]);

        if ($request->hasFile('thumbnail')) {
            $this->storeThumbnail($course, $request, $mediaUploadService);
        }

        CourseCatalog::invalidate();

        return redirect()->route('admin.courses.builder', $course)->with('status', 'course-created');
    }

    public function edit(Course $course): View
    {
        $this->authorize('update', $course);

        return view('admin.courses.edit', [
            'course' => $course,
            'categories' => CourseCategory::orderBy('order')->get(),
            'tracks' => Track::orderBy('title')->get(),
            'levels' => CourseLevel::cases(),
        ]);
    }

    public function update(Request $request, Course $course, MediaUploadService $mediaUploadService): RedirectResponse
    {
        $this->authorize('update', $course);

        $validated = $this->validated($request, $course);

        $course->update($validated);

        if ($request->hasFile('thumbnail')) {
            $this->storeThumbnail($course, $request, $mediaUploadService);
        }

        CourseCatalog::invalidate();

        return redirect()->route('admin.courses.edit', $course)->with('status', 'course-updated');
    }

    public function builder(Course $course): View
    {
        $this->authorize('update', $course);

        $course->loadMissing(['category', 'modules.lessons']);

        return view('admin.courses.builder', ['course' => $course]);
    }

    public function updateStatus(Request $request, Course $course): RedirectResponse
    {
        $this->authorize('update', $course);

        $validated = $request->validate(['status' => ['required', 'in:draft,review,published,archived']]);

        $status = PublishStatus::from($validated['status']);

        $course->update([
            'status' => $status,
            'published_at' => $status === PublishStatus::Published ? ($course->published_at ?? now()) : $course->published_at,
        ]);

        CourseCatalog::invalidate();

        return back()->with('status', 'course-updated');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Course $course = null): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category_id' => ['nullable', Rule::exists(CourseCategory::class, 'id')],
            'track_id' => ['nullable', Rule::exists(Track::class, 'id')],
            'level' => ['required', Rule::enum(CourseLevel::class)],
            'is_free' => ['sometimes'],
            'excluded_from_subscription' => ['sometimes'],
            'price_cents' => ['nullable', 'integer', 'min:0'],
            'currency' => ['nullable', 'string', 'size:3'],
            'estimated_minutes' => ['nullable', 'integer', 'min:0'],
            'thumbnail' => ['nullable', 'image', 'max:5120'],
        ]);

        // The price/currency inputs are only hidden via x-show, not removed
        // from the DOM, so they still submit — usually empty — when "free"
        // is checked. price_cents is a NOT NULL column (default 0), so an
        // explicit null here would violate the constraint rather than fall
        // back to that default; it's coerced to a real integer either way.
        $validated['is_free'] = $request->boolean('is_free');
        $validated['price_cents'] = $validated['is_free'] ? 0 : (int) ($validated['price_cents'] ?? 0);
        $validated['currency'] = ($validated['currency'] ?? null) ?: 'NGN';
        $validated['excluded_from_subscription'] = $request->boolean('excluded_from_subscription');

        // The uploaded file itself isn't a Course column — storeThumbnail()
        // persists it separately as thumbnail_path — so it must not reach
        // Course::create()/update() or mass assignment rejects it.
        unset($validated['thumbnail']);

        return $validated;
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $suffix = 1;

        while (Course::where('slug', $slug)->exists()) {
            $slug = "{$base}-".++$suffix;
        }

        return $slug;
    }

    private function storeThumbnail(Course $course, Request $request, MediaUploadService $mediaUploadService): void
    {
        $media = $mediaUploadService->store($request->user(), $request->file('thumbnail'), 'image', 'public');

        // Course cards render this as asset('storage/'.$thumbnail_path) —
        // a relative path under the public disk root, not a full URL.
        $course->update(['thumbnail_path' => $media->path]);
    }
}
