<x-layouts.app :title="'Tracks'">
    <header class="space-y-2">
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Tracks</h1>
        <p class="text-body-md text-on-surface-variant">Structured paths built from focused micro-courses, taking you from fundamentals to demonstrated professional competence.</p>
    </header>

    <form method="GET" class="flex gap-3">
        <x-input type="search" name="search" value="{{ $search }}" placeholder="Search tracks by title..." class="flex-1" />
        <button class="px-6 py-2 bg-primary text-on-primary rounded font-label-caps text-label-caps uppercase hover:bg-primary-fixed transition-colors">Search</button>
        @if ($search)
            <a href="{{ route('tracks.index') }}" class="px-6 py-2 border border-outline-variant rounded font-label-caps text-label-caps uppercase text-on-surface-variant hover:border-primary transition-colors">Clear</a>
        @endif
    </form>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-gutter">
        @forelse ($tracks as $track)
            <a href="{{ route('tracks.show', $track->slug) }}" class="bg-surface-container border border-outline-variant rounded-xl overflow-hidden hover:border-primary/50 transition-colors group flex flex-col">
                <div class="h-40 bg-surface-container-high flex items-center justify-center relative overflow-hidden">
                    @if ($track->thumbnail_path)
                        <img src="{{ asset('storage/'.$track->thumbnail_path) }}" alt="{{ $track->title }}" class="w-full h-full object-cover">
                    @else
                        <span class="material-symbols-outlined text-primary text-5xl opacity-40">route</span>
                    @endif
                </div>
                <div class="p-6 flex flex-col gap-3 flex-1">
                    @if ($track->category)
                        <span class="text-label-caps font-label-caps text-primary uppercase tracking-wider">{{ $track->category->name }}</span>
                    @endif
                    <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background group-hover:text-primary transition-colors">{{ $track->title }}</h2>
                    <p class="text-body-sm text-on-surface-variant line-clamp-2 flex-1">{{ $track->description }}</p>
                    <div class="flex items-center gap-1 pt-3 border-t border-outline-variant/50 text-body-sm text-on-surface-variant">
                        <span class="material-symbols-outlined text-[16px]">menu_book</span>
                        {{ $track->courses_count }} course{{ $track->courses_count === 1 ? '' : 's' }}
                    </div>
                </div>
            </a>
        @empty
            <div class="col-span-full text-center py-16 text-on-surface-variant">
                {{ $search ? "No tracks match \"{$search}\"." : 'No tracks published yet.' }}
            </div>
        @endforelse
    </div>

    <div class="flex justify-center gap-4 pt-2">
        @if ($tracks->previousCursor())
            <a href="{{ route('tracks.index', ['cursor' => $tracks->previousCursor()->encode()] + request()->only('search')) }}" class="px-4 py-2 border border-outline-variant rounded font-label-caps text-label-caps uppercase text-on-surface-variant hover:border-primary transition-colors">Previous</a>
        @endif
        @if ($tracks->nextCursor())
            <a href="{{ route('tracks.index', ['cursor' => $tracks->nextCursor()->encode()] + request()->only('search')) }}" class="px-4 py-2 border border-outline-variant rounded font-label-caps text-label-caps uppercase text-on-surface-variant hover:border-primary transition-colors">Next</a>
        @endif
    </div>
</x-layouts.app>
