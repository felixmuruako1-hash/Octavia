<x-layouts.app :title="'Dashboard'">
    <header class="space-y-2">
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Welcome back, {{ explode(' ', auth()->user()->name)[0] }}.</h1>
        <p class="text-body-md text-on-surface-variant">Your learners and review queue will surface here.</p>
    </header>

    <div class="bg-surface-container border border-outline-variant rounded-xl p-8 text-center space-y-3">
        <span class="material-symbols-outlined text-primary text-4xl">psychology</span>
        <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background">Mentor console coming online</h2>
        <p class="text-body-sm text-on-surface-variant max-w-md mx-auto">
            Assigned learners, pending assignment reviews, and upcoming sessions will appear here once Mentorship is built.
        </p>
    </div>
</x-layouts.app>
