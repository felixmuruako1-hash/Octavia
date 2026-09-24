<x-layouts.app :title="'Dashboard'">
    <header class="space-y-2">
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">
            {{ now()->hour < 12 ? 'Good morning' : (now()->hour < 18 ? 'Good afternoon' : 'Good evening') }}, {{ explode(' ', auth()->user()->name)[0] }}.
        </h1>
        <p class="text-body-md text-on-surface-variant">Here's what's next on your learning path.</p>
    </header>

    @foreach ($pendingPayments as $payment)
        <div class="bg-surface-variant/50 border border-outline-variant rounded-xl p-4 flex items-center gap-3">
            <span class="material-symbols-outlined text-primary animate-pulse">hourglass_top</span>
            <p class="text-body-sm text-on-background">
                Confirming a payment of {{ $payment->currency === 'NGN' ? '₦' : $payment->currency.' ' }}{{ number_format($payment->amount_cents / 100, 2) }} — this updates automatically once Paystack confirms it.
            </p>
        </div>
    @endforeach

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
        <div class="lg:col-span-8 space-y-gutter">
            @if ($continueLearning && $continueLearning->course)
                <div class="bg-surface-container border border-outline-variant rounded-xl p-6 relative overflow-hidden">
                    <div class="space-y-1 mb-6">
                        <span class="text-label-caps font-label-caps text-primary uppercase tracking-wider">Continue learning</span>
                        <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background">{{ $continueLearning->course->title }}</h2>
                        <span class="inline-flex items-center px-2 py-1 bg-surface-variant rounded text-code-md font-code-md text-on-surface-variant">
                            {{ $continueLearning->completed_lessons }} / {{ $continueLearning->total_lessons }} lessons
                        </span>
                    </div>
                    <div class="space-y-2">
                        <div class="flex justify-between text-body-sm text-on-surface-variant">
                            <span>Progress</span>
                            <span>{{ $continueLearning->progress_percentage }}%</span>
                        </div>
                        <div class="w-full bg-surface-container-highest rounded-full h-2 overflow-hidden border border-outline-variant/50">
                            <div class="bg-primary h-full rounded-full" style="width: {{ $continueLearning->progress_percentage }}%"></div>
                        </div>
                    </div>
                    <div class="mt-6 pt-4 border-t border-outline-variant flex justify-end">
                        <a href="{{ $continueLearning->lastLesson ? route('lessons.show', $continueLearning->lastLesson) : route('courses.show', $continueLearning->course->slug) }}" class="px-6 py-2 bg-primary text-on-primary rounded font-label-caps text-label-caps uppercase hover:bg-primary-fixed transition-colors">
                            Resume
                        </a>
                    </div>
                </div>
            @else
                <div class="bg-surface-container border border-outline-variant rounded-xl p-8 text-center space-y-3">
                    <span class="material-symbols-outlined text-primary text-4xl">rocket_launch</span>
                    <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background">Your learning journey starts here</h2>
                    <p class="text-body-sm text-on-surface-variant max-w-md mx-auto">
                        Browse the catalog and enroll in a course to see it here.
                    </p>
                    <a href="{{ route('courses.index') }}" class="inline-block px-6 py-3 bg-primary text-on-primary rounded font-label-caps text-label-caps uppercase hover:bg-primary-fixed transition-colors">Browse courses</a>
                </div>
            @endif

            <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background">My courses</h3>
                    <span class="text-body-sm text-on-surface-variant">{{ $enrollments->count() }} enrolled · {{ $completedCount }} completed</span>
                </div>
                @forelse ($enrollments as $enrollment)
                    <a href="{{ route('courses.show', $enrollment->course->slug) }}" class="flex items-center justify-between px-4 py-3 rounded-lg hover:bg-surface-container-highest transition-colors border-b border-outline-variant/30 last:border-b-0">
                        <span class="text-body-sm text-on-background">{{ $enrollment->course->title }}</span>
                        <span class="text-label-caps font-label-caps text-on-surface-variant uppercase">{{ $enrollment->status->value }}</span>
                    </a>
                @empty
                    <p class="text-body-sm text-on-surface-variant">No enrollments yet.</p>
                @endforelse
            </div>

            @php
                $weekDays = ['Mon' => 1, 'Tue' => 2, 'Wed' => 3, 'Thu' => 4, 'Fri' => 5, 'Sat' => 6, 'Sun' => 7];
                $maxLessons = max($lessonsThisWeek->max() ?? 1, 1);
            @endphp
            <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
                <h3 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background mb-4">Lessons completed this week</h3>
                <div class="flex items-end justify-between gap-2 h-32">
                    @foreach ($weekDays as $label => $isoDay)
                        @php $count = $lessonsThisWeek->get((string) $isoDay, 0); @endphp
                        <div class="w-full bg-primary/20 rounded-t border-t border-primary/50 transition-all hover:bg-primary/40" style="height: {{ max(($count / $maxLessons) * 100, 2) }}%" title="{{ $label }}: {{ $count }} lesson(s)"></div>
                    @endforeach
                </div>
                <div class="flex justify-between text-label-caps font-label-caps text-on-surface-variant mt-2 border-t border-outline-variant pt-2">
                    @foreach (array_keys($weekDays) as $label)
                        <span>{{ substr($label, 0, 1) }}</span>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="lg:col-span-4 space-y-gutter flex flex-col">
            @if ($cohortEnrollment)
                <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
                    <h3 class="text-body-md font-body-md font-bold text-on-surface-variant uppercase tracking-wider mb-4">{{ $cohortEnrollment->cohort->title }}</h3>
                    <p class="text-body-sm text-on-background mb-1">{{ $cohortEnrollment->course->title }}</p>
                    <span class="inline-flex items-center px-2 py-1 bg-surface-variant rounded text-code-md font-code-md text-on-surface-variant mb-4">
                        {{ $cohortEnrollment->hasAccess() ? 'Paid — weeks 3-6 unlocked' : 'Free trial — weeks 1-2' }}
                    </span>
                    <a href="{{ route('cohorts.dashboard', $cohortEnrollment->cohort) }}" class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-surface-container-highest border border-outline-variant rounded font-label-caps text-label-caps text-on-background uppercase hover:border-primary transition-colors">
                        <span class="material-symbols-outlined text-[18px]">groups</span>
                        Go to cohort dashboard
                    </a>
                </div>
            @endif

            <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
                <h3 class="text-body-md font-body-md font-bold text-on-surface-variant uppercase tracking-wider mb-4">Your mentor</h3>
                @if ($mentor)
                    <div class="flex flex-col items-center text-center space-y-3">
                        <x-avatar :user="$mentor" size="w-16 h-16"/>
                        <h4 class="text-body-md font-bold text-on-background">{{ $mentor->name }}</h4>
                        @if ($mentor->mentorProfile?->headline)
                            <p class="text-body-sm text-on-surface-variant">{{ $mentor->mentorProfile->headline }}</p>
                        @endif
                        <a href="{{ route('mentorship.index') }}" class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-surface-container-highest border border-outline-variant rounded font-label-caps text-label-caps text-on-background uppercase hover:border-primary transition-colors">
                            <span class="material-symbols-outlined text-[18px]">forum</span>
                            View mentorship
                        </a>
                    </div>
                @else
                    <p class="text-body-sm text-on-surface-variant">You don't have to figure everything out alone — you haven't been matched with a mentor yet.</p>
                    <a href="{{ route('mentorship.index') }}" class="mt-3 inline-block text-label-caps font-label-caps text-primary uppercase hover:underline">Find a mentor</a>
                @endif
            </div>

            <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
                <h3 class="text-body-md font-body-md font-bold text-on-surface-variant uppercase tracking-wider mb-4">Certificates</h3>
                <p class="text-headline-lg font-headline-lg text-on-background">{{ $certificatesCount }}</p>
                <a href="{{ route('certificates.index') }}" class="text-label-caps font-label-caps text-primary uppercase hover:underline">View certificates</a>
            </div>
        </div>
    </div>
</x-layouts.app>
