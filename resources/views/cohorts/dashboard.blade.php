<x-layouts.app :title="$cohort->title">
    <header class="space-y-2">
        <span class="font-label-caps text-label-caps text-primary uppercase tracking-wider">{{ $cohort->title }}</span>
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">{{ $enrollment->course->title }}</h1>
    </header>

    @if (session('status') === 'cohort-enrolled')
        <p class="text-body-sm text-primary bg-primary-container/10 border border-primary/20 rounded-lg px-4 py-3">You're in! Weeks 1 &amp; 2 are open — dive in below.</p>
    @endif

    @unless ($enrollment->hasAccess())
        <div class="bg-surface-variant/50 border border-outline-variant rounded-xl p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h3 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background mb-1">Unlock weeks 3-6</h3>
                <p class="text-body-sm text-on-surface-variant">Continue the rest of {{ $enrollment->course->title }}, plus your certificate, CV/resume coaching, and internship-referral eligibility.</p>
            </div>
            <form method="POST" action="{{ route('cohorts.purchase', $enrollment) }}">
                @csrf
                <button class="px-6 py-3 bg-primary text-on-primary rounded font-label-caps text-label-caps uppercase hover:bg-primary-fixed transition-colors whitespace-nowrap">
                    Unlock for {{ $enrollment->formattedPrice() }}
                </button>
            </form>
        </div>
    @endunless

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
        <div class="lg:col-span-8 space-y-gutter">
            <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background">Your progress</h3>
                    @if ($courseProgress)
                        <span class="inline-flex items-center px-2 py-1 bg-surface-variant rounded text-code-md font-code-md text-on-surface-variant">
                            {{ $courseProgress->completed_lessons }} / {{ $courseProgress->total_lessons }} lessons
                        </span>
                    @endif
                </div>

                @if ($courseProgress)
                    <div class="space-y-2 mb-6">
                        <div class="flex justify-between text-body-sm text-on-surface-variant">
                            <span>Progress</span>
                            <span>{{ $courseProgress->progress_percentage }}%</span>
                        </div>
                        <div class="w-full bg-surface-container-highest rounded-full h-2 overflow-hidden border border-outline-variant/50">
                            <div class="bg-primary h-full rounded-full" style="width: {{ $courseProgress->progress_percentage }}%"></div>
                        </div>
                    </div>
                @endif

                <a href="{{ route('courses.show', $enrollment->course->slug) }}" class="inline-flex items-center gap-2 px-6 py-3 bg-primary text-on-primary rounded font-label-caps text-label-caps uppercase hover:bg-primary-fixed transition-colors">
                    <span class="material-symbols-outlined text-[18px]">play_arrow</span>
                    Continue learning
                </a>
            </div>

            <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
                <h3 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background mb-4">Live classes</h3>

                @if ($upcomingSessions->isNotEmpty())
                    <div class="space-y-3 mb-6">
                        @foreach ($upcomingSessions as $session)
                            <div class="flex items-center justify-between px-4 py-3 rounded-lg border border-outline-variant/50">
                                <div>
                                    <span class="block text-body-sm font-bold text-on-background">Week {{ $session->week_number }} · {{ $session->title }}</span>
                                    <span class="block text-body-sm text-on-surface-variant">{{ $session->scheduled_at->format('D, j M · g:i A') }}</span>
                                </div>
                                @if ($session->meeting_url)
                                    <a href="{{ $session->meeting_url }}" target="_blank" rel="noopener" class="text-label-caps font-label-caps text-primary uppercase hover:underline whitespace-nowrap">Join</a>
                                @else
                                    <span class="text-label-caps font-label-caps text-on-surface-variant uppercase whitespace-nowrap">Link soon</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

                @if ($pastSessions->where('recording_url', '!=', null)->isNotEmpty())
                    <h4 class="text-label-caps font-label-caps text-on-surface-variant uppercase tracking-wider mb-3">Recordings</h4>
                    <div class="space-y-3">
                        @foreach ($pastSessions->where('recording_url', '!=', null) as $session)
                            <div class="flex items-center justify-between px-4 py-3 rounded-lg border border-outline-variant/50">
                                <span class="text-body-sm text-on-background">Week {{ $session->week_number }} · {{ $session->title }}</span>
                                <a href="{{ $session->recording_url }}" target="_blank" rel="noopener" class="text-label-caps font-label-caps text-primary uppercase hover:underline whitespace-nowrap">Watch</a>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if ($upcomingSessions->isEmpty() && $pastSessions->isEmpty())
                    <p class="text-body-sm text-on-surface-variant">No live classes scheduled yet — check back soon.</p>
                @endif
            </div>
        </div>

        <div class="lg:col-span-4 space-y-gutter">
            <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
                <h3 class="text-body-md font-body-md font-bold text-on-surface-variant uppercase tracking-wider mb-4">Status</h3>
                <span class="inline-flex items-center px-3 py-1.5 rounded font-label-caps text-label-caps uppercase {{ $enrollment->hasAccess() ? 'bg-primary-container text-on-primary-container' : 'bg-surface-variant text-on-surface-variant' }}">
                    {{ $enrollment->hasAccess() ? 'Paid — weeks 3-6 open' : 'Free trial — weeks 1-2' }}
                </span>

                @if ($enrollment->referral_eligible)
                    <p class="text-body-sm text-primary mt-4">🌟 You've been flagged for internship referral.</p>
                @endif
            </div>

            <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
                <h3 class="text-body-md font-body-md font-bold text-on-surface-variant uppercase tracking-wider mb-4">Certificate</h3>
                @if ($certificate)
                    <a href="{{ route('certificates.download', $certificate) }}" class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-surface-container-highest border border-outline-variant rounded font-label-caps text-label-caps text-on-background uppercase hover:border-primary transition-colors">
                        <span class="material-symbols-outlined text-[18px]">workspace_premium</span>
                        Download certificate
                    </a>
                @else
                    <p class="text-body-sm text-on-surface-variant">Complete {{ $enrollment->course->title }} to earn your certificate.</p>
                @endif
            </div>

            <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
                <h3 class="text-body-md font-body-md font-bold text-on-surface-variant uppercase tracking-wider mb-4">Career toolkit</h3>
                <p class="text-body-sm text-on-surface-variant mb-4">CV/resume coaching and gig-hunting tips, unlocked once you're on the paid tier.</p>
                <a href="{{ route('courses.index') }}" class="text-label-caps font-label-caps text-primary uppercase hover:underline">View my courses</a>
            </div>
        </div>
    </div>
</x-layouts.app>
