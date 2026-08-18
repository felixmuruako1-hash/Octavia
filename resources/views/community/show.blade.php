<x-layouts.app :title="$post->title">
    <div class="max-w-3xl mx-auto space-y-gutter">
        <a href="{{ route('community.index') }}" class="text-body-sm text-on-surface-variant hover:text-primary inline-flex items-center gap-1">
            <span class="material-symbols-outlined text-[16px]">arrow_back</span> Community
        </a>

        <div class="bg-surface-container border border-outline-variant rounded-xl p-6 space-y-4">
            @if ($post->category)
                <span class="text-label-caps font-label-caps text-primary uppercase">{{ $post->category->name }}</span>
            @endif
            <h1 class="text-headline-lg-mobile md:text-headline-lg font-headline-lg text-on-background">{{ $post->title }}</h1>
            <div class="flex items-center gap-3 text-body-sm text-on-surface-variant">
                <span>{{ $post->author->name }}</span>
                <span>&middot;</span>
                <span>{{ $post->created_at->diffForHumans() }}</span>
                <span>&middot;</span>
                <span>{{ $post->views_count }} views</span>
            </div>
            <div class="text-body-md text-on-background whitespace-pre-line">{{ $post->body }}</div>
            <div class="flex flex-wrap gap-2">
                @foreach ($post->tags as $tag)
                    <span class="inline-flex items-center px-2 py-1 bg-primary-container/10 border border-primary/20 rounded text-code-md font-code-md text-primary">{{ $tag->name }}</span>
                @endforeach
            </div>

            <div class="flex items-center gap-4 pt-4 border-t border-outline-variant">
                <form method="POST" action="{{ route('community.react', $post) }}">
                    @csrf
                    <button class="flex items-center gap-2 px-4 py-2 rounded border {{ $hasReacted ? 'border-primary text-primary' : 'border-outline-variant text-on-surface-variant' }} hover:border-primary transition-colors">
                        <span class="material-symbols-outlined text-[18px]">favorite</span> {{ $post->reactions_count }}
                    </button>
                </form>
                <form method="POST" action="{{ route('community.bookmark', $post) }}">
                    @csrf
                    <button class="flex items-center gap-2 px-4 py-2 rounded border {{ $hasBookmarked ? 'border-primary text-primary' : 'border-outline-variant text-on-surface-variant' }} hover:border-primary transition-colors">
                        <span class="material-symbols-outlined text-[18px]">bookmark</span>
                    </button>
                </form>
            </div>
        </div>

        <div class="bg-surface-container border border-outline-variant rounded-xl p-6 space-y-4">
            <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background">{{ $post->comments_count }} comments</h2>

            @unless ($post->locked)
                <form method="POST" action="{{ route('community.comments.store', $post) }}" class="space-y-3">
                    @csrf
                    <textarea name="body" rows="3" placeholder="Add a comment..." required class="w-full bg-surface-container-lowest border border-outline-variant rounded px-4 py-3 text-body-md text-on-background focus:outline-none focus:ring-2 focus:ring-primary"></textarea>
                    <x-primary-button class="w-auto px-6">Comment</x-primary-button>
                </form>
            @endunless

            <div class="space-y-4 pt-4 border-t border-outline-variant">
                @foreach ($post->comments as $comment)
                    <div class="space-y-2">
                        <div class="flex items-center gap-2 text-body-sm">
                            <span class="font-bold text-on-background">{{ $comment->author->name }}</span>
                            <span class="text-on-surface-variant">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-body-md text-on-background">{{ $comment->body }}</p>

                        @foreach ($comment->replies as $reply)
                            <div class="ml-8 space-y-1 border-l border-outline-variant/50 pl-4">
                                <div class="flex items-center gap-2 text-body-sm">
                                    <span class="font-bold text-on-background">{{ $reply->author->name }}</span>
                                    <span class="text-on-surface-variant">{{ $reply->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-body-md text-on-background">{{ $reply->body }}</p>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-layouts.app>
