<x-layouts.app :title="'Import course'">
    <a href="{{ route('admin.courses.index') }}" class="text-body-sm text-on-surface-variant hover:text-primary inline-flex items-center gap-1">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span> Courses
    </a>

    <header>
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Import course</h1>
        <p class="text-body-md text-on-surface-variant">Upload a JSON file describing a whole course — category, track, tags, prerequisites, modules, lessons, quizzes, assignments, projects, and code exercises are all created in one go. The course lands as a draft; review it in the builder before publishing.</p>
    </header>

    @if ($errors->any())
        <div class="bg-error-container/10 border border-error/30 rounded-xl p-4 text-body-sm text-error space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.courses.import.store') }}" enctype="multipart/form-data" class="bg-surface-container border border-outline-variant rounded-xl p-6 space-y-6">
        @csrf

        <div>
            <x-label for="course_file" value="Course JSON file" />
            <input id="course_file" type="file" name="course_file" accept="application/json,.json" required class="w-full text-body-sm text-on-surface-variant file:mr-4 file:px-4 file:py-2 file:rounded file:border-0 file:bg-surface-container-highest file:text-on-background file:font-label-caps file:text-label-caps file:uppercase">
            @error('course_file')
                <p class="text-body-sm text-error mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <x-label for="thumbnail" value="Thumbnail (optional)" />
            <input id="thumbnail" type="file" name="thumbnail" accept="image/*" class="w-full text-body-sm text-on-surface-variant file:mr-4 file:px-4 file:py-2 file:rounded file:border-0 file:bg-surface-container-highest file:text-on-background file:font-label-caps file:text-label-caps file:uppercase">
            <p class="text-body-sm text-on-surface-variant mt-1">Binary assets — this thumbnail aside — aren't carried in the JSON file. Attach lesson videos and downloadable attachments afterward from the course builder, the same as any other course.</p>
            @error('thumbnail')
                <p class="text-body-sm text-error mt-1">{{ $message }}</p>
            @enderror
        </div>

        <x-primary-button class="w-auto px-8">Import course</x-primary-button>
    </form>

    <details class="bg-surface-container border border-outline-variant rounded-xl p-6">
        <summary class="cursor-pointer text-label-caps font-label-caps uppercase text-on-background">File format reference</summary>
        <div class="mt-4 space-y-3 text-body-sm text-on-surface-variant">
            <p>Top level: <code class="text-code-sm font-code-sm bg-surface-container-lowest px-1.5 py-0.5 rounded">course</code> (object, required) and <code class="text-code-sm font-code-sm bg-surface-container-lowest px-1.5 py-0.5 rounded">modules</code> (array, required). Optional course-wide <code class="text-code-sm font-code-sm bg-surface-container-lowest px-1.5 py-0.5 rounded">quizzes</code>, <code class="text-code-sm font-code-sm bg-surface-container-lowest px-1.5 py-0.5 rounded">assignments</code>, and <code class="text-code-sm font-code-sm bg-surface-container-lowest px-1.5 py-0.5 rounded">code_exercises</code> arrays attach to the course directly rather than to any one lesson.</p>
            <p><code class="text-code-sm font-code-sm bg-surface-container-lowest px-1.5 py-0.5 rounded">course.category</code>, <code class="text-code-sm font-code-sm bg-surface-container-lowest px-1.5 py-0.5 rounded">course.track</code>, and <code class="text-code-sm font-code-sm bg-surface-container-lowest px-1.5 py-0.5 rounded">course.tags</code> are matched or created by name — no ids to look up first. <code class="text-code-sm font-code-sm bg-surface-container-lowest px-1.5 py-0.5 rounded">course.prerequisites</code> is a list of existing course slugs.</p>
            <p>Each entry in <code class="text-code-sm font-code-sm bg-surface-container-lowest px-1.5 py-0.5 rounded">modules[].lessons[]</code> needs a <code class="text-code-sm font-code-sm bg-surface-container-lowest px-1.5 py-0.5 rounded">type</code> of <code class="text-code-sm font-code-sm bg-surface-container-lowest px-1.5 py-0.5 rounded">video</code>, <code class="text-code-sm font-code-sm bg-surface-container-lowest px-1.5 py-0.5 rounded">text</code>, <code class="text-code-sm font-code-sm bg-surface-container-lowest px-1.5 py-0.5 rounded">code</code>, <code class="text-code-sm font-code-sm bg-surface-container-lowest px-1.5 py-0.5 rounded">quiz</code>, <code class="text-code-sm font-code-sm bg-surface-container-lowest px-1.5 py-0.5 rounded">assignment</code>, <code class="text-code-sm font-code-sm bg-surface-container-lowest px-1.5 py-0.5 rounded">project</code>, or <code class="text-code-sm font-code-sm bg-surface-container-lowest px-1.5 py-0.5 rounded">resource</code>, plus whichever of <code class="text-code-sm font-code-sm bg-surface-container-lowest px-1.5 py-0.5 rounded">content_blocks</code>, <code class="text-code-sm font-code-sm bg-surface-container-lowest px-1.5 py-0.5 rounded">video</code>, <code class="text-code-sm font-code-sm bg-surface-container-lowest px-1.5 py-0.5 rounded">resources</code>, <code class="text-code-sm font-code-sm bg-surface-container-lowest px-1.5 py-0.5 rounded">quiz</code>, <code class="text-code-sm font-code-sm bg-surface-container-lowest px-1.5 py-0.5 rounded">assignment</code>, or <code class="text-code-sm font-code-sm bg-surface-container-lowest px-1.5 py-0.5 rounded">code_exercise</code> that lesson actually needs — a text lesson only sets <code class="text-code-sm font-code-sm bg-surface-container-lowest px-1.5 py-0.5 rounded">content_blocks</code>, a quiz lesson only sets <code class="text-code-sm font-code-sm bg-surface-container-lowest px-1.5 py-0.5 rounded">quiz</code>, and so on.</p>
            <p>A lesson <code class="text-code-sm font-code-sm bg-surface-container-lowest px-1.5 py-0.5 rounded">video</code> takes a plain <code class="text-code-sm font-code-sm bg-surface-container-lowest px-1.5 py-0.5 rounded">url</code> — a YouTube link is detected automatically and embedded, anything else is treated as a direct video file URL. Lesson <code class="text-code-sm font-code-sm bg-surface-container-lowest px-1.5 py-0.5 rounded">resources</code> are link-only from this file; attach downloadable files afterward in the lesson editor.</p>
            <p>See <code class="text-code-sm font-code-sm bg-surface-container-lowest px-1.5 py-0.5 rounded">sample-course-import.json</code> in the project root for a complete worked example covering every field.</p>
        </div>
    </details>
</x-layouts.app>
