<x-layouts.app :title="'My Learners'">
    <header class="space-y-2">
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">My Learners</h1>
        <p class="text-body-md text-on-surface-variant">Help your learners understand hard concepts, review their work, and prepare for professional environments.</p>
    </header>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-gutter">
        @forelse ($mentees as $mentee)
            @php
                $progress = $latestProgressByUser->get($mentee->id);
                $attention = $needsAttentionByUser->get($mentee->id, collect());
                $online = $mentee->last_active_at && $mentee->last_active_at->gt(now()->subMinutes(15));
                $hasResubmission = $attention->contains(fn ($submission) => $submission->status === \App\Support\Enums\SubmissionStatus::ResubmissionRequired);
            @endphp
            <div class="bg-surface-container border border-outline-variant rounded-xl p-6 flex flex-col">
                <div class="flex items-start gap-4 mb-4">
                    <x-avatar :user="$mentee" size="w-14 h-14"/>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2">
                            <h3 class="font-bold text-on-background truncate">{{ $mentee->name }}</h3>
                        </div>
                        @if ($progress?->course)
                            <p class="text-body-sm text-primary truncate">{{ $progress->course->title }}</p>
                        @endif
                    </div>
                    @if ($online)
                        <span class="shrink-0 flex items-center gap-1.5 text-label-caps font-label-caps text-emerald-600 dark:text-emerald-400 uppercase">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Online
                        </span>
                    @endif
                </div>

                @if ($progress)
                    <div class="mb-4">
                        <div class="flex justify-between text-body-sm text-on-surface-variant mb-1">
                            <span>{{ $progress->completed_lessons }}/{{ $progress->total_lessons }} lessons</span>
                            <span class="text-on-background font-medium">{{ (int) $progress->progress_percentage }}%</span>
                        </div>
                        <div class="w-full h-1.5 bg-surface-container-high rounded-full overflow-hidden">
                            <div class="h-full bg-primary rounded-full" style="width: {{ (int) $progress->progress_percentage }}%"></div>
                        </div>
                    </div>
                @endif

                <div class="text-body-sm space-y-1 mb-6 flex-1">
                    @if ($attention->isNotEmpty())
                        <p class="flex items-center gap-1.5 {{ $hasResubmission ? 'text-error' : 'text-primary' }}">
                            <span class="material-symbols-outlined text-[16px]">{{ $hasResubmission ? 'warning' : 'pending_actions' }}</span>
                            {{ $attention->count() }} submission{{ $attention->count() === 1 ? '' : 's' }} need{{ $attention->count() === 1 ? 's' : '' }} attention
                        </p>
                    @endif
                    <p class="flex items-center gap-1.5 text-on-surface-variant">
                        <span class="material-symbols-outlined text-[16px]">schedule</span>
                        Last active {{ $mentee->last_active_at?->diffForHumans() ?? 'never' }}
                    </p>
                </div>

                <div class="flex gap-3">
                    @if ($attention->isNotEmpty())
                        <a href="{{ route('assignments.review-queue') }}" class="flex-1 text-center bg-primary-container text-on-primary-container text-label-caps font-label-caps uppercase px-4 py-2 rounded hover:opacity-90 transition-opacity">Review Work</a>
                    @endif
                    <a href="{{ route('messages.start', $mentee) }}" class="flex-1 text-center border border-outline-variant text-on-surface text-label-caps font-label-caps uppercase px-4 py-2 rounded hover:border-primary hover:text-primary transition-colors">Message</a>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-16 text-on-surface-variant">No learners assigned yet.</div>
        @endforelse
    </div>
</x-layouts.app>
