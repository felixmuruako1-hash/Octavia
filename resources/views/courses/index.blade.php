<x-layouts.app :title="'My Courses'">
    <header class="space-y-2">
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">My Courses</h1>
        <p class="text-body-md text-on-surface-variant">Pick up where you left off, or explore something new.</p>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter items-start">
        <div class="lg:col-span-2 space-y-8">
            @if ($continueLearning && $continueLearning->course)
                <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
                    <div class="flex items-start justify-between gap-4 mb-4">
                        <div>
                            <span class="text-label-caps font-label-caps text-primary uppercase tracking-wider">Continue Learning</span>
                            <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background mt-1">{{ $continueLearning->course->title }}</h2>
                            @if ($continueLearning->lastLesson?->module)
                                <p class="text-body-sm text-on-surface-variant mt-1">{{ $continueLearning->lastLesson->module->title }}</p>
                            @endif
                        </div>
                        <span class="text-headline-lg-mobile font-headline-lg-mobile text-primary shrink-0">{{ (int) $continueLearning->progress_percentage }}%</span>
                    </div>

                    <div class="w-full h-2 bg-surface-container-high rounded-full overflow-hidden mb-6">
                        <div class="h-full bg-primary rounded-full" style="width: {{ (int) $continueLearning->progress_percentage }}%"></div>
                    </div>

                    <a href="{{ $continueLearning->lastLesson ? route('lessons.show', $continueLearning->lastLesson) : route('courses.show', $continueLearning->course->slug) }}" class="inline-flex items-center gap-2 bg-primary text-on-primary font-label-caps text-label-caps uppercase px-6 py-3 rounded-lg glow-btn">
                        <span class="material-symbols-outlined text-[18px]">play_arrow</span> Resume Learning
                    </a>
                </div>
            @endif

            <div>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background">Active Enrolments</h2>
                    <span class="text-body-sm text-on-surface-variant">{{ $activeEnrollments->count() }} in progress</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
                    @forelse ($activeEnrollments as $enrollment)
                        @php $progress = $progressByCourse->get($enrollment->course_id); @endphp
                        <div class="bg-surface-container border border-outline-variant rounded-xl p-6 flex flex-col hover:border-primary/50 transition-colors">
                            <h3 class="text-body-md font-bold text-on-background mb-2">{{ $enrollment->course->title }}</h3>
                            <p class="text-body-sm text-on-surface-variant line-clamp-2 flex-1 mb-4">{{ $enrollment->course->subtitle ?? $enrollment->course->description }}</p>
                            <div class="w-full h-1.5 bg-surface-container-high rounded-full overflow-hidden mb-4">
                                <div class="h-full bg-primary rounded-full" style="width: {{ (int) ($progress->progress_percentage ?? 0) }}%"></div>
                            </div>
                            <a href="{{ route('courses.show', $enrollment->course->slug) }}" class="text-center border border-outline-variant text-on-surface font-label-caps text-label-caps uppercase px-4 py-2 rounded hover:border-primary hover:text-primary transition-colors">Continue &rarr;</a>
                        </div>
                    @empty
                        <div class="col-span-full bg-surface-container border border-outline-variant rounded-xl p-8 text-center text-body-sm text-on-surface-variant">
                            Your professional journey starts here — choose a course below and begin developing your skills.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="space-y-4">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                    <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background">Explore Courses</h2>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('courses.index') }}" class="px-4 py-2 rounded font-label-caps text-label-caps uppercase transition-colors {{ request('category') ? 'text-on-surface-variant hover:text-primary' : 'bg-primary text-on-primary' }}">All</a>
                        @foreach ($categories as $category)
                            <a href="{{ route('courses.index', ['category' => $category->slug]) }}" class="px-4 py-2 rounded font-label-caps text-label-caps uppercase transition-colors {{ request('category') === $category->slug ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:text-primary' }}">{{ $category->name }}</a>
                        @endforeach
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
                    @forelse ($courses as $course)
                        <a href="{{ route('courses.show', $course->slug) }}" class="bg-surface-container border border-outline-variant rounded-xl overflow-hidden hover:border-primary/50 transition-colors group flex flex-col">
                            <div class="h-40 bg-surface-container-high flex items-center justify-center relative overflow-hidden">
                                @if ($course->thumbnail_path)
                                    <img src="{{ asset('storage/'.$course->thumbnail_path) }}" alt="{{ $course->title }}" class="w-full h-full object-cover">
                                @else
                                    <span class="material-symbols-outlined text-primary text-5xl opacity-40">menu_book</span>
                                @endif
                                <span class="absolute top-3 right-3 bg-surface/90 border border-outline-variant text-label-caps font-label-caps text-on-surface-variant uppercase px-2 py-1 rounded">{{ $course->level->label() }}</span>
                            </div>
                            <div class="p-6 flex flex-col gap-3 flex-1">
                                @if ($course->category)
                                    <span class="text-label-caps font-label-caps text-primary uppercase tracking-wider">{{ $course->category->name }}</span>
                                @endif
                                <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background group-hover:text-primary transition-colors">{{ $course->title }}</h2>
                                <p class="text-body-sm text-on-surface-variant line-clamp-2 flex-1">{{ $course->subtitle ?? $course->description }}</p>
                                <div class="flex items-center justify-between pt-3 border-t border-outline-variant/50 text-body-sm text-on-surface-variant">
                                    <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">group</span>{{ $course->enrollments_count }}</span>
                                    <span>{{ $course->formattedPrice() }}</span>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="col-span-full text-center py-16 text-on-surface-variant">
                            No courses published yet.
                        </div>
                    @endforelse
                </div>

                <div class="flex justify-center gap-4 pt-2">
                    @if ($courses->previousCursor())
                        <a href="{{ route('courses.index', ['cursor' => $courses->previousCursor()->encode()] + request()->only('category')) }}" class="px-4 py-2 border border-outline-variant rounded font-label-caps text-label-caps uppercase text-on-surface-variant hover:border-primary transition-colors">Previous</a>
                    @endif
                    @if ($courses->nextCursor())
                        <a href="{{ route('courses.index', ['cursor' => $courses->nextCursor()->encode()] + request()->only('category')) }}" class="px-4 py-2 border border-outline-variant rounded font-label-caps text-label-caps uppercase text-on-surface-variant hover:border-primary transition-colors">Next</a>
                    @endif
                </div>
            </div>
        </div>

        <div class="space-y-8">
            @if ($activeTrack)
                <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="material-symbols-outlined text-primary text-[20px]">route</span>
                        <h3 class="text-label-caps font-label-caps text-on-surface-variant uppercase tracking-wider">Track Progress</h3>
                    </div>
                    <p class="text-body-md font-bold text-on-background mb-5">{{ $activeTrack->title }}</p>

                    <ol class="space-y-5">
                        @foreach ($trackCourses as $item)
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 shrink-0 w-6 h-6 rounded-full flex items-center justify-center border
                                    {{ $item['status'] === 'completed' ? 'bg-primary border-primary text-on-primary' : ($item['status'] === 'in_progress' ? 'border-primary text-primary' : 'border-outline-variant text-on-surface-variant') }}">
                                    @if ($item['status'] === 'completed')
                                        <span class="material-symbols-outlined text-[16px]">check</span>
                                    @elseif ($item['status'] === 'in_progress')
                                        <span class="w-2 h-2 rounded-full bg-primary"></span>
                                    @else
                                        <span class="w-1.5 h-1.5 rounded-full bg-outline-variant"></span>
                                    @endif
                                </span>
                                <div>
                                    <p class="text-body-sm font-bold {{ $item['status'] === 'upcoming' ? 'text-on-surface-variant' : 'text-on-background' }}">{{ $item['course']->title }}</p>
                                    <p class="text-label-caps font-label-caps uppercase {{ $item['status'] === 'completed' ? 'text-primary' : 'text-on-surface-variant' }}">
                                        @if ($item['status'] === 'completed')
                                            Completed {{ $item['completed_at']?->format('M j') }}
                                        @elseif ($item['status'] === 'in_progress')
                                            In Progress
                                        @else
                                            Upcoming
                                        @endif
                                    </p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>
            @endif

            <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
                <h3 class="text-label-caps font-label-caps text-on-surface-variant uppercase tracking-wider mb-4">Overview</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between text-body-sm">
                        <span class="text-on-surface-variant">Active enrolments</span>
                        <span class="text-on-background font-bold">{{ $activeEnrollments->count() }}</span>
                    </div>
                    <div class="flex items-center justify-between text-body-sm">
                        <span class="text-on-surface-variant">Available courses</span>
                        <span class="text-on-background font-bold">{{ $courses->count() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
