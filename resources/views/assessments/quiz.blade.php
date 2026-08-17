<x-layouts.app :title="$quiz->title">
    <header class="space-y-2">
        <h1 class="text-headline-lg-mobile md:text-headline-lg font-headline-lg text-on-background">{{ $quiz->title }}</h1>
        @if ($quiz->description)
            <p class="text-body-md text-on-surface-variant">{{ $quiz->description }}</p>
        @endif
        @if ($quiz->time_limit_minutes)
            <span class="inline-flex items-center gap-1 text-label-caps font-label-caps text-primary uppercase"><span class="material-symbols-outlined text-[16px]">timer</span>{{ $quiz->time_limit_minutes }} min limit</span>
        @endif
    </header>

    <x-validation-errors />

    <form method="POST" action="{{ route('quizzes.submit', $quiz) }}" class="space-y-gutter">
        @csrf

        @foreach ($quiz->questions as $index => $question)
            <div class="bg-surface-container border border-outline-variant rounded-xl p-6 space-y-4">
                <p class="font-bold text-on-background">{{ $index + 1 }}. {{ $question->prompt }}</p>

                @if (in_array($question->type->value, ['multiple_choice', 'true_false']))
                    <div class="space-y-2">
                        @foreach ($question->options as $option)
                            <label class="flex items-center gap-3 px-4 py-3 rounded-lg border border-outline-variant/50 hover:border-primary/50 cursor-pointer transition-colors">
                                <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option->id }}" class="text-primary focus:ring-primary" required>
                                <span class="text-body-sm text-on-background">{{ $option->text }}</span>
                            </label>
                        @endforeach
                    </div>
                @elseif ($question->type->value === 'multiple_select')
                    <div class="space-y-2">
                        @foreach ($question->options as $option)
                            <label class="flex items-center gap-3 px-4 py-3 rounded-lg border border-outline-variant/50 hover:border-primary/50 cursor-pointer transition-colors">
                                <input type="checkbox" name="answers[{{ $question->id }}][]" value="{{ $option->id }}" class="rounded text-primary focus:ring-primary">
                                <span class="text-body-sm text-on-background">{{ $option->text }}</span>
                            </label>
                        @endforeach
                    </div>
                @else
                    <textarea name="answers[{{ $question->id }}]" rows="4" class="w-full bg-surface-container-lowest border border-outline-variant rounded px-4 py-3 text-code-md font-code-md text-on-background focus:outline-none focus:ring-2 focus:ring-primary" placeholder="Your answer..."></textarea>
                @endif
            </div>
        @endforeach

        <x-primary-button class="w-auto px-8">Submit quiz</x-primary-button>
    </form>
</x-layouts.app>
