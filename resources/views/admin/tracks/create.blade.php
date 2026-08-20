<x-layouts.app :title="'Add track'">
    <a href="{{ route('admin.tracks.index') }}" class="text-body-sm text-on-surface-variant hover:text-primary inline-flex items-center gap-1">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span> Tracks
    </a>

    <header>
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Add track</h1>
        <p class="text-body-md text-on-surface-variant">Created as a draft — assign courses and publish when the track is ready for learners.</p>
    </header>

    <form method="POST" action="{{ route('admin.tracks.store') }}" enctype="multipart/form-data" class="bg-surface-container border border-outline-variant rounded-xl p-6">
        @include('admin.tracks._form')
    </form>
</x-layouts.app>
