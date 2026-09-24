<x-layouts.app :title="'Add cohort'">
    <a href="{{ route('admin.cohorts.index') }}" class="text-body-sm text-on-surface-variant hover:text-primary inline-flex items-center gap-1">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span> Cohorts
    </a>

    <header>
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Add cohort</h1>
        <p class="text-body-md text-on-surface-variant">Created as a draft — attach tracks and publish when ready.</p>
    </header>

    <form method="POST" action="{{ route('admin.cohorts.store') }}" class="bg-surface-container border border-outline-variant rounded-xl p-6">
        @include('admin.cohorts._form')
    </form>
</x-layouts.app>
