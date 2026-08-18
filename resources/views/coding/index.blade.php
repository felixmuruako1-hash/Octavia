<x-layouts.app :title="'Coding Sandbox'">
    <header class="space-y-2">
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Coding Sandbox</h1>
        <p class="text-body-md text-on-surface-variant">Hands-on exercises from the courses you're enrolled in.</p>
    </header>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-gutter">
        @forelse ($exercises as $exercise)
            <a href="{{ route('coding.show', $exercise) }}" class="bg-surface-container border border-outline-variant rounded-xl p-6 space-y-3 hover:border-primary/50 transition-colors">
                <span class="inline-flex items-center px-2 py-1 bg-primary-container/10 border border-primary/20 rounded text-code-md font-code-md text-primary">{{ $exercise->language }}</span>
                <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background">{{ $exercise->title }}</h2>
                <p class="text-body-sm text-on-surface-variant line-clamp-2">{{ $exercise->description }}</p>
                <p class="text-label-caps font-label-caps text-on-surface-variant uppercase">{{ $exercise->course->title }}</p>
            </a>
        @empty
            <div class="col-span-full text-center py-16 text-on-surface-variant">
                No coding exercises available yet — enroll in a course to unlock them.
            </div>
        @endforelse
    </div>

    {{ $exercises->links() }}
</x-layouts.app>
