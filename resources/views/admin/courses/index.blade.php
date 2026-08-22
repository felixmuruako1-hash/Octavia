<x-layouts.app :title="'Courses'">
    <header class="flex items-center justify-between gap-4">
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Courses</h1>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.courses.import.create') }}" class="px-6 py-2 border border-outline-variant text-on-background rounded font-label-caps text-label-caps uppercase hover:bg-surface-container-highest transition-colors">Import course</a>
            <a href="{{ route('admin.courses.create') }}" class="px-6 py-2 bg-primary text-on-primary rounded font-label-caps text-label-caps uppercase hover:bg-primary-fixed transition-colors">Add course</a>
        </div>
    </header>

    <div class="bg-surface-container border border-outline-variant rounded-xl overflow-x-auto">
        <table class="w-full text-body-sm">
            <thead>
                <tr class="text-left text-label-caps font-label-caps text-on-surface-variant uppercase border-b border-outline-variant">
                    <th class="px-4 py-3">Title</th>
                    <th class="px-4 py-3">Instructor</th>
                    <th class="px-4 py-3">Enrollments</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/50">
                @foreach ($courses as $course)
                    <tr>
                        <td class="px-4 py-3 text-on-background font-bold">{{ $course->title }}</td>
                        <td class="px-4 py-3 text-on-surface-variant">{{ $course->creator->name }}</td>
                        <td class="px-4 py-3 text-on-surface-variant">{{ $course->enrollments_count }}</td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.courses.status', $course->slug) }}" class="inline-flex items-center gap-2">
                                @csrf
                                @method('PUT')
                                <select name="status" onchange="this.form.submit()" class="bg-surface-container-lowest border border-outline-variant rounded px-3 py-1 text-code-md font-code-md text-on-background">
                                    @foreach (['draft', 'review', 'published', 'archived'] as $status)
                                        <option value="{{ $status }}" @selected($course->status->value === $status)>{{ ucfirst($status) }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td class="px-4 py-3 space-x-3 whitespace-nowrap">
                            <a href="{{ route('admin.courses.builder', $course->slug) }}" class="text-label-caps font-label-caps text-primary uppercase hover:underline">Builder</a>
                            <a href="{{ route('admin.courses.edit', $course->slug) }}" class="text-label-caps font-label-caps text-primary uppercase hover:underline">Edit</a>
                            <a href="{{ route('courses.show', $course->slug) }}" class="text-label-caps font-label-caps text-on-surface-variant uppercase hover:underline">View</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $courses->links() }}
</x-layouts.app>
