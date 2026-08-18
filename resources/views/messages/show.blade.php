<x-layouts.app :title="'Messages'">
    <div
        x-data="{
            body: '',
            sending: false,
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
                return `<div class='flex flex-col ${align} gap-1'><div class='max-w-md px-4 py-2 rounded-xl ${bubble}'>${message.body}</div></div>`;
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
            <a href="{{ route('messages.index') }}" class="text-on-surface-variant hover:text-primary"><span class="material-symbols-outlined">arrow_back</span></a>
            <p class="font-bold text-on-background">{{ $conversation->participants->firstWhere('id', '!=', auth()->id())?->name ?? 'Conversation' }}</p>
        </div>

        <div x-ref="thread" class="flex-1 overflow-y-auto p-6 space-y-3 flex flex-col">
            @if ($messages->hasMorePages())
                <a href="{{ route('messages.show', ['conversation' => $conversation, 'before' => $messages->nextCursor()?->encode()]) }}" class="text-center text-label-caps font-label-caps text-primary uppercase hover:underline">Load older messages</a>
            @endif

            @foreach ($messages->reverse() as $message)
                <div class="flex flex-col {{ $message->sender_id === auth()->id() ? 'items-end' : 'items-start' }} gap-1">
                    <div class="max-w-md px-4 py-2 rounded-xl {{ $message->sender_id === auth()->id() ? 'bg-primary text-on-primary' : 'bg-surface-container-highest text-on-background' }}">
                        {{ $message->body }}
                    </div>
                    <span class="text-label-caps font-label-caps text-on-surface-variant">{{ $message->created_at->format('g:i A') }}</span>
                </div>
            @endforeach
        </div>

        <form @submit.prevent="send" class="p-4 border-t border-outline-variant flex items-center gap-3">
            <input x-model="body" type="text" placeholder="Message..." class="flex-1 bg-surface-container-lowest border border-outline-variant rounded px-4 py-3 text-body-md text-on-background focus:outline-none focus:ring-2 focus:ring-primary" @keydown.enter="send">
            <button type="submit" :disabled="sending" class="px-6 py-3 bg-primary text-on-primary rounded font-label-caps text-label-caps uppercase hover:bg-primary-fixed transition-colors disabled:opacity-50">Send</button>
        </form>
    </div>
</x-layouts.app>
