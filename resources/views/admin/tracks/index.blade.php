<x-layouts.app :title="'Tracks'">
    <header class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Tracks</h1>
            <p class="text-body-md text-on-surface-variant">Group courses into a guided curriculum learners follow end to end.</p>
        </div>
        <a href="{{ route('admin.tracks.create') }}" class="px-6 py-2 bg-primary text-on-primary rounded font-label-caps text-label-caps uppercase hover:bg-primary-fixed transition-colors">Add track</a>
    </header>

    @if (session('status') === 'track-deleted')
        <p class="text-body-sm text-primary bg-primary-container/10 border border-primary/20 rounded-lg px-4 py-3">Track deleted.</p>
    @endif

    <div class="bg-surface-container border border-outline-variant rounded-xl overflow-x-auto">
        <table class="w-full text-body-sm">
            <thead>
                <tr class="text-left text-label-caps font-label-caps text-on-surface-variant uppercase border-b border-outline-variant">
                    <th class="px-4 py-3">Title</th>
                    <th class="px-4 py-3">Category</th>
                    <th class="px-4 py-3">Courses</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/50">
                @forelse ($tracks as $track)
                    <tr>
                        <td class="px-4 py-3 text-on-background font-bold">{{ $track->title }}</td>
                        <td class="px-4 py-3 text-on-surface-variant">{{ $track->category?->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-on-surface-variant">{{ $track->courses_count }}</td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.tracks.status', $track->slug) }}" class="inline-flex items-center gap-2">
                                @csrf
                                @method('PUT')
                                <select name="status" onchange="this.form.submit()" class="bg-surface-container-lowest border border-outline-variant rounded px-3 py-1 text-code-md font-code-md text-on-background">
                                    @foreach (['draft', 'review', 'published', 'archived'] as $status)
                                        <option value="{{ $status }}" @selected($track->status->value === $status)>{{ ucfirst($status) }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td class="px-4 py-3 space-x-3 whitespace-nowrap">
                            <a href="{{ route('admin.tracks.edit', $track->slug) }}" class="text-label-caps font-label-caps text-primary uppercase hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.tracks.destroy', $track->slug) }}" class="inline" onsubmit="return confirm('Delete this track? Courses in it are kept but unassigned from the track.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-label-caps font-label-caps text-error uppercase hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-on-surface-variant">No tracks yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $tracks->links() }}
</x-layouts.app>
