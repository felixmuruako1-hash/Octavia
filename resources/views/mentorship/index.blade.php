<x-layouts.app :title="'Mentorship'">
    <header class="space-y-2">
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Mentorship</h1>
        <p class="text-body-md text-on-surface-variant">Connect with senior engineers for feedback, code review, and career guidance.</p>
    </header>

    @if (session('status') === 'mentor-assigned')
        <div class="bg-primary-container/10 border border-primary/30 rounded-lg px-4 py-3">
            <p class="text-body-sm text-primary">Mentor request sent.</p>
        </div>
    @endif

    @if ($myMentors->isNotEmpty())
        <section class="space-y-4">
            <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background">Your mentors</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-gutter">
                @foreach ($myMentors as $mentor)
                    <div class="bg-surface-container border border-outline-variant rounded-xl p-6 flex flex-col items-center text-center space-y-3">
                        <img src="{{ $mentor->avatar_path ? asset('storage/'.$mentor->avatar_path) : 'https://ui-avatars.com/api/?name='.urlencode($mentor->name).'&background=7c3aed&color=fff' }}" class="w-20 h-20 rounded-full object-cover border border-primary/50" alt="{{ $mentor->name }}">
                        <div>
                            <h3 class="font-bold text-on-background">{{ $mentor->name }}</h3>
                            <p class="text-body-sm text-on-surface-variant">{{ $mentor->mentorProfile?->headline }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <section class="space-y-4">
        <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background">Available mentors</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-gutter">
            @forelse ($availableMentors as $profile)
                <div class="bg-surface-container border border-outline-variant rounded-xl p-6 flex flex-col items-center text-center space-y-3">
                    <img src="{{ $profile->user->avatar_path ? asset('storage/'.$profile->user->avatar_path) : 'https://ui-avatars.com/api/?name='.urlencode($profile->user->name).'&background=7c3aed&color=fff' }}" class="w-20 h-20 rounded-full object-cover border border-outline-variant" alt="{{ $profile->user->name }}">
                    <div>
                        <h3 class="font-bold text-on-background">{{ $profile->user->name }}</h3>
                        <p class="text-body-sm text-on-surface-variant">{{ $profile->headline }}</p>
                    </div>
                    <div class="flex flex-wrap gap-1 justify-center">
                        @foreach (($profile->expertise ?? []) as $tag)
                            <span class="inline-flex items-center px-2 py-1 bg-primary-container/10 border border-primary/20 rounded text-code-md font-code-md text-primary">{{ $tag }}</span>
                        @endforeach
                    </div>
                    @if ($profile->total_reviews > 0)
                        <p class="text-body-sm text-on-surface-variant flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-primary">star</span>{{ number_format($profile->average_rating, 1) }} ({{ $profile->total_reviews }})</p>
                    @endif
                    <form method="POST" action="{{ route('mentorship.request', $profile->user) }}">
                        @csrf
                        <button class="px-6 py-2 bg-surface-container-highest border border-outline-variant rounded font-label-caps text-label-caps text-on-background uppercase hover:border-primary transition-colors">Request mentorship</button>
                    </form>
                </div>
            @empty
                <div class="col-span-full text-center py-16 text-on-surface-variant">No mentors are currently accepting new learners.</div>
            @endforelse
        </div>
        {{ $availableMentors->links() }}
    </section>
</x-layouts.app>
