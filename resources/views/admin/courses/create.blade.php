<x-layouts.app :title="'Add course'">
    <a href="{{ route('admin.courses.index') }}" class="text-body-sm text-on-surface-variant hover:text-primary inline-flex items-center gap-1">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span> Courses
    </a>

    <header>
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Add course</h1>
        <p class="text-body-md text-on-surface-variant">Created as a draft — you'll add modules and lessons next, then publish when ready.</p>
    </header>

    <form method="POST" action="{{ route('admin.courses.store') }}" enctype="multipart/form-data" class="bg-surface-container border border-outline-variant rounded-xl p-6">
        @include('admin.courses._form')
    </form>
</x-layouts.app>
