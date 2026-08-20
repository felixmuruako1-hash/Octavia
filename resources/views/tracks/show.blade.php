<x-layouts.app :title="$track->title">
    <a href="{{ route('tracks.index') }}" class="text-body-sm text-on-surface-variant hover:text-primary inline-flex items-center gap-1">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span> Tracks
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
        <div class="lg:col-span-8 space-y-gutter">
            <header class="space-y-3">
                @if ($track->category)
                    <span class="text-label-caps font-label-caps text-primary uppercase tracking-wider">{{ $track->category->name }}</span>
                @endif
                <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">{{ $track->title }}</h1>
                <p class="text-body-md text-on-surface-variant">{{ $track->description }}</p>
            </header>

            <div class="bg-surface-container border border-outline-variant rounded-xl p-6 space-y-4">
                <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background">Courses in this track</h2>

                @forelse ($track->courses as $index => $course)
                    <a href="{{ route('courses.show', $course->slug) }}" class="flex items-center gap-4 p-4 rounded-lg border border-outline-variant/50 hover:border-primary/50 transition-colors">
                        <span class="shrink-0 w-8 h-8 rounded-full bg-surface-container-highest flex items-center justify-center text-label-caps font-label-caps text-on-surface-variant">{{ $index + 1 }}</span>
                        <div class="flex-1 min-w-0">
                            <p class="font-bold text-on-background truncate">{{ $course->title }}</p>
                            <p class="text-body-sm text-on-surface-variant line-clamp-1">{{ $course->subtitle ?? $course->description }}</p>
                        </div>
                        <div class="shrink-0 text-right">
                            @if ($enrolledCourseIds->contains($course->id))
                                <span class="text-label-caps font-label-caps text-primary uppercase">Enrolled</span>
                            @else
                                <span class="text-body-sm text-on-surface-variant">{{ $course->formattedPrice() }}</span>
                            @endif
                        </div>
                    </a>
                @empty
                    <p class="text-body-sm text-on-surface-variant py-4 text-center">No courses have been added to this track yet.</p>
                @endforelse
            </div>
        </div>

        <div class="lg:col-span-4">
            <div class="bg-surface-container border border-outline-variant rounded-xl p-6 space-y-4 sticky top-24">
                <div class="flex items-center justify-between text-body-sm">
                    <span class="text-on-surface-variant">Courses</span>
                    <span class="text-on-background font-bold">{{ $track->courses->count() }}</span>
                </div>
                <div class="flex items-center justify-between text-body-sm">
                    <span class="text-on-surface-variant">Your progress</span>
                    <span class="text-on-background font-bold">{{ $track->courses->count() ? $enrolledCourseIds->count().' / '.$track->courses->count() : '—' }}</span>
                </div>

                @if ($hasActiveSubscription)
                    <div class="pt-4 border-t border-outline-variant flex items-center gap-2 text-body-sm text-primary">
                        <span class="material-symbols-outlined text-[18px]">workspace_premium</span>
                        Included in your membership
                    </div>
                @else
                    <div class="pt-4 border-t border-outline-variant space-y-3">
                        <p class="text-body-sm text-on-surface-variant">Subscribe to unlock every course in this track — and every other course not explicitly excluded — and start building toward this competency.</p>
                        <a href="{{ route('subscriptions.index') }}" class="w-full block text-center px-6 py-3 bg-primary text-on-primary rounded font-label-caps text-label-caps uppercase hover:bg-primary-fixed transition-colors">Subscribe</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layouts.app>
