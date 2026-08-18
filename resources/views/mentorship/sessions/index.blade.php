<x-layouts.app :title="'Sessions'">
    <header class="space-y-2">
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Mentor sessions</h1>
        <p class="text-body-md text-on-surface-variant">Upcoming and past 1:1s.</p>
    </header>

    <div class="space-y-4">
        @forelse ($sessions as $session)
            <div class="bg-surface-container border border-outline-variant rounded-xl p-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-surface-container-highest flex items-center justify-center border border-outline-variant">
                        <span class="material-symbols-outlined text-primary">
                            @if ($session->status->value === 'completed') check_circle
                            @elseif ($session->status->value === 'cancelled') cancel
                            @else calendar_month
                            @endif
                        </span>
                    </div>
                    <div>
                        <p class="font-bold text-on-background">{{ $session->title ?? 'Mentor session' }} — {{ auth()->user()->hasRole('mentor') ? $session->learner->name : $session->mentor->name }}</p>
                        <p class="text-body-sm text-on-surface-variant">{{ $session->scheduled_at->format('M j, Y \a\t g:i A') }} &middot; {{ $session->duration_minutes }} min &middot; {{ $session->status->label() }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    @if ($session->meeting_url && $session->status->value === 'scheduled')
                        <a href="{{ $session->meeting_url }}" target="_blank" class="text-label-caps font-label-caps text-primary uppercase hover:underline">Join</a>
                    @endif

                    @if (auth()->id() === $session->mentor_id && $session->status->value === 'scheduled')
                        <form method="POST" action="{{ route('mentorship.sessions.update', $session) }}">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="completed">
                            <button class="text-label-caps font-label-caps text-on-surface-variant uppercase hover:text-primary">Mark complete</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="text-center py-16 text-on-surface-variant">No sessions scheduled yet.</div>
        @endforelse
    </div>

    <div class="flex justify-center gap-4">
        @if ($sessions->previousCursor())
            <a href="{{ route('mentorship.sessions.index', ['cursor' => $sessions->previousCursor()->encode()]) }}" class="px-4 py-2 border border-outline-variant rounded font-label-caps text-label-caps uppercase text-on-surface-variant hover:border-primary transition-colors">Previous</a>
        @endif
        @if ($sessions->nextCursor())
            <a href="{{ route('mentorship.sessions.index', ['cursor' => $sessions->nextCursor()->encode()]) }}" class="px-4 py-2 border border-outline-variant rounded font-label-caps text-label-caps uppercase text-on-surface-variant hover:border-primary transition-colors">Next</a>
        @endif
    </div>
</x-layouts.app>
