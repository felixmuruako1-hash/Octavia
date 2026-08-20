<x-layouts.app :title="'Categories'">
    <header class="flex items-center justify-between gap-4">
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Categories</h1>
        <a href="{{ route('admin.categories.create') }}" class="px-6 py-2 bg-primary text-on-primary rounded font-label-caps text-label-caps uppercase hover:bg-primary-fixed transition-colors">Add category</a>
    </header>

    @if (session('status') === 'category-deleted')
        <p class="text-body-sm text-primary bg-primary-container/10 border border-primary/20 rounded-lg px-4 py-3">Category deleted.</p>
    @endif

    <div class="bg-surface-container border border-outline-variant rounded-xl overflow-x-auto">
        <table class="w-full text-body-sm">
            <thead>
                <tr class="text-left text-label-caps font-label-caps text-on-surface-variant uppercase border-b border-outline-variant">
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Courses</th>
                    <th class="px-4 py-3">Order</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/50">
                @forelse ($categories as $category)
                    <tr>
                        <td class="px-4 py-3 text-on-background font-bold flex items-center gap-2">
                            @if ($category->icon)
                                <span class="material-symbols-outlined text-[18px] text-on-surface-variant">{{ $category->icon }}</span>
                            @endif
                            {{ $category->name }}
                        </td>
                        <td class="px-4 py-3 text-on-surface-variant">{{ $category->courses_count }}</td>
                        <td class="px-4 py-3 text-on-surface-variant">{{ $category->order }}</td>
                        <td class="px-4 py-3 space-x-3 whitespace-nowrap">
                            <a href="{{ route('admin.categories.edit', $category->slug) }}" class="text-label-caps font-label-caps text-primary uppercase hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $category->slug) }}" class="inline" onsubmit="return confirm('Delete this category? Courses and tracks using it are kept, just uncategorized.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-label-caps font-label-caps text-error uppercase hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-on-surface-variant">No categories yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $categories->links() }}
</x-layouts.app>
