<x-layouts.app :title="'Preview — '.$lesson->title">
    <a href="{{ route('admin.lessons.edit', ['course' => $course->slug, 'lesson' => $lesson->ulid]) }}" class="text-body-sm text-on-surface-variant hover:text-primary inline-flex items-center gap-1">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span> Back to editor
    </a>

    <div class="bg-primary-container/10 border border-primary/20 rounded-lg px-4 py-3 flex items-center gap-2">
        <span class="material-symbols-outlined text-primary text-[18px]">visibility</span>
        <p class="text-body-sm text-primary">Previewing exactly what a student sees — this isn't a live page, changes here don't save.</p>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-gutter items-start">
        <div class="xl:col-span-8 xl:col-start-3 space-y-gutter">
            <h1 class="text-headline-lg-mobile md:text-headline-lg font-headline-lg text-on-background">{{ $lesson->title }}</h1>

            @include('courses.partials.lesson-content', ['lesson' => $lesson])
        </div>
    </div>
</x-layouts.app>
