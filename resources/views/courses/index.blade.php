<x-layouts.app :title="'Courses'">
    <header class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div class="space-y-2">
            <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Courses</h1>
            <p class="text-body-md text-on-surface-variant">Structured courses to take you from fundamentals to production.</p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('courses.index') }}" class="px-4 py-2 rounded font-label-caps text-label-caps uppercase transition-colors {{ request('category') ? 'text-on-surface-variant hover:text-primary' : 'bg-primary text-on-primary' }}">All</a>
            @foreach ($categories as $category)
                <a href="{{ route('courses.index', ['category' => $category->slug]) }}" class="px-4 py-2 rounded font-label-caps text-label-caps uppercase transition-colors {{ request('category') === $category->slug ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:text-primary' }}">{{ $category->name }}</a>
            @endforeach
        </div>
    </header>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-gutter">
        @forelse ($courses as $course)
            <a href="{{ route('courses.show', $course->slug) }}" class="bg-surface-container border border-outline-variant rounded-xl overflow-hidden hover:border-primary/50 transition-colors group flex flex-col">
                <div class="h-40 bg-surface-container-high flex items-center justify-center relative overflow-hidden">
                    @if ($course->thumbnail_path)
                        <img src="{{ asset('storage/'.$course->thumbnail_path) }}" alt="{{ $course->title }}" class="w-full h-full object-cover">
                    @else
                        <span class="material-symbols-outlined text-primary text-5xl opacity-40">menu_book</span>
                    @endif
                    <span class="absolute top-3 right-3 bg-surface/90 border border-outline-variant text-label-caps font-label-caps text-on-surface-variant uppercase px-2 py-1 rounded">{{ $course->level->label() }}</span>
                </div>
                <div class="p-6 flex flex-col gap-3 flex-1">
                    @if ($course->category)
                        <span class="text-label-caps font-label-caps text-primary uppercase tracking-wider">{{ $course->category->name }}</span>
                    @endif
                    <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background group-hover:text-primary transition-colors">{{ $course->title }}</h2>
                    <p class="text-body-sm text-on-surface-variant line-clamp-2 flex-1">{{ $course->subtitle ?? $course->description }}</p>
                    <div class="flex items-center justify-between pt-3 border-t border-outline-variant/50 text-body-sm text-on-surface-variant">
                        <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">group</span>{{ $course->enrollments_count }}</span>
                        <span>{{ $course->is_free ? 'Free' : '$'.number_format($course->price_cents / 100, 2) }}</span>
                    </div>
                </div>
            </a>
        @empty
            <div class="col-span-full text-center py-16 text-on-surface-variant">
                No courses published yet.
            </div>
        @endforelse
    </div>

    <div class="flex justify-center gap-4">
        @if ($courses->previousCursor())
            <a href="{{ route('courses.index', ['cursor' => $courses->previousCursor()->encode()] + request()->only('category')) }}" class="px-4 py-2 border border-outline-variant rounded font-label-caps text-label-caps uppercase text-on-surface-variant hover:border-primary transition-colors">Previous</a>
        @endif
        @if ($courses->nextCursor())
            <a href="{{ route('courses.index', ['cursor' => $courses->nextCursor()->encode()] + request()->only('category')) }}" class="px-4 py-2 border border-outline-variant rounded font-label-caps text-label-caps uppercase text-on-surface-variant hover:border-primary transition-colors">Next</a>
        @endif
    </div>
</x-layouts.app>
