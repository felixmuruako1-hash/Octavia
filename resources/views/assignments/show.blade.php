<x-layouts.app :title="$assignment->title">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
        <div class="lg:col-span-7 space-y-gutter">
            <header class="space-y-2">
                <span class="text-label-caps font-label-caps text-primary uppercase tracking-wider">{{ $assignment->kind->value }}</span>
                <h1 class="text-headline-lg-mobile md:text-headline-lg font-headline-lg text-on-background">{{ $assignment->title }}</h1>
                <p class="text-body-md text-on-surface-variant">{{ $assignment->description }}</p>
            </header>

            @if ($assignment->instructions)
                <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
                    <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background mb-3">Instructions</h2>
                    <div class="text-body-sm text-on-surface-variant whitespace-pre-line">{{ $assignment->instructions }}</div>
                </div>
            @endif

            @if (! $latest || $latest->status->value === 'resubmission_required' || $latest->status->value === 'draft')
                <div class="bg-surface-container border border-outline-variant rounded-xl p-6 space-y-4">
                    <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background">{{ $latest ? 'Resubmit' : 'Submit your work' }}</h2>
                    <x-validation-errors />
                    <form
                        method="POST"
                        action="{{ route('assignments.submit', $assignment) }}"
                        class="space-y-4"
                        x-data="{ github_url: '{{ old('github_url') }}', live_url: '{{ old('live_url') }}', content_text: '{{ old('content_text') }}' }"
                        @submit="if (!github_url.trim() && !live_url.trim() && !content_text.trim()) { $event.preventDefault(); }"
                    >
                        @csrf
                        <div>
                            <x-label for="github_url" value="GitHub repository" />
                            <x-input id="github_url" type="url" name="github_url" x-model="github_url" placeholder="https://github.com/you/project" />
                        </div>
                        <div>
                            <x-label for="live_url" value="Live URL" />
                            <x-input id="live_url" type="url" name="live_url" x-model="live_url" placeholder="https://your-app.example.com" />
                        </div>
                        <div>
                            <x-label for="content_text" value="Notes" />
                            <textarea id="content_text" name="content_text" x-model="content_text" rows="4" class="w-full bg-surface-container-lowest border border-outline-variant rounded px-4 py-3 text-body-md text-on-background focus:outline-none focus:ring-2 focus:ring-primary"></textarea>
                        </div>
                        <p class="text-body-sm text-error" x-show="!github_url.trim() && !live_url.trim() && !content_text.trim()" x-cloak>Fill in at least one of the fields above.</p>
                        <x-primary-button class="w-auto px-8">Submit</x-primary-button>
                    </form>
                </div>
            @endif
        </div>

        <div class="lg:col-span-5 space-y-gutter">
            <div class="bg-surface-container border border-outline-variant rounded-xl p-6 space-y-3">
                <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background">Details</h2>
                <div class="text-body-sm text-on-surface-variant space-y-2">
                    <div class="flex justify-between"><span>Max score</span><span class="text-on-background">{{ $assignment->max_score }}</span></div>
                    <div class="flex justify-between"><span>Difficulty</span><span class="text-on-background">{{ ucfirst($assignment->difficulty) }}</span></div>
                    @if ($assignment->deadline)
                        <div class="flex justify-between"><span>Deadline</span><span class="text-on-background">{{ $assignment->deadline->format('M j, Y') }}</span></div>
                    @endif
                </div>
            </div>

            @if ($submissions->isNotEmpty())
                <div class="bg-surface-container border border-outline-variant rounded-xl p-6 space-y-3">
                    <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background">Submission history</h2>
                    @foreach ($submissions as $submission)
                        <div class="border border-outline-variant/50 rounded-lg p-4 space-y-1">
                            <div class="flex items-center justify-between">
                                <span class="text-label-caps font-label-caps text-primary uppercase">Attempt {{ $submission->attempt_number }}</span>
                                <span class="text-body-sm text-on-surface-variant">{{ $submission->status->label() }}</span>
                            </div>
                            @if ($submission->score !== null)
                                <p class="text-body-sm text-on-background">Score: {{ $submission->score }} / {{ $assignment->max_score }}</p>
                            @endif
                            @if ($submission->feedback)
                                <p class="text-body-sm text-on-surface-variant italic">"{{ $submission->feedback }}"</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
