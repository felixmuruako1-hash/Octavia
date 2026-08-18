<x-layouts.app :title="'Community'">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
        <div class="lg:col-span-8 space-y-gutter">
            <header class="flex items-center justify-between">
                <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Community</h1>
            </header>

            <div class="bg-surface-container border border-outline-variant rounded-xl p-6 space-y-4">
                <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background">Start a discussion</h2>
                <form method="POST" action="{{ route('community.store') }}" class="space-y-3">
                    @csrf
                    <x-input type="text" name="title" placeholder="Title" required />
                    <textarea name="body" rows="3" placeholder="What's on your mind?" required class="w-full bg-surface-container-lowest border border-outline-variant rounded px-4 py-3 text-body-md text-on-background focus:outline-none focus:ring-2 focus:ring-primary"></textarea>
                    <div class="flex gap-3">
                        <select name="category_id" class="bg-surface-container-lowest border border-outline-variant rounded px-4 py-2 text-body-sm text-on-background">
                            <option value="">No category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <x-input type="text" name="tags" placeholder="tags, comma, separated" class="flex-1" />
                    </div>
                    <x-primary-button class="w-auto px-6">Post</x-primary-button>
                </form>
            </div>

            <div class="space-y-4">
                @forelse ($posts as $post)
                    <a href="{{ route('community.show', $post) }}" class="block bg-surface-container border border-outline-variant rounded-xl p-6 hover:border-primary/50 transition-colors">
                        <div class="flex items-center gap-2 mb-2">
                            @if ($post->pinned)
                                <span class="material-symbols-outlined text-primary text-[16px]">push_pin</span>
                            @endif
                            @if ($post->category)
                                <span class="text-label-caps font-label-caps text-primary uppercase">{{ $post->category->name }}</span>
                            @endif
                        </div>
                        <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background">{{ $post->title }}</h2>
                        <p class="text-body-sm text-on-surface-variant line-clamp-2 mt-1">{{ str($post->body)->stripTags() }}</p>
                        <div class="flex items-center gap-4 mt-3 text-body-sm text-on-surface-variant">
                            <span>{{ $post->author->name }}</span>
                            <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">favorite</span>{{ $post->reactions_count }}</span>
                            <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">chat_bubble</span>{{ $post->comments_count }}</span>
                            <span>{{ $post->created_at->diffForHumans() }}</span>
                        </div>
                    </a>
                @empty
                    <div class="text-center py-16 text-on-surface-variant">No discussions yet — start one above.</div>
                @endforelse
            </div>

            <div class="flex justify-center gap-4">
                @if ($posts->previousCursor())
                    <a href="{{ route('community.index', ['cursor' => $posts->previousCursor()->encode()]) }}" class="px-4 py-2 border border-outline-variant rounded font-label-caps text-label-caps uppercase text-on-surface-variant hover:border-primary transition-colors">Previous</a>
                @endif
                @if ($posts->nextCursor())
                    <a href="{{ route('community.index', ['cursor' => $posts->nextCursor()->encode()]) }}" class="px-4 py-2 border border-outline-variant rounded font-label-caps text-label-caps uppercase text-on-surface-variant hover:border-primary transition-colors">Next</a>
                @endif
            </div>
        </div>

        <div class="lg:col-span-4">
            <div class="bg-surface-container border border-outline-variant rounded-xl p-6 space-y-2">
                <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background mb-2">Categories</h2>
                <a href="{{ route('community.index') }}" class="block px-3 py-2 rounded-lg text-body-sm text-on-surface-variant hover:bg-surface-container-highest">All</a>
                @foreach ($categories as $category)
                    <a href="{{ route('community.index', ['category' => $category->slug]) }}" class="block px-3 py-2 rounded-lg text-body-sm text-on-surface-variant hover:bg-surface-container-highest">{{ $category->name }}</a>
                @endforeach
            </div>
        </div>
    </div>
</x-layouts.app>
