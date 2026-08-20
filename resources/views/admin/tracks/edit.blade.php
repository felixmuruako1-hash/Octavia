<x-layouts.app :title="'Edit — '.$track->title">
    <a href="{{ route('admin.tracks.index') }}" class="text-body-sm text-on-surface-variant hover:text-primary inline-flex items-center gap-1">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span> Tracks
    </a>

    <header>
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">{{ $track->title }}</h1>
    </header>

    @if (session('status') === 'track-updated' || session('status') === 'track-created')
        <p class="text-body-sm text-primary bg-primary-container/10 border border-primary/20 rounded-lg px-4 py-3">Changes saved.</p>
    @endif

    <form method="POST" action="{{ route('admin.tracks.update', $track->slug) }}" enctype="multipart/form-data" class="bg-surface-container border border-outline-variant rounded-xl p-6">
        @include('admin.tracks._form')
    </form>
</x-layouts.app>
