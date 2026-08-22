@php
    $lessonCount = $course->modules->sum(fn ($module) => $module->lessons->count());
    $totalMinutes = $course->modules->sum(fn ($module) => $module->lessons->sum('estimated_minutes'));
    $statusColor = match ($course->status->value) {
        'published' => 'bg-emerald-500',
        'review' => 'bg-primary',
        'archived' => 'bg-outline',
        default => 'bg-on-surface-variant',
    };
@endphp
<x-layouts.app :title="$course->title.' — Builder'">
    <a href="{{ route('admin.courses.edit', $course->slug) }}" class="text-body-sm text-on-surface-variant hover:text-primary inline-flex items-center gap-1">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span> Course details
    </a>

    <div class="bg-surface-container border border-outline-variant rounded-xl p-6 flex flex-col md:flex-row md:items-center gap-6">
        <div class="w-full md:w-40 h-24 rounded-lg overflow-hidden bg-surface-container-highest shrink-0 flex items-center justify-center border border-outline-variant">
            @if ($course->thumbnail_path)
                <img src="{{ asset('storage/'.$course->thumbnail_path) }}" class="w-full h-full object-cover" alt="">
            @else
                <span class="material-symbols-outlined text-on-surface-variant text-[32px]">auto_stories</span>
            @endif
        </div>

        <div class="flex-1 min-w-0">
            <h1 class="text-headline-lg-mobile md:text-headline-lg font-headline-lg text-on-background truncate">{{ $course->title }}</h1>
            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-2 text-body-sm text-on-surface-variant">
                <span class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full {{ $statusColor }}"></span> {{ $course->status->label() }}
                </span>
                @if ($course->category)
                    <span>{{ $course->category->name }}</span>
                @endif
                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">folder</span>{{ $course->modules->count() }} module{{ $course->modules->count() === 1 ? '' : 's' }}</span>
                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">menu_book</span>{{ $lessonCount }} lesson{{ $lessonCount === 1 ? '' : 's' }}</span>
                @if ($totalMinutes > 0)
                    <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">schedule</span>{{ intdiv($totalMinutes, 60) > 0 ? intdiv($totalMinutes, 60).'h ' : '' }}{{ $totalMinutes % 60 }}m</span>
                @endif
            </div>
        </div>

        <form method="POST" action="{{ route('admin.courses.status', $course->slug) }}" class="shrink-0">
            @csrf
            @method('PUT')
            <select name="status" onchange="this.form.submit()" class="bg-surface-container-lowest border border-outline-variant rounded px-4 py-2 text-label-caps font-label-caps uppercase text-on-background focus:outline-none focus:ring-2 focus:ring-primary">
                @foreach (['draft', 'review', 'published', 'archived'] as $status)
                    <option value="{{ $status }}" @selected($course->status->value === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
        </form>
    </div>

    @if (session('status') === 'course-created')
        <p class="flex items-center gap-2 text-body-sm text-primary bg-primary-container/10 border border-primary/20 rounded-lg px-4 py-3">
            <span class="material-symbols-outlined text-[18px]">check_circle</span> Course created — add modules and lessons below, then publish from the status menu above when ready.
        </p>
    @endif

    @if (session('status') === 'course-imported')
        <p class="flex items-center gap-2 text-body-sm text-primary bg-primary-container/10 border border-primary/20 rounded-lg px-4 py-3">
            <span class="material-symbols-outlined text-[18px]">check_circle</span> Course imported from file — review the modules, lessons, quizzes, and assignments below, then publish from the status menu above when ready.
        </p>
    @endif

    <livewire:admin.course-builder :course="$course" />
</x-layouts.app>
