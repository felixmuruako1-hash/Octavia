<x-layouts.app :title="'Command Center'">
    <header class="space-y-2">
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Command Center</h1>
        <p class="text-body-md text-on-surface-variant">Overview of your mentorship metrics and active sessions.</p>
    </header>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-gutter">
        <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
            <div class="flex items-center justify-between mb-3">
                <span class="text-body-sm text-on-surface-variant">Active Students</span>
                <span class="material-symbols-outlined text-primary text-[20px]">group</span>
            </div>
            <p class="text-headline-lg font-headline-lg text-on-background">{{ $mentees->count() }}</p>
        </div>

        <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
            <div class="flex items-center justify-between mb-3">
                <span class="text-body-sm text-on-surface-variant">Avg Rating</span>
                <span class="material-symbols-outlined text-primary text-[20px]">star</span>
            </div>
            <p class="text-headline-lg font-headline-lg text-on-background">{{ $mentorProfile?->average_rating ? number_format($mentorProfile->average_rating, 1) : '—' }}</p>
            <p class="text-label-caps font-label-caps text-on-surface-variant uppercase mt-1">{{ $mentorProfile?->total_reviews ?? 0 }} reviews</p>
        </div>

        <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
            <div class="flex items-center justify-between mb-3">
                <span class="text-body-sm text-on-surface-variant">Pending Reviews</span>
                <span class="material-symbols-outlined text-primary text-[20px]">assignment_late</span>
            </div>
            <p class="text-headline-lg font-headline-lg text-on-background">{{ $pendingReviewCount }}</p>
        </div>

        <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
            <div class="flex items-center justify-between mb-3">
                <span class="text-body-sm text-on-surface-variant">Next Session</span>
                <span class="material-symbols-outlined text-primary text-[20px]">schedule</span>
            </div>
            @if ($upcomingSessions->isNotEmpty())
                <p class="text-headline-lg-mobile font-headline-lg-mobile text-on-background">{{ $upcomingSessions->first()->scheduled_at->diffForHumans(null, true) }}</p>
                <p class="text-label-caps font-label-caps text-on-surface-variant uppercase mt-1 truncate">{{ $upcomingSessions->first()->title ?? $upcomingSessions->first()->learner->name }}</p>
            @else
                <p class="text-headline-lg-mobile font-headline-lg-mobile text-on-surface-variant">None</p>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter items-start">
        <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background">Upcoming Sessions</h2>
                <a href="{{ route('mentorship.sessions.index') }}" class="text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined">arrow_forward</span></a>
            </div>

            <div class="space-y-3">
                @forelse ($upcomingSessions as $session)
                    <div class="bg-surface-container-high border border-outline-variant rounded-lg p-4">
                        <div class="flex items-start justify-between gap-2 mb-2">
                            <p class="font-bold text-on-background">{{ $session->title ?? 'Mentor session' }}</p>
                            @if ($session->scheduled_at->diffInMinutes(now()) <= 60)
                                <span class="shrink-0 bg-primary/10 text-primary text-label-caps font-label-caps uppercase px-2 py-1 rounded">Soon</span>
                            @endif
                        </div>
                        <p class="text-body-sm text-on-surface-variant mb-3">{{ $session->scheduled_at->format('g:i A') }} &middot; {{ $session->duration_minutes }} min</p>
                        <div class="flex items-center gap-2">
                            <x-avatar :user="$session->learner" size="w-6 h-6"/>
                            <span class="text-body-sm text-on-surface-variant">{{ $session->learner->name }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-body-sm text-on-surface-variant py-4 text-center">No sessions scheduled.</p>
                @endforelse
            </div>
        </div>

        <div class="lg:col-span-2 bg-surface-container border border-outline-variant rounded-xl p-6 overflow-x-auto">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background">Pending Submissions</h2>
                <a href="{{ route('assignments.review-queue') }}" class="text-label-caps font-label-caps text-primary uppercase hover:underline">View all</a>
            </div>

            <table class="w-full text-left border-collapse min-w-[560px]">
                <thead>
                    <tr class="text-label-caps font-label-caps text-on-surface-variant uppercase border-b border-outline-variant">
                        <th class="pb-3 font-normal">Student</th>
                        <th class="pb-3 font-normal">Assignment</th>
                        <th class="pb-3 font-normal">Submitted</th>
                        <th class="pb-3 font-normal"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pendingSubmissions as $submission)
                        <tr class="border-b border-outline-variant/50 last:border-b-0">
                            <td class="py-3">
                                <div class="flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-full bg-primary-container/20 text-primary text-label-caps font-label-caps flex items-center justify-center shrink-0">{{ collect(explode(' ', $submission->user->name))->map(fn ($p) => $p[0])->take(2)->implode('') }}</span>
                                    <span class="text-body-sm text-on-background">{{ $submission->user->name }}</span>
                                </div>
                            </td>
                            <td class="py-3">
                                <p class="text-body-sm text-on-background truncate max-w-[200px]">{{ $submission->assignment->title }}</p>
                                @if ($submission->submitted_at?->diffInHours(now()) >= 24)
                                    <span class="text-label-caps font-label-caps text-error uppercase">High Priority</span>
                                @endif
                            </td>
                            <td class="py-3 text-body-sm text-on-surface-variant">{{ $submission->submitted_at?->diffForHumans() }}</td>
                            <td class="py-3 text-right">
                                <a href="{{ route('assignments.review-queue') }}" class="inline-block bg-primary-container text-on-primary-container text-label-caps font-label-caps uppercase px-4 py-2 rounded hover:opacity-90 transition-opacity">Review</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-8 text-center text-body-sm text-on-surface-variant">Nothing pending review.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
        <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background mb-6">Active Student Progress</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
            @forelse ($menteeProgress as $progress)
                <div>
                    <div class="flex justify-between text-body-sm mb-2">
                        <span class="font-bold text-on-background">{{ $progress->user->name }} &middot; {{ $progress->course->title }}</span>
                        <span class="text-on-surface-variant">{{ (int) $progress->progress_percentage }}%</span>
                    </div>
                    <div class="w-full h-2 bg-surface-container-high rounded-full overflow-hidden">
                        <div class="h-full bg-primary rounded-full" style="width: {{ (int) $progress->progress_percentage }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-body-sm text-on-surface-variant">No active learner progress to show yet.</p>
            @endforelse
        </div>
    </div>
</x-layouts.app>
