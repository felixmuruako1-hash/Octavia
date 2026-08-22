<x-layouts.app :title="$quiz->title.' — Result'">
    <div class="max-w-xl mx-auto bg-surface-container border border-outline-variant rounded-xl p-8 text-center space-y-4">
        @if ($attempt->status->value === 'graded')
            <span class="material-symbols-outlined text-5xl {{ $attempt->passed ? 'text-primary' : 'text-error' }}">{{ $attempt->passed ? 'check_circle' : 'cancel' }}</span>
            <h1 class="text-headline-lg font-headline-lg text-on-background">{{ $attempt->passed ? 'Passed!' : 'Not quite' }}</h1>
            <p class="text-body-md text-on-surface-variant">You scored {{ $attempt->score_percentage }}% (passing score: {{ $quiz->passing_score_percentage }}%)</p>
        @else
            <span class="material-symbols-outlined text-5xl text-primary animate-pulse">hourglass_top</span>
            <h1 class="text-headline-lg font-headline-lg text-on-background">Grading in progress</h1>
            <p class="text-body-md text-on-surface-variant">Refresh in a moment — your result will appear here shortly.</p>
        @endif

        <div class="flex items-center justify-center gap-3">
            <a href="{{ route('courses.show', $quiz->course->slug) }}" class="inline-block px-6 py-3 bg-primary text-on-primary rounded font-label-caps text-label-caps uppercase hover:bg-primary-fixed transition-colors">Back to course</a>
            @if ($canRetake ?? false)
                <a href="{{ route('quizzes.show', $quiz) }}?retake=1" class="inline-block px-6 py-3 border border-outline-variant text-on-background rounded font-label-caps text-label-caps uppercase hover:bg-surface-container-highest transition-colors">Retake quiz</a>
            @endif
        </div>
    </div>
</x-layouts.app>
