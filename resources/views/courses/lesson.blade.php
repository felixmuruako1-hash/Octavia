<x-layouts.app :title="$lesson->title">
    <div
        x-data="{
            syllabusOpen: (localStorage.getItem('octavia-lesson-syllabus-open') ?? 'false') === 'true',
            mentorOpen: (localStorage.getItem('octavia-lesson-mentor-open') ?? 'false') === 'true',
            init() {
                this.$watch('syllabusOpen', (value) => localStorage.setItem('octavia-lesson-syllabus-open', value));
                this.$watch('mentorOpen', (value) => localStorage.setItem('octavia-lesson-mentor-open', value));
            },
        }"
        class="flex flex-col xl:flex-row gap-gutter items-start pb-20"
    >
        {{-- Course syllabus --}}
        <div class="w-full order-2 xl:order-1 xl:shrink-0 transition-[width] duration-300" :class="syllabusOpen ? 'xl:w-72' : 'xl:w-14'">
            <div class="bg-surface-container border border-outline-variant rounded-xl sticky top-24 xl:max-h-[calc(100vh-8rem)] xl:overflow-y-auto">
                {{-- Collapsed rail (desktop only) --}}
                <button
                    type="button"
                    @click="syllabusOpen = true"
                    class="hidden w-full py-4 items-center justify-center text-on-surface-variant hover:text-primary transition-colors"
                    :class="syllabusOpen ? 'xl:hidden' : 'xl:flex'"
                    title="Show course syllabus"
                >
                    <span class="material-symbols-outlined">left_panel_open</span>
                </button>

                <div class="p-5 space-y-4" :class="{ 'xl:hidden': !syllabusOpen }">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <a href="{{ route('courses.show', $course->slug) }}" class="text-label-caps font-label-caps text-on-surface-variant hover:text-primary uppercase tracking-wider inline-flex items-center gap-1">
                                <span class="material-symbols-outlined text-[16px]">arrow_back</span> Course Syllabus
                            </a>
                            <h2 class="text-body-md font-bold text-on-background mt-2">{{ $course->title }}</h2>
                        </div>
                        <button type="button" @click="syllabusOpen = false" class="hidden xl:block shrink-0 text-on-surface-variant hover:text-primary transition-colors" title="Hide course syllabus">
                            <span class="material-symbols-outlined text-[18px]">left_panel_close</span>
                        </button>
                    </div>

                    @if ($courseProgress)
                        <div>
                            <div class="flex items-center justify-between text-body-sm text-on-surface-variant mb-1">
                                <span>Progress</span>
                                <span class="text-on-background font-medium">{{ (int) $courseProgress->progress_percentage }}%</span>
                            </div>
                            <div class="w-full h-1.5 bg-surface-container-high rounded-full overflow-hidden">
                                <div class="h-full bg-primary rounded-full" style="width: {{ (int) $courseProgress->progress_percentage }}%"></div>
                            </div>
                        </div>
                    @endif

                    <div class="space-y-4">
                        @foreach ($course->modules as $module)
                            <div>
                                <p class="text-label-caps font-label-caps text-on-surface-variant uppercase tracking-wider mb-2">{{ $module->title }}</p>
                                <ul class="space-y-1">
                                    @foreach ($module->lessons as $sibling)
                                        @php
                                            $status = $lessonProgress->get($sibling->id)?->value;
                                            $isCurrent = $sibling->is($lesson);
                                        @endphp
                                        <li>
                                            <a href="{{ route('lessons.show', $sibling) }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-body-sm transition-colors {{ $isCurrent ? 'bg-primary-container/10 text-primary' : 'text-on-surface-variant hover:bg-surface-container-highest' }}">
                                                @if ($status === 'completed')
                                                    <span class="material-symbols-outlined text-[18px] text-primary shrink-0">check_circle</span>
                                                @elseif ($isCurrent)
                                                    <span class="material-symbols-outlined text-[18px] text-primary shrink-0">play_circle</span>
                                                @else
                                                    <span class="material-symbols-outlined text-[18px] shrink-0">{{ $sibling->type->icon() }}</span>
                                                @endif
                                                <span class="flex-1 min-w-0 truncate {{ $isCurrent ? 'font-bold' : '' }}">{{ $sibling->title }}</span>
                                                @if ($sibling->estimated_minutes)
                                                    <span class="text-label-caps font-label-caps shrink-0">{{ $sibling->estimated_minutes }}m</span>
                                                @endif
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Lesson content --}}
        <div class="w-full flex-1 min-w-0 order-1 xl:order-2 space-y-gutter">
            <h1 class="text-headline-lg-mobile md:text-headline-lg font-headline-lg text-on-background">{{ $lesson->title }}</h1>

            <div class="space-y-gutter">
                @include('courses.partials.lesson-content', ['lesson' => $lesson])
            </div>

            @if ($lesson->quiz)
                <div class="bg-surface-container border-l-4 border-primary border-y border-r border-outline-variant rounded-xl p-6 space-y-2">
                    <p class="flex items-center gap-2 text-label-caps font-label-caps text-primary uppercase tracking-wider">
                        <span class="material-symbols-outlined text-[18px]">quiz</span> Knowledge Check
                    </p>
                    <p class="text-body-md font-bold text-on-background">{{ $lesson->quiz->title }}</p>
                    @if ($lesson->quiz->description)
                        <p class="text-body-sm text-on-surface-variant">{{ $lesson->quiz->description }}</p>
                    @endif
                    <a href="{{ route('quizzes.show', $lesson->quiz) }}" class="inline-flex items-center gap-2 mt-2 bg-primary text-on-primary font-label-caps text-label-caps uppercase px-6 py-3 rounded-lg glow-btn">
                        Take Quiz <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </a>
                </div>
            @endif

            <form method="POST" action="{{ route('lessons.complete', $lesson) }}">
                @csrf
                <x-primary-button class="w-auto px-8">
                    {{ $completed ? 'Completed — continue' : 'Mark complete & continue' }}
                </x-primary-button>
            </form>
        </div>

        {{-- Mentor / resources --}}
        <div
            class="w-full order-3 xl:shrink-0 transition-[width] duration-300"
            :class="mentorOpen ? 'xl:w-72' : 'xl:w-14'"
            x-data="{ tab: {{ ($lesson->resources->isNotEmpty() || $lesson->attachments->isNotEmpty()) ? '\'resources\'' : '\'mentor\'' }} }"
        >
            <div class="bg-surface-container border border-outline-variant rounded-xl overflow-hidden sticky top-24">
                {{-- Collapsed rail (desktop only) --}}
                <button
                    type="button"
                    @click="mentorOpen = true"
                    class="hidden w-full py-4 items-center justify-center text-on-surface-variant hover:text-primary transition-colors"
                    :class="mentorOpen ? 'xl:hidden' : 'xl:flex'"
                    title="Show mentor & resources"
                >
                    <span class="material-symbols-outlined">right_panel_open</span>
                </button>

                <div :class="{ 'xl:hidden': !mentorOpen }">
                    <div class="flex items-center border-b border-outline-variant">
                        <button @click="tab = 'mentor'" class="flex-1 px-4 py-3 text-label-caps font-label-caps uppercase transition-colors" :class="tab === 'mentor' ? 'text-primary border-b-2 border-primary' : 'text-on-surface-variant hover:text-primary'">Mentor</button>
                        <button @click="tab = 'resources'" class="flex-1 px-4 py-3 text-label-caps font-label-caps uppercase transition-colors" :class="tab === 'resources' ? 'text-primary border-b-2 border-primary' : 'text-on-surface-variant hover:text-primary'">Resources</button>
                        <button type="button" @click="mentorOpen = false" class="hidden xl:block shrink-0 px-3 text-on-surface-variant hover:text-primary transition-colors" title="Hide mentor & resources">
                            <span class="material-symbols-outlined text-[18px]">right_panel_close</span>
                        </button>
                    </div>

                    <div x-show="tab === 'mentor'" class="p-5">
                    @if ($mentor)
                        <div class="flex flex-col items-center text-center gap-3">
                            <x-avatar :user="$mentor" size="w-16 h-16"/>
                            <div>
                                <p class="font-bold text-on-background">{{ $mentor->name }}</p>
                                @if ($mentor->mentorProfile?->headline)
                                    <p class="text-body-sm text-on-surface-variant">{{ $mentor->mentorProfile->headline }}</p>
                                @endif
                            </div>
                            <a href="{{ route('messages.start', $mentor) }}" class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-surface-container-high border border-outline-variant rounded font-label-caps text-label-caps uppercase hover:border-primary transition-colors">
                                <span class="material-symbols-outlined text-[18px]">forum</span> Message Mentor
                            </a>
                        </div>
                    @else
                        <p class="text-body-sm text-on-surface-variant mb-3">You haven't been matched with a mentor yet.</p>
                        <a href="{{ route('mentorship.index') }}" class="text-label-caps font-label-caps text-primary uppercase hover:underline">Find a Mentor</a>
                    @endif
                </div>

                <div x-show="tab === 'resources'" class="p-5 space-y-3">
                    @forelse ($lesson->resources as $resource)
                        <a href="{{ $resource->resolvedUrl() }}" target="_blank" class="flex items-center gap-3 text-body-sm text-on-background hover:text-primary">
                            <span class="material-symbols-outlined text-[18px]">link</span>{{ $resource->title }}
                        </a>
                    @empty
                    @endforelse
                    @forelse ($lesson->attachments as $attachment)
                        <a href="{{ $attachment->media->temporaryUrl() }}" class="flex items-center gap-3 text-body-sm text-on-background hover:text-primary">
                            <span class="material-symbols-outlined text-[18px]">attach_file</span>{{ $attachment->media->original_name }}
                        </a>
                    @empty
                    @endforelse
                    @if ($lesson->resources->isEmpty() && $lesson->attachments->isEmpty())
                        <p class="text-body-sm text-on-surface-variant">No resources for this lesson.</p>
                    @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Prev / next lesson bar --}}
    <div class="fixed bottom-0 left-0 md:left-72 right-0 bg-surface-container-low border-t border-outline-variant px-margin-mobile md:px-margin-desktop py-3 flex items-center justify-between gap-3 z-30">
        @if ($previous)
            <a href="{{ route('lessons.show', $previous) }}" class="flex items-center gap-2 text-label-caps font-label-caps text-on-surface-variant hover:text-primary uppercase transition-colors truncate">
                <span class="material-symbols-outlined text-[18px]">arrow_back</span> <span class="hidden sm:inline">Previous Lesson</span>
            </a>
        @else
            <span></span>
        @endif

        @if ($next)
            <a href="{{ route('lessons.show', $next) }}" class="flex items-center gap-2 bg-primary text-on-primary font-label-caps text-label-caps uppercase px-5 py-2.5 rounded-lg glow-btn shrink-0">
                Next Lesson <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
        @else
            <a href="{{ route('courses.show', $course->slug) }}" class="flex items-center gap-2 bg-primary text-on-primary font-label-caps text-label-caps uppercase px-5 py-2.5 rounded-lg glow-btn shrink-0">
                Finish Course <span class="material-symbols-outlined text-[18px]">flag</span>
            </a>
        @endif
    </div>
</x-layouts.app>
