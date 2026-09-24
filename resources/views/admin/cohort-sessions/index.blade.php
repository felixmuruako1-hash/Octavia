<x-layouts.app :title="'Sessions — '.$cohort->title">
    <a href="{{ route('admin.cohorts.edit', $cohort->slug) }}" class="text-body-sm text-on-surface-variant hover:text-primary inline-flex items-center gap-1">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span> {{ $cohort->title }}
    </a>

    <header class="flex items-center justify-between gap-4">
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Live classes</h1>
        <a href="{{ route('admin.cohort-sessions.create', $cohort->slug) }}" class="px-6 py-2 bg-primary text-on-primary rounded font-label-caps text-label-caps uppercase hover:bg-primary-fixed transition-colors">Schedule session</a>
    </header>

    @if (session('status'))
        <p class="text-body-sm text-primary bg-primary-container/10 border border-primary/20 rounded-lg px-4 py-3">Saved.</p>
    @endif

    <div class="bg-surface-container border border-outline-variant rounded-xl overflow-x-auto">
        <table class="w-full text-body-sm">
            <thead>
                <tr class="text-left text-label-caps font-label-caps text-on-surface-variant uppercase border-b border-outline-variant">
                    <th class="px-4 py-3">Week</th>
                    <th class="px-4 py-3">Track</th>
                    <th class="px-4 py-3">Title</th>
                    <th class="px-4 py-3">Scheduled</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/50">
                @foreach ($sessions as $session)
                    <tr>
                        <td class="px-4 py-3 text-on-background font-bold">{{ $session->week_number }}</td>
                        <td class="px-4 py-3 text-on-surface-variant">{{ $session->course->title }}</td>
                        <td class="px-4 py-3 text-on-background">{{ $session->title }}</td>
                        <td class="px-4 py-3 text-on-surface-variant">{{ $session->scheduled_at->format('M j, Y g:i A') }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded text-code-md font-code-md bg-surface-variant text-on-surface-variant">{{ $session->status->label() }}</span>
                        </td>
                        <td class="px-4 py-3 space-x-3 whitespace-nowrap">
                            <a href="{{ route('admin.cohort-sessions.edit', [$cohort->slug, $session->ulid]) }}" class="text-label-caps font-label-caps text-primary uppercase hover:underline">Edit</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layouts.app>
