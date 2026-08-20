@php
    $isGroup = $conversation->type === 'group';
    $other = $conversation->participants->firstWhere('id', '!=', auth()->id());
    $name = $isGroup ? ($conversation->title ?? 'Group') : ($other?->name ?? 'Conversation');
    $online = ! $isGroup && $other?->last_active_at && $other->last_active_at->gt(now()->subMinutes(15));
@endphp
<x-layouts.app :title="$name">
    <div
        x-data="{
            body: '',
            sending: false,
            escapeHtml(text) {
                const div = document.createElement('div');
                div.textContent = text;
                return div.innerHTML;
            },
            async send() {
                if (!this.body.trim()) return;
                this.sending = true;
                const response = await fetch(@js(route('messages.store', $conversation)), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        Accept: 'application/json',
                    },
                    body: JSON.stringify({ body: this.body }),
                });
                if (response.ok) {
                    const message = await response.json();
                    this.$refs.thread.insertAdjacentHTML('beforeend', this.render(message, true));
                    this.$refs.thread.scrollTop = this.$refs.thread.scrollHeight;
                    this.body = '';
                }
                this.sending = false;
            },
            render(message, mine) {
                const align = mine ? 'items-end' : 'items-start';
                const bubble = mine ? 'bg-primary text-on-primary' : 'bg-surface-container-highest text-on-background';
                return `<div class='flex flex-col ${align} gap-1'><div class='max-w-md px-4 py-2 rounded-xl ${bubble}'>${this.escapeHtml(message.body)}</div></div>`;
            },
            init() {
                window.Echo.private('conversations.{{ $conversation->ulid }}')
                    .listen('.message.sent', (e) => {
                        if (e.sender_id !== @js(auth()->user()->ulid)) {
                            this.$refs.thread.insertAdjacentHTML('beforeend', this.render(e, false));
                            this.$refs.thread.scrollTop = this.$refs.thread.scrollHeight;
                        }
                    });
            },
        }"
        class="flex flex-col h-[calc(100vh-8rem)] bg-surface-container border border-outline-variant rounded-xl overflow-hidden"
    >
        <div class="px-6 py-4 border-b border-outline-variant flex items-center gap-3">
            <a href="{{ route('messages.index') }}" class="text-on-surface-variant hover:text-primary shrink-0"><span class="material-symbols-outlined">arrow_back</span></a>

            <div class="relative shrink-0">
                @if ($isGroup)
                    <span class="w-10 h-10 rounded-full bg-primary-container/20 text-primary flex items-center justify-center font-bold border border-outline-variant">{{ collect(explode(' ', $name))->map(fn ($p) => $p[0])->take(2)->implode('') }}</span>
                @else
                    <x-avatar :user="$other" size="w-10 h-10"/>
                @endif
                @if ($online)
                    <span class="absolute bottom-0 right-0 w-2.5 h-2.5 rounded-full bg-emerald-400 border-2 border-surface-container"></span>
                @endif
            </div>

            <div class="min-w-0">
                <p class="font-bold text-on-background truncate">{{ $name }}</p>
                @if (! $isGroup)
                    <p class="text-body-sm text-on-surface-variant truncate">
                        @if ($online)
                            <span class="text-emerald-600 dark:text-emerald-400">Online</span>
                        @else
                            {{ $other?->last_active_at?->diffForHumans() ?? 'Offline' }}
                        @endif
                        @if ($other?->mentorProfile?->headline)
                            &middot; {{ $other->mentorProfile->headline }}
                        @endif
                    </p>
                @endif
            </div>
        </div>

        <div x-ref="thread" class="flex-1 overflow-y-auto p-6 space-y-3 flex flex-col">
            @if ($messages->hasMorePages())
                <a href="{{ route('messages.show', ['conversation' => $conversation, 'before' => $messages->nextCursor()?->encode()]) }}" class="text-center text-label-caps font-label-caps text-primary uppercase hover:underline">Load older messages</a>
            @endif

            @foreach ($messages->reverse() as $message)
                <div class="flex flex-col {{ $message->sender_id === auth()->id() ? 'items-end' : 'items-start' }} gap-1">
                    @if ($message->type === 'code')
                        <pre class="max-w-lg w-full px-4 py-3 rounded-xl bg-surface-container-lowest border border-outline-variant text-code-md font-code-md text-on-background overflow-x-auto">{{ $message->body }}</pre>
                    @else
                        <div class="max-w-md px-4 py-2 rounded-xl {{ $message->sender_id === auth()->id() ? 'bg-primary text-on-primary' : 'bg-surface-container-highest text-on-background' }}">
                            {{ $message->body }}
                        </div>
                    @endif

                    @foreach ($message->attachments as $attachment)
                        <a href="{{ $attachment->media->temporaryUrl() }}" target="_blank" class="flex items-center gap-3 px-4 py-3 rounded-xl border border-outline-variant bg-surface-container-highest hover:border-primary transition-colors">
                            <span class="material-symbols-outlined text-primary">description</span>
                            <span class="text-body-sm text-on-background">{{ $attachment->media->original_name }}</span>
                            <span class="material-symbols-outlined text-on-surface-variant text-[18px]">download</span>
                        </a>
                    @endforeach

                    <span class="text-label-caps font-label-caps text-on-surface-variant">{{ $message->created_at->format('g:i A') }}</span>
                </div>
            @endforeach
        </div>

        <form @submit.prevent="send" class="p-4 border-t border-outline-variant space-y-2">
            <div class="flex items-end gap-3">
                <textarea
                    x-model="body"
                    rows="1"
                    placeholder="Type your message... Use Markdown for code."
                    class="flex-1 bg-surface-container-lowest border border-outline-variant rounded px-4 py-3 text-body-md text-on-background focus:outline-none focus:ring-2 focus:ring-primary resize-none"
                    @keydown.enter.prevent="!$event.shiftKey && send()"
                ></textarea>
                <button type="submit" :disabled="sending" class="shrink-0 px-6 py-3 bg-primary text-on-primary rounded font-label-caps text-label-caps uppercase hover:bg-primary-fixed transition-colors disabled:opacity-50 disabled:cursor-wait">
                    <span x-show="!sending">Send</span>
                    <span x-show="sending" x-cloak class="inline-flex items-center gap-2">
                        <svg class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        Sending…
                    </span>
                </button>
            </div>
            <p class="text-label-caps font-label-caps text-on-surface-variant text-right">Enter to send, Shift+Enter for new line</p>
        </form>
    </div>
</x-layouts.app>
