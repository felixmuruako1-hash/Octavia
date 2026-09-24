<x-layouts.app :title="'Cohorts'">
    <header class="flex items-center justify-between gap-4">
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Cohorts</h1>
        <a href="{{ route('admin.cohorts.create') }}" class="px-6 py-2 bg-primary text-on-primary rounded font-label-caps text-label-caps uppercase hover:bg-primary-fixed transition-colors">Add cohort</a>
    </header>

    <div class="bg-surface-container border border-outline-variant rounded-xl overflow-x-auto">
        <table class="w-full text-body-sm">
            <thead>
                <tr class="text-left text-label-caps font-label-caps text-on-surface-variant uppercase border-b border-outline-variant">
                    <th class="px-4 py-3">Title</th>
                    <th class="px-4 py-3">Tracks</th>
                    <th class="px-4 py-3">Enrollments</th>
                    <th class="px-4 py-3">Runs</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/50">
                @foreach ($cohorts as $cohort)
                    <tr>
                        <td class="px-4 py-3 text-on-background font-bold">{{ $cohort->title }}</td>
                        <td class="px-4 py-3 text-on-surface-variant">{{ $cohort->courses_count }}</td>
                        <td class="px-4 py-3 text-on-surface-variant">{{ $cohort->enrollments_count }}</td>
                        <td class="px-4 py-3 text-on-surface-variant">
                            @if ($cohort->starts_at && $cohort->ends_at)
                                {{ $cohort->starts_at->format('M j') }} – {{ $cohort->ends_at->format('M j, Y') }}
                            @else
                                Not scheduled
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.cohorts.status', $cohort->slug) }}" class="inline-flex items-center gap-2">
                                @csrf
                                @method('PUT')
                                <select name="status" onchange="this.form.submit()" class="bg-surface-container-lowest border border-outline-variant rounded px-3 py-1 text-code-md font-code-md text-on-background">
                                    @foreach (['draft', 'review', 'published', 'archived'] as $status)
                                        <option value="{{ $status }}" @selected($cohort->status->value === $status)>{{ ucfirst($status) }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td class="px-4 py-3 space-x-3 whitespace-nowrap">
                            <a href="{{ route('admin.cohorts.edit', $cohort->slug) }}" class="text-label-caps font-label-caps text-primary uppercase hover:underline">Edit</a>
                            <a href="{{ route('admin.cohort-sessions.index', $cohort->slug) }}" class="text-label-caps font-label-caps text-primary uppercase hover:underline">Sessions</a>
                            @if ($cohort->status->value === 'published')
                                <a href="{{ route('cohorts.show', $cohort->slug) }}" class="text-label-caps font-label-caps text-on-surface-variant uppercase hover:underline">View</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $cohorts->links() }}
</x-layouts.app>
