<x-layouts.app :title="'Review queue'">
    <header class="space-y-2">
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Review queue</h1>
        <p class="text-body-md text-on-surface-variant">Submissions waiting for feedback, oldest first.</p>
    </header>

    <div class="space-y-4">
        @forelse ($submissions as $submission)
            <div class="bg-surface-container border border-outline-variant rounded-xl p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="font-bold text-on-background">{{ $submission->assignment->title }}</p>
                        <p class="text-body-sm text-on-surface-variant">{{ $submission->user->name }} &middot; submitted {{ $submission->submitted_at->diffForHumans() }}</p>
                    </div>
                    @if ($submission->github_url)
                        <a href="{{ $submission->github_url }}" target="_blank" class="text-label-caps font-label-caps text-primary uppercase hover:underline">View repo</a>
                    @endif
                </div>

                <form method="POST" action="{{ route('submissions.review', $submission) }}" class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
                    @csrf
                    @method('PUT')
                    <div>
                        <x-label value="Score" />
                        <x-input type="number" name="score" min="0" max="{{ $submission->assignment->max_score }}" />
                    </div>
                    <div class="md:col-span-2">
                        <x-label value="Feedback" />
                        <x-input type="text" name="feedback" />
                    </div>
                    <div>
                        <x-label value="Decision" />
                        <select name="status" class="w-full bg-surface-container-lowest border border-outline-variant rounded px-4 py-3 text-body-md text-on-background">
                            <option value="approved">Approve</option>
                            <option value="reviewed">Mark reviewed</option>
                            <option value="resubmission_required">Request resubmission</option>
                        </select>
                    </div>
                    <div class="md:col-span-4">
                        <x-primary-button class="w-auto px-6">Save review</x-primary-button>
                    </div>
                </form>
            </div>
        @empty
            <div class="text-center py-16 text-on-surface-variant">Nothing waiting for review.</div>
        @endforelse
    </div>
</x-layouts.app>
