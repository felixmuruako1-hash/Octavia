<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Cohorts\Models\Cohort;
use App\Domain\Courses\Models\Course;
use App\Http\Controllers\Controller;
use App\Support\Enums\PublishStatus;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminCohortController extends Controller
{
    public function index(): View
    {
        $cohorts = Cohort::withCount(['enrollments', 'courses'])
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admin.cohorts.index', ['cohorts' => $cohorts]);
    }

    public function create(): View
    {
        $this->authorize('create', Cohort::class);

        return view('admin.cohorts.create', [
            'cohort' => new Cohort(['free_weeks' => 2]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Cohort::class);

        $validated = $this->validated($request);

        $cohort = Cohort::create([
            ...$validated,
            'slug' => $this->uniqueSlug($validated['title']),
            'created_by' => $request->user()->id,
            'status' => PublishStatus::Draft,
        ]);

        return redirect()->route('admin.cohorts.edit', $cohort)->with('status', 'cohort-created');
    }

    public function edit(Cohort $cohort): View
    {
        $this->authorize('update', $cohort);

        $cohort->load('courses');

        return view('admin.cohorts.edit', [
            'cohort' => $cohort,
            'availableCourses' => Course::where('is_cohort_exclusive', true)
                ->whereNotIn('id', $cohort->courses->pluck('id'))
                ->orderBy('title')
                ->get(),
        ]);
    }

    public function update(Request $request, Cohort $cohort): RedirectResponse
    {
        $this->authorize('update', $cohort);

        $cohort->update($this->validated($request));

        return redirect()->route('admin.cohorts.edit', $cohort)->with('status', 'cohort-updated');
    }

    public function updateStatus(Request $request, Cohort $cohort): RedirectResponse
    {
        $this->authorize('update', $cohort);

        $validated = $request->validate(['status' => ['required', 'in:draft,review,published,archived']]);

        $cohort->update(['status' => PublishStatus::from($validated['status'])]);

        return back()->with('status', 'cohort-updated');
    }

    public function attachCourse(Request $request, Cohort $cohort): RedirectResponse
    {
        $this->authorize('update', $cohort);

        $validated = $request->validate([
            'course_id' => ['required', Rule::exists(Course::class, 'id')],
            'price_cents' => ['required', 'integer', 'min:0'],
            'currency' => ['nullable', 'string', 'size:3'],
            'order' => ['nullable', 'integer', 'min:0'],
        ]);

        $cohort->courses()->syncWithoutDetaching([
            $validated['course_id'] => [
                'price_cents' => $validated['price_cents'],
                'currency' => $validated['currency'] ?? 'NGN',
                'order' => $validated['order'] ?? 0,
            ],
        ]);

        return back()->with('status', 'cohort-course-attached');
    }

    public function detachCourse(Cohort $cohort, Course $course): RedirectResponse
    {
        $this->authorize('update', $cohort);

        $cohort->courses()->detach($course->id);

        return back()->with('status', 'cohort-course-detached');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
            'free_weeks' => ['required', 'integer', 'min:1', 'max:6'],
        ]);
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $suffix = 1;

        while (Cohort::where('slug', $slug)->exists()) {
            $slug = "{$base}-".++$suffix;
        }

        return $slug;
    }
}
