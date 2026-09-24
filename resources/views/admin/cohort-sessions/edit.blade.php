<x-layouts.app :title="'Edit session — '.$cohort->title">
    <a href="{{ route('admin.cohort-sessions.index', $cohort->slug) }}" class="text-body-sm text-on-surface-variant hover:text-primary inline-flex items-center gap-1">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span> Sessions
    </a>

    <header>
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Week {{ $session->week_number }} · {{ $session->title }}</h1>
    </header>

    @if (session('status'))
        <p class="text-body-sm text-primary bg-primary-container/10 border border-primary/20 rounded-lg px-4 py-3">Saved.</p>
    @endif

    <form method="POST" action="{{ route('admin.cohort-sessions.update', [$cohort->slug, $session->ulid]) }}" class="bg-surface-container border border-outline-variant rounded-xl p-6">
        @include('admin.cohort-sessions._form')
    </form>

    <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
        <h2 class="text-body-md font-bold text-on-background mb-1">Recording</h2>
        <p class="text-body-sm text-on-surface-variant mb-4">Attaching a recording marks this session completed and emails every enrolled student in this track.</p>

        @if ($session->recording_url)
            <p class="text-body-sm text-on-background mb-4">Current: <a href="{{ $session->recording_url }}" target="_blank" rel="noopener" class="text-primary hover:underline">{{ $session->recording_url }}</a></p>
        @endif

        <form method="POST" action="{{ route('admin.cohort-sessions.recording.attach', [$cohort->slug, $session->ulid]) }}" class="flex gap-4 items-end">
            @csrf
            <div class="flex-1">
                <x-label for="recording_url" value="Recording URL" />
                <x-input id="recording_url" type="url" name="recording_url" placeholder="https://..." required />
                @error('recording_url')
                    <p class="text-body-sm text-error mt-1">{{ $message }}</p>
                @enderror
            </div>
            <x-primary-button class="w-auto px-6">Attach &amp; notify</x-primary-button>
        </form>
    </div>
</x-layouts.app>
