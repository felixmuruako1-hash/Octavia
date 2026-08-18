<x-layouts.app :title="'Mentorship'">
    <header class="space-y-2">
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Mentorship</h1>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter">
        <section class="bg-surface-container border border-outline-variant rounded-xl p-6 space-y-3">
            <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background">Mentors</h2>
            @foreach ($mentors as $profile)
                <div class="flex items-center justify-between text-body-sm">
                    <span class="text-on-background">{{ $profile->user->name }}</span>
                    <span class="text-on-surface-variant">{{ number_format($profile->average_rating, 1) }} ★ ({{ $profile->total_reviews }})</span>
                </div>
            @endforeach
        </section>

        <section class="bg-surface-container border border-outline-variant rounded-xl p-6 space-y-3">
            <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background">Active assignments</h2>
            @foreach ($assignments as $assignment)
                <div class="flex items-center justify-between text-body-sm">
                    <span class="text-on-background">{{ $assignment->learner->name }}</span>
                    <span class="text-on-surface-variant">→ {{ $assignment->mentor->name }}</span>
                </div>
            @endforeach
            {{ $assignments->links() }}
        </section>
    </div>
</x-layouts.app>
