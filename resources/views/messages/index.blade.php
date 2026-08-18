<x-layouts.app :title="'Messages'">
    <header class="space-y-2">
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Messages</h1>
    </header>

    <div class="bg-surface-container border border-outline-variant rounded-xl divide-y divide-outline-variant/50">
        @forelse ($conversations as $item)
            @php $other = $item['conversation']->participants->first(); @endphp
            <a href="{{ route('messages.show', $item['conversation']) }}" class="flex items-center gap-4 p-4 hover:bg-surface-container-highest transition-colors">
                <img src="{{ $other?->avatar_path ? asset('storage/'.$other->avatar_path) : 'https://ui-avatars.com/api/?name='.urlencode($other?->name ?? '?').'&background=7c3aed&color=fff' }}" class="w-12 h-12 rounded-full object-cover border border-outline-variant" alt="">
                <div class="flex-1 min-w-0">
                    <p class="font-bold text-on-background truncate">{{ $other?->name ?? 'Conversation' }}</p>
                    <p class="text-body-sm text-on-surface-variant">{{ $item['conversation']->last_message_at?->diffForHumans() ?? 'No messages yet' }}</p>
                </div>
                @if ($item['unread'] > 0)
                    <span class="min-w-6 h-6 px-2 rounded-full bg-primary text-on-primary text-label-caps font-label-caps flex items-center justify-center">{{ $item['unread'] }}</span>
                @endif
            </a>
        @empty
            <div class="text-center py-16 text-on-surface-variant">No conversations yet.</div>
        @endforelse
    </div>
</x-layouts.app>
