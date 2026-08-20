<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Courses\Models\CourseCategory;
use App\Domain\Courses\Services\CourseCatalog;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminCourseCategoryController extends Controller
{
    public function index(): View
    {
        $categories = CourseCategory::withCount(['courses'])
            ->orderBy('order')
            ->paginate(20);

        return view('admin.categories.index', ['categories' => $categories]);
    }

    public function create(): View
    {
        $this->authorize('create', CourseCategory::class);

        return view('admin.categories.create', ['category' => new CourseCategory]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', CourseCategory::class);

        $validated = $this->validated($request);

        $category = CourseCategory::create([
            ...$validated,
            'slug' => $this->uniqueSlug($validated['name']),
        ]);

        CourseCatalog::invalidate();

        return redirect()->route('admin.categories.edit', $category)->with('status', 'category-created');
    }

    public function edit(CourseCategory $category): View
    {
        $this->authorize('update', $category);

        return view('admin.categories.edit', ['category' => $category]);
    }

    public function update(Request $request, CourseCategory $category): RedirectResponse
    {
        $this->authorize('update', $category);

        $category->update($this->validated($request));

        CourseCatalog::invalidate();

        return redirect()->route('admin.categories.edit', $category)->with('status', 'category-updated');
    }

    public function destroy(CourseCategory $category): RedirectResponse
    {
        $this->authorize('delete', $category);

        $category->delete();

        CourseCatalog::invalidate();

        return redirect()->route('admin.categories.index')->with('status', 'category-deleted');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:100'],
            'order' => ['nullable', 'integer', 'min:0'],
        ]) + ['order' => (int) ($request->input('order') ?: 0)];
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $suffix = 1;

        while (CourseCategory::where('slug', $slug)->exists()) {
            $slug = "{$base}-".++$suffix;
        }

        return $slug;
    }
}
