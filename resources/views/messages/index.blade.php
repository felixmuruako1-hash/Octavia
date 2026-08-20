<x-layouts.app :title="'Messages'">
    <div x-data="{ query: '' }" class="space-y-6">
        <header class="space-y-2">
            <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Messages</h1>
            <p class="text-body-md text-on-surface-variant">Get guidance when you need it — questions, feedback, project discussions, and career guidance with your mentor.</p>
        </header>

        <div class="relative max-w-md">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">search</span>
            <input x-model="query" type="text" placeholder="Search conversations..." class="w-full bg-surface-container-lowest border border-outline-variant rounded-lg pl-10 pr-4 py-3 text-body-md text-on-background focus:outline-none focus:ring-2 focus:ring-primary">
        </div>

        <div class="bg-surface-container border border-outline-variant rounded-xl divide-y divide-outline-variant/50 overflow-hidden">
            @forelse ($conversations as $item)
                @php
                    $conversation = $item['conversation'];
                    $isGroup = $conversation->type === 'group';
                    $other = $conversation->participants->first();
                    $name = $isGroup ? ($conversation->title ?? 'Group') : ($other?->name ?? 'Conversation');
                    $online = ! $isGroup && $other?->last_active_at && $other->last_active_at->gt(now()->subMinutes(15));
                @endphp
                <a
                    href="{{ route('messages.show', $conversation) }}"
                    x-show="query === '' || @js(strtolower($name)).includes(query.toLowerCase())"
                    class="flex items-center gap-4 p-4 hover:bg-surface-container-highest transition-colors"
                >
                    <div class="relative shrink-0">
                        @if ($isGroup)
                            <span class="w-12 h-12 rounded-full bg-primary-container/20 text-primary flex items-center justify-center font-bold border border-outline-variant">{{ collect(explode(' ', $name))->map(fn ($p) => $p[0])->take(2)->implode('') }}</span>
                        @else
                            <x-avatar :user="$other" size="w-12 h-12"/>
                        @endif
                        @if ($online)
                            <span class="absolute bottom-0 right-0 w-3 h-3 rounded-full bg-emerald-400 border-2 border-surface-container"></span>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between gap-2">
                            <p class="font-bold text-on-background truncate">{{ $name }}</p>
                            <span class="text-label-caps font-label-caps text-on-surface-variant shrink-0">{{ $conversation->last_message_at?->diffForHumans(null, true) ?? '' }}</span>
                        </div>
                        <p class="text-body-sm text-on-surface-variant truncate">{{ $conversation->messages->last()?->body ?? 'No messages yet' }}</p>
                    </div>
                    @if ($item['unread'] > 0)
                        <span class="min-w-6 h-6 px-2 rounded-full bg-primary text-on-primary text-label-caps font-label-caps flex items-center justify-center shrink-0">{{ $item['unread'] }}</span>
                    @endif
                </a>
            @empty
                <div class="text-center py-16 text-on-surface-variant">No conversations yet — reach out to your mentor when you need guidance.</div>
            @endforelse
        </div>
    </div>
</x-layouts.app>
