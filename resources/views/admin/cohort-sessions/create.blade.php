<x-layouts.app :title="'Schedule session — '.$cohort->title">
    <a href="{{ route('admin.cohort-sessions.index', $cohort->slug) }}" class="text-body-sm text-on-surface-variant hover:text-primary inline-flex items-center gap-1">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span> Sessions
    </a>

    <header>
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Schedule a live class</h1>
    </header>

    <form method="POST" action="{{ route('admin.cohort-sessions.store', $cohort->slug) }}" class="bg-surface-container border border-outline-variant rounded-xl p-6">
        @include('admin.cohort-sessions._form')
    </form>
</x-layouts.app>
