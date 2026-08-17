<x-layouts.app :title="'Dashboard'">
    <header class="space-y-2">
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">
            {{ now()->hour < 12 ? 'Good morning' : (now()->hour < 18 ? 'Good afternoon' : 'Good evening') }}, {{ explode(' ', auth()->user()->name)[0] }}.
        </h1>
        <p class="text-body-md text-on-surface-variant">Here's what's next on your learning path.</p>
    </header>

    <div class="bg-surface-container border border-outline-variant rounded-xl p-8 text-center space-y-3">
        <span class="material-symbols-outlined text-primary text-4xl">rocket_launch</span>
        <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background">Your learning journey starts here</h2>
        <p class="text-body-sm text-on-surface-variant max-w-md mx-auto">
            Course enrollment, progress tracking, assignments, and mentor matching light up here as those modules come online.
        </p>
    </div>
</x-layouts.app>
