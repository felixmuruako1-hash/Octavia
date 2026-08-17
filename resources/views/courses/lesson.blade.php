<x-layouts.app :title="$lesson->title">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
        <div class="lg:col-span-8 space-y-gutter">
            <div class="space-y-2">
                <a href="{{ route('courses.show', $course->slug) }}" class="text-body-sm text-on-surface-variant hover:text-primary inline-flex items-center gap-1">
                    <span class="material-symbols-outlined text-[16px]">arrow_back</span> {{ $course->title }}
                </a>
                <h1 class="text-headline-lg-mobile md:text-headline-lg font-headline-lg text-on-background">{{ $lesson->title }}</h1>
            </div>

            @if ($lesson->video)
                <div class="bg-black rounded-xl overflow-hidden aspect-video flex items-center justify-center border border-outline-variant">
                    @if ($lesson->video->playbackUrl())
                        <video controls class="w-full h-full" poster="{{ $lesson->video->thumbnail_path }}">
                            <source src="{{ $lesson->video->playbackUrl() }}">
                        </video>
                    @else
                        <span class="text-on-surface-variant">Video processing...</span>
                    @endif
                </div>
            @endif

            <div class="bg-surface-container border border-outline-variant rounded-xl p-6 prose prose-invert max-w-none text-on-background">
                {!! nl2br(e($lesson->content)) !!}
            </div>

            @if ($lesson->resources->isNotEmpty() || $lesson->attachments->isNotEmpty())
                <div class="bg-surface-container border border-outline-variant rounded-xl p-6 space-y-3">
                    <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background">Resources</h2>
                    @foreach ($lesson->resources as $resource)
                        <a href="{{ $resource->resolvedUrl() }}" target="_blank" class="flex items-center gap-3 text-body-sm text-on-background hover:text-primary">
                            <span class="material-symbols-outlined text-[18px]">link</span>{{ $resource->title }}
                        </a>
                    @endforeach
                    @foreach ($lesson->attachments as $attachment)
                        <a href="{{ $attachment->media->temporaryUrl() }}" class="flex items-center gap-3 text-body-sm text-on-background hover:text-primary">
                            <span class="material-symbols-outlined text-[18px]">attach_file</span>{{ $attachment->media->original_name }}
                        </a>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('lessons.complete', $lesson) }}">
                @csrf
                <x-primary-button class="w-auto px-8">
                    {{ $completed ? 'Completed — continue' : 'Mark complete & continue' }}
                </x-primary-button>
            </form>
        </div>

        <div class="lg:col-span-4">
            <div class="bg-surface-container border border-outline-variant rounded-xl p-6 space-y-3 sticky top-24">
                <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background mb-2">{{ $lesson->module->title }}</h2>
                <ul class="space-y-1">
                    @foreach ($lesson->module->lessons as $sibling)
                        <li>
                            <a href="{{ route('lessons.show', $sibling) }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-body-sm transition-colors {{ $sibling->is($lesson) ? 'bg-primary-container/10 text-primary' : 'text-on-surface-variant hover:bg-surface-container-highest' }}">
                                <span class="material-symbols-outlined text-[18px]">{{ $sibling->type->icon() }}</span>
                                {{ $sibling->title }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</x-layouts.app>
