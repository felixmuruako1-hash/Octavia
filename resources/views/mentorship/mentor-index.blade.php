<x-layouts.app :title="'My Learners'">
    <header class="space-y-2">
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Your learners</h1>
        <p class="text-body-md text-on-surface-variant">{{ $mentees->count() }} learner{{ $mentees->count() === 1 ? '' : 's' }} currently assigned to you.</p>
    </header>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-gutter">
        @forelse ($mentees as $mentee)
            <div class="bg-surface-container border border-outline-variant rounded-xl p-6 flex flex-col items-center text-center space-y-3">
                <img src="{{ $mentee->avatar_path ? asset('storage/'.$mentee->avatar_path) : 'https://ui-avatars.com/api/?name='.urlencode($mentee->name).'&background=7c3aed&color=fff' }}" class="w-20 h-20 rounded-full object-cover border border-outline-variant" alt="{{ $mentee->name }}">
                <h3 class="font-bold text-on-background">{{ $mentee->name }}</h3>
                @if (Route::has('messages.start'))
                    <a href="{{ route('messages.start', $mentee) }}" class="text-label-caps font-label-caps text-primary uppercase hover:underline">Message</a>
                @endif
            </div>
        @empty
            <div class="col-span-full text-center py-16 text-on-surface-variant">No learners assigned yet.</div>
        @endforelse
    </div>
</x-layouts.app>
