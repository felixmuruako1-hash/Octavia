{{--
    Shared between the learner lesson page and the admin "Preview" page —
    rendering both from this one partial is what guarantees the preview
    actually matches what a student sees, rather than two templates that
    can silently drift apart.

    Expects $lesson with `video` and `contentBlocks.media` eager-loaded.
--}}
@php $items = $lesson->orderedContent(); @endphp

@forelse ($items as $entry)
    @if ($entry['type'] === 'video')
        @php $video = $entry['item']; @endphp
        <x-corner-frame class="rounded-xl">
            <div class="bg-black rounded-xl overflow-hidden aspect-video">
                @if ($video->isYoutube())
                    <div x-data="{ playing: false }" class="relative w-full h-full">
                        <template x-if="!playing">
                            <button
                                type="button"
                                @click="playing = true"
                                class="group absolute inset-0 w-full h-full bg-cover bg-center"
                                style="background-image: url('{{ $video->youtubeThumbnailUrl() }}')"
                                aria-label="Play video"
                            >
                                <span class="absolute inset-0 bg-black/30 group-hover:bg-black/20 transition-colors"></span>
                                <span class="relative z-10 flex items-center justify-center w-20 h-20 mx-auto rounded-full bg-primary/90 group-hover:bg-primary group-hover:scale-105 transition-all shadow-lg">
                                    <span class="material-symbols-outlined text-on-primary text-[40px]" style="font-variation-settings: 'FILL' 1;">play_arrow</span>
                                </span>
                            </button>
                        </template>
                        <template x-if="playing">
                            <iframe
                                class="w-full h-full"
                                src="{{ $video->youtubeEmbedUrl() }}&autoplay=1"
                                title="{{ $lesson->title }}"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen
                            ></iframe>
                        </template>
                    </div>
                @elseif ($video->playbackUrl())
                    <video controls class="w-full h-full" @if($video->thumbnail_path) poster="{{ $video->thumbnail_path }}" @endif>
                        <source src="{{ $video->playbackUrl() }}">
                    </video>
                @else
                    <div class="w-full h-full flex items-center justify-center text-on-surface-variant">Video processing...</div>
                @endif
            </div>
        </x-corner-frame>
    @elseif ($entry['type'] === 'html')
        @php $block = $entry['item']; @endphp
        @if ($block->body)
            <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
                <div class="lesson-content">{!! $block->body !!}</div>
            </div>
        @endif
    @elseif ($entry['type'] === 'image')
        @php $block = $entry['item']; @endphp
        @if ($block->imageUrl())
            <figure class="bg-surface-container border border-outline-variant rounded-xl overflow-hidden">
                <img src="{{ $block->imageUrl() }}" alt="{{ $block->caption ?? $lesson->title }}" class="w-full h-auto">
                @if ($block->caption)
                    <figcaption class="px-6 py-3 text-body-sm text-on-surface-variant text-center border-t border-outline-variant">{{ $block->caption }}</figcaption>
                @endif
            </figure>
        @endif
    @endif
@empty
    <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
        <p class="text-body-sm text-on-surface-variant">No content for this lesson yet.</p>
    </div>
@endforelse
