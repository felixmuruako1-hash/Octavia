<x-layouts.app :title="'Edit — '.$course->title">
    <a href="{{ route('admin.courses.index') }}" class="text-body-sm text-on-surface-variant hover:text-primary inline-flex items-center gap-1">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span> Courses
    </a>

    <header class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">{{ $course->title }}</h1>
        </div>
        <a href="{{ route('admin.courses.builder', $course->slug) }}" class="px-6 py-2 bg-primary text-on-primary rounded font-label-caps text-label-caps uppercase hover:bg-primary-fixed transition-colors">Open builder</a>
    </header>

    @if (session('status') === 'course-updated')
        <p class="text-body-sm text-primary bg-primary-container/10 border border-primary/20 rounded-lg px-4 py-3">Changes saved.</p>
    @endif

    <form method="POST" action="{{ route('admin.courses.update', $course->slug) }}" enctype="multipart/form-data" class="bg-surface-container border border-outline-variant rounded-xl p-6">
        @include('admin.courses._form')
    </form>
</x-layouts.app>
