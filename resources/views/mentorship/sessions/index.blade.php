<x-layouts.app :title="'Session Schedule'">
    <header class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div class="space-y-2">
            <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Session Schedule</h1>
            <p class="text-body-md text-on-surface-variant">Manage your upcoming mentorship sessions{{ $mentorMetrics ? ' and availability' : '' }}.</p>
        </div>

        <div class="inline-flex bg-surface-container border border-outline-variant rounded-lg p-1">
            <a href="{{ route('mentorship.sessions.index', ['view' => 'upcoming']) }}" class="flex items-center gap-2 px-4 py-2 rounded text-label-caps font-label-caps uppercase transition-colors {{ $view === 'upcoming' ? 'bg-surface-container-high text-on-background' : 'text-on-surface-variant hover:text-primary' }}">
                <span class="material-symbols-outlined text-[16px]">calendar_view_week</span> Upcoming
            </a>
            <a href="{{ route('mentorship.sessions.index', ['view' => 'past']) }}" class="flex items-center gap-2 px-4 py-2 rounded text-label-caps font-label-caps uppercase transition-colors {{ $view === 'past' ? 'bg-surface-container-high text-on-background' : 'text-on-surface-variant hover:text-primary' }}">
                <span class="material-symbols-outlined text-[16px]">history</span> Past Sessions
            </a>
        </div>
    </header>

    <div class="grid grid-cols-1 {{ $mentorMetrics ? 'lg:grid-cols-3' : '' }} gap-gutter items-start">
        <div class="{{ $mentorMetrics ? 'lg:col-span-2' : '' }} space-y-6">
            @php $grouped = $sessions->getCollection()->groupBy(fn ($s) => $s->scheduled_at->toDateString()); @endphp

            @forelse ($grouped as $date => $daySessions)
                @php
                    $carbonDate = \Illuminate\Support\Carbon::parse($date);
                    $label = $carbonDate->isToday() ? 'Today, '.$carbonDate->format('M j') : ($carbonDate->isTomorrow() ? 'Tomorrow, '.$carbonDate->format('M j') : $carbonDate->format('l, M j'));
                @endphp
                <div>
                    <p class="text-label-caps font-label-caps text-on-surface-variant uppercase tracking-wider border-b border-outline-variant pb-2 mb-4">{{ $label }}</p>

                    <div class="space-y-4">
                        @foreach ($daySessions as $session)
                            @php $counterpart = auth()->user()->hasRole('mentor') ? $session->learner : $session->mentor; @endphp
                            <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
                                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 mb-3">
                                    <div class="flex items-center gap-3">
                                        <x-avatar :user="$counterpart" size="w-11 h-11"/>
                                        <div>
                                            <p class="font-bold text-on-background">{{ $counterpart->name }}</p>
                                            @if ($session->title)
                                                <span class="inline-block mt-1 bg-surface-container-high text-on-surface-variant text-label-caps font-label-caps px-2 py-0.5 rounded">{{ $session->title }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="text-left sm:text-right shrink-0">
                                        <p class="flex items-center gap-1.5 text-body-sm text-on-background font-medium sm:justify-end">
                                            <span class="material-symbols-outlined text-[16px] text-primary">schedule</span>
                                            {{ $session->scheduled_at->format('g:i A') }} &ndash; {{ $session->scheduled_at->copy()->addMinutes($session->duration_minutes)->format('g:i A') }}
                                        </p>
                                        <p class="text-body-sm text-on-surface-variant mt-1">{{ $session->meeting_url ? 'Remote' : 'TBD' }} &middot; {{ $session->duration_minutes }} min</p>
                                    </div>
                                </div>

                                @if ($session->notes)
                                    <p class="text-body-sm text-on-surface-variant border-t border-outline-variant/50 pt-3 mb-3"><span class="font-bold text-on-background">Notes:</span> {{ $session->notes }}</p>
                                @endif

                                <div class="flex items-center justify-end gap-3 pt-1">
                                    @if ($view === 'past')
                                        <span class="text-label-caps font-label-caps uppercase {{ $session->status->value === 'completed' ? 'text-primary' : 'text-on-surface-variant' }}">{{ $session->status->label() }}</span>
                                    @else
                                        <a href="{{ route('messages.start', $counterpart) }}" class="border border-outline-variant text-on-surface text-label-caps font-label-caps uppercase px-4 py-2 rounded hover:border-primary hover:text-primary transition-colors">Message</a>

                                        @if (auth()->id() === $session->mentor_id)
                                            <form method="POST" action="{{ route('mentorship.sessions.update', $session) }}">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="completed">
                                                <button class="border border-outline-variant text-on-surface text-label-caps font-label-caps uppercase px-4 py-2 rounded hover:border-primary hover:text-primary transition-colors">Mark Complete</button>
                                            </form>
                                        @endif

                                        @if ($session->meeting_url)
                                            <a href="{{ $session->meeting_url }}" target="_blank" class="flex items-center gap-2 bg-primary text-on-primary text-label-caps font-label-caps uppercase px-4 py-2 rounded glow-btn">
                                                <span class="material-symbols-outlined text-[16px]">videocam</span> Join Session
                                            </a>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="bg-surface-container border border-outline-variant rounded-xl text-center py-16 text-on-surface-variant">
                    {{ $view === 'past' ? 'No past sessions yet.' : 'No sessions scheduled yet.' }}
                </div>
            @endforelse

            <div class="flex justify-center gap-4">
                @if ($sessions->previousCursor())
                    <a href="{{ route('mentorship.sessions.index', ['cursor' => $sessions->previousCursor()->encode(), 'view' => $view]) }}" class="px-4 py-2 border border-outline-variant rounded font-label-caps text-label-caps uppercase text-on-surface-variant hover:border-primary transition-colors">Previous</a>
                @endif
                @if ($sessions->nextCursor())
                    <a href="{{ route('mentorship.sessions.index', ['cursor' => $sessions->nextCursor()->encode(), 'view' => $view]) }}" class="px-4 py-2 border border-outline-variant rounded font-label-caps text-label-caps uppercase text-on-surface-variant hover:border-primary transition-colors">Next</a>
                @endif
            </div>
        </div>

        @if ($mentorMetrics)
            <div class="space-y-6">
                <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="material-symbols-outlined text-primary text-[20px]">event_available</span>
                        <h3 class="text-body-md font-bold text-on-background">Availability</h3>
                    </div>
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-body-sm text-on-background">Accepting New Requests</p>
                            <p class="text-label-caps font-label-caps text-on-surface-variant uppercase">Set from your mentor profile</p>
                        </div>
                        <span class="shrink-0 text-label-caps font-label-caps uppercase px-3 py-1 rounded-full {{ $mentorMetrics['profile']?->accepting_learners ? 'bg-primary/10 text-primary' : 'bg-surface-container-high text-on-surface-variant' }}">
                            {{ $mentorMetrics['profile']?->accepting_learners ? 'Open' : 'Closed' }}
                        </span>
                    </div>
                </div>

                <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="material-symbols-outlined text-primary text-[20px]">insights</span>
                        <h3 class="text-body-md font-bold text-on-background">Session Metrics</h3>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-surface-container-high rounded-lg p-4">
                            <p class="text-headline-lg font-headline-lg text-on-background">{{ $mentorMetrics['sessionsThisMonth'] }}</p>
                            <p class="text-label-caps font-label-caps text-on-surface-variant uppercase mt-1">Sessions this month</p>
                        </div>
                        <div class="bg-surface-container-high rounded-lg p-4">
                            <p class="text-headline-lg font-headline-lg text-on-background">{{ $mentorMetrics['profile']?->average_rating ? number_format($mentorMetrics['profile']->average_rating, 1) : '—' }}</p>
                            <p class="text-label-caps font-label-caps text-on-surface-variant uppercase mt-1 flex items-center gap-1"><span class="material-symbols-outlined text-[14px] text-primary">star</span> Rating</p>
                        </div>
                    </div>

                    @if ($mentorMetrics['recentReview'])
                        <blockquote class="mt-4 pt-4 border-t border-outline-variant text-body-sm text-on-surface-variant italic">
                            &ldquo;{{ $mentorMetrics['recentReview']->comment }}&rdquo;
                            <footer class="mt-2 text-label-caps font-label-caps text-on-surface-variant not-italic uppercase">&mdash; {{ $mentorMetrics['recentReview']->learner->name }}</footer>
                        </blockquote>
                    @endif
                </div>
            </div>
        @endif
    </div>
</x-layouts.app>
