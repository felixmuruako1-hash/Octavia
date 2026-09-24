<x-layouts.app :title="'Edit — '.$cohort->title">
    <a href="{{ route('admin.cohorts.index') }}" class="text-body-sm text-on-surface-variant hover:text-primary inline-flex items-center gap-1">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span> Cohorts
    </a>

    <header class="flex items-center justify-between gap-4">
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">{{ $cohort->title }}</h1>
        <a href="{{ route('admin.cohort-sessions.index', $cohort->slug) }}" class="px-6 py-2 border border-outline-variant text-on-background rounded font-label-caps text-label-caps uppercase hover:bg-surface-container-highest transition-colors">Manage sessions</a>
    </header>

    @if (session('status'))
        <p class="text-body-sm text-primary bg-primary-container/10 border border-primary/20 rounded-lg px-4 py-3">Changes saved.</p>
    @endif

    <form method="POST" action="{{ route('admin.cohorts.update', $cohort->slug) }}" class="bg-surface-container border border-outline-variant rounded-xl p-6">
        @include('admin.cohorts._form')
    </form>

    <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
        <h2 class="text-body-md font-bold text-on-background mb-1">Tracks in this cohort</h2>
        <p class="text-body-sm text-on-surface-variant mb-4">Each track is priced separately — that price is what unlocks weeks 3-6 for a student on that track.</p>

        <div class="border border-outline-variant rounded-lg divide-y divide-outline-variant/50 mb-6">
            @forelse ($cohort->courses as $course)
                <div class="flex items-center gap-4 px-4 py-3">
                    <span class="flex-1 text-body-sm text-on-background">{{ $course->title }}</span>
                    <span class="text-code-md font-code-md text-on-surface-variant">₦{{ number_format($course->pivot->price_cents / 100) }}</span>
                    <form method="POST" action="{{ route('admin.cohorts.courses.detach', [$cohort->slug, $course->slug]) }}" onsubmit="return confirm('Remove this track from the cohort?');">
                        @csrf
                        @method('DELETE')
                        <button class="text-label-caps font-label-caps text-error uppercase hover:underline">Remove</button>
                    </form>
                </div>
            @empty
                <p class="px-4 py-3 text-body-sm text-on-surface-variant">No tracks attached yet.</p>
            @endforelse
        </div>

        @if ($availableCourses->isNotEmpty())
            <form method="POST" action="{{ route('admin.cohorts.courses.attach', $cohort->slug) }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                @csrf
                <div class="md:col-span-2">
                    <x-label for="course_id" value="Add track" />
                    <select id="course_id" name="course_id" required class="w-full bg-surface-container-lowest border border-outline-variant rounded px-4 py-3 text-body-md text-on-background focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-colors">
                        @foreach ($availableCourses as $course)
                            <option value="{{ $course->id }}">{{ $course->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-label for="price_cents" value="Price (₦)" />
                    <x-input id="price_cents" type="number" min="0" step="100" name="price_cents" required placeholder="e.g. 4500000 kobo" />
                </div>
                <x-primary-button class="w-auto px-6">Attach</x-primary-button>
            </form>
        @endif
    </div>
</x-layouts.app>
