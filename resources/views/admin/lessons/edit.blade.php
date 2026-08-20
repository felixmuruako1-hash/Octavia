@php
    $items = $lesson->orderedContent();
    $typeMeta = [
        'video' => ['icon' => 'smart_display', 'label' => 'Video'],
        'html' => ['icon' => 'article', 'label' => 'Text'],
        'image' => ['icon' => 'image', 'label' => 'Image'],
    ];
@endphp
<x-layouts.app :title="'Edit — '.$lesson->title" :vite="['resources/js/lesson-editor.js']">
    <a href="{{ route('admin.courses.builder', $course->slug) }}" class="text-body-sm text-on-surface-variant hover:text-primary inline-flex items-center gap-1">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span> {{ $course->title }} builder
    </a>

    <header class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">{{ $lesson->title }}</h1>
            <p class="flex items-center gap-2 text-label-caps font-label-caps text-primary uppercase tracking-wider mt-1">
                <span class="material-symbols-outlined text-[16px]">{{ $lesson->type->icon() }}</span> {{ $lesson->type->value }} lesson
            </p>
        </div>
        <a href="{{ route('admin.lessons.preview', ['course' => $course->slug, 'lesson' => $lesson->ulid]) }}" target="_blank" class="shrink-0 flex items-center gap-2 text-label-caps font-label-caps text-on-surface-variant hover:text-primary uppercase transition-colors">
            <span class="material-symbols-outlined text-[18px]">visibility</span> Preview
        </a>
    </header>

    @if (session('status'))
        <p class="flex items-center gap-2 text-body-sm text-primary bg-primary-container/10 border border-primary/20 rounded-lg px-4 py-3">
            <span class="material-symbols-outlined text-[18px]">check_circle</span> Saved.
        </p>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter items-start">
        <div class="lg:col-span-2 space-y-gutter">
            <form method="POST" action="{{ route('admin.lessons.update', ['course' => $course->slug, 'lesson' => $lesson->ulid]) }}" class="bg-surface-container border border-outline-variant rounded-xl p-6 space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <x-label for="title" value="Title" />
                    <x-input id="title" name="title" value="{{ old('title', $lesson->title) }}" required />
                </div>

                <div class="flex items-center gap-6">
                    <div>
                        <x-label for="estimated_minutes" value="Estimated minutes" />
                        <x-input id="estimated_minutes" type="number" min="0" name="estimated_minutes" value="{{ old('estimated_minutes', $lesson->estimated_minutes) }}" class="w-32" />
                    </div>
                    <label class="flex items-center gap-2 text-body-sm text-on-background mt-6">
                        <input type="checkbox" name="is_preview" value="1" @checked(old('is_preview', $lesson->is_preview)) class="rounded border-outline-variant">
                        Free preview (visible without enrolling)
                    </label>
                </div>

                <x-primary-button class="w-auto px-8">Save lesson</x-primary-button>
            </form>

            {{-- Content sequence --}}
            <div class="bg-surface-container border border-outline-variant rounded-xl p-6 space-y-4">
                <div>
                    <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background">Content</h2>
                    <p class="text-body-sm text-on-surface-variant">This is the order a student will see everything in — including the video. Move anything up or down, including relative to the video.</p>
                </div>

                @if ($items->isEmpty())
                    <p class="text-body-sm text-on-surface-variant py-4 text-center">Nothing added yet — use the forms below to add the first piece of content.</p>
                @endif

                <ul class="space-y-2">
                    @foreach ($items as $index => $entry)
                        @php $meta = $typeMeta[$entry['type']]; @endphp
                        <li class="flex items-center gap-3 bg-surface-container-high rounded-lg p-3">
                            <span class="shrink-0 w-6 h-6 rounded-full bg-surface-container-lowest border border-outline-variant text-on-surface-variant text-code-md font-code-md flex items-center justify-center">{{ $index + 1 }}</span>

                            <span class="shrink-0 w-9 h-9 rounded-lg bg-primary-container/10 text-primary flex items-center justify-center">
                                <span class="material-symbols-outlined text-[18px]">{{ $meta['icon'] }}</span>
                            </span>

                            <div class="flex-1 min-w-0">
                                <span class="text-label-caps font-label-caps text-on-surface-variant uppercase">{{ $meta['label'] }}</span>
                                <p class="text-body-sm text-on-background truncate">
                                    @if ($entry['type'] === 'video')
                                        {{ $entry['item']->isYoutube() ? 'YouTube video' : ($entry['item']->provider === 'upload' ? ($entry['item']->media?->original_name ?? 'Uploaded video') : 'Direct video URL') }}
                                    @elseif ($entry['type'] === 'html')
                                        {{ Illuminate\Support\Str::limit(strip_tags($entry['item']->body), 90) ?: '(empty)' }}
                                    @else
                                        {{ $entry['item']->caption ?: ($entry['item']->media?->original_name ?? 'Image') }}
                                    @endif
                                </p>
                            </div>

                            <div class="flex items-center gap-1 shrink-0">
                                <form method="POST" action="{{ route('admin.lessons.content-order.move', ['course' => $course->slug, 'lesson' => $lesson->ulid]) }}">
                                    @csrf
                                    <input type="hidden" name="key" value="{{ $entry['key'] }}">
                                    <input type="hidden" name="direction" value="up">
                                    <button type="submit" @disabled($index === 0) class="text-on-surface-variant hover:text-primary transition-colors disabled:opacity-30 disabled:hover:text-on-surface-variant p-1">
                                        <span class="material-symbols-outlined text-[18px]">arrow_upward</span>
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.lessons.content-order.move', ['course' => $course->slug, 'lesson' => $lesson->ulid]) }}">
                                    @csrf
                                    <input type="hidden" name="key" value="{{ $entry['key'] }}">
                                    <input type="hidden" name="direction" value="down">
                                    <button type="submit" @disabled($index === $items->count() - 1) class="text-on-surface-variant hover:text-primary transition-colors disabled:opacity-30 disabled:hover:text-on-surface-variant p-1">
                                        <span class="material-symbols-outlined text-[18px]">arrow_downward</span>
                                    </button>
                                </form>

                                @if ($entry['type'] === 'video')
                                    <a href="#video-section" class="text-on-surface-variant hover:text-primary transition-colors p-1">
                                        <span class="material-symbols-outlined text-[18px]">edit</span>
                                    </a>
                                @elseif ($entry['type'] === 'html')
                                    <button type="button" onclick="document.getElementById('edit-block-{{ $entry['item']->id }}').open = true; document.getElementById('edit-block-{{ $entry['item']->id }}').scrollIntoView({behavior: 'smooth', block: 'center'})" class="text-on-surface-variant hover:text-primary transition-colors p-1">
                                        <span class="material-symbols-outlined text-[18px]">edit</span>
                                    </button>
                                @endif

                                @if ($entry['type'] === 'video')
                                    <form method="POST" action="{{ route('admin.lessons.video.remove', ['course' => $course->slug, 'lesson' => $lesson->ulid]) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-on-surface-variant hover:text-error transition-colors p-1"><span class="material-symbols-outlined text-[18px]">delete</span></button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.lessons.content-blocks.remove', ['course' => $course->slug, 'lesson' => $lesson->ulid, 'block' => $entry['item']->id]) }}" onsubmit="return confirm('Remove this content block?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-on-surface-variant hover:text-error transition-colors p-1"><span class="material-symbols-outlined text-[18px]">delete</span></button>
                                    </form>
                                @endif
                            </div>
                        </li>

                        @if ($entry['type'] === 'html')
                            <details id="edit-block-{{ $entry['item']->id }}" class="bg-surface-container-lowest border border-outline-variant rounded-lg -mt-1">
                                <summary class="cursor-pointer px-4 py-2 text-label-caps font-label-caps text-on-surface-variant uppercase">Edit this text block</summary>
                                <form method="POST" action="{{ route('admin.lessons.content-blocks.update', ['course' => $course->slug, 'lesson' => $lesson->ulid, 'block' => $entry['item']->id]) }}" class="p-4 pt-0 space-y-3">
                                    @csrf
                                    @method('PUT')
                                    <div
                                        data-quill-editor
                                        data-upload-url="{{ route('admin.lessons.content-image', ['course' => $course->slug, 'lesson' => $lesson->ulid]) }}"
                                        data-csrf-token="{{ csrf_token() }}"
                                        class="quill-editor"
                                    >
                                        <div data-quill-target></div>
                                        <input type="hidden" name="body" data-quill-input value="{{ $entry['item']->body }}">
                                    </div>
                                    <button class="px-6 py-2 bg-primary text-on-primary rounded font-label-caps text-label-caps uppercase hover:bg-primary-fixed transition-colors">Save changes</button>
                                </form>
                            </details>
                        @endif
                    @endforeach
                </ul>

                <div class="space-y-2 pt-2 border-t border-outline-variant">
                    <details class="bg-surface-container-lowest border border-outline-variant rounded-lg">
                        <summary class="cursor-pointer flex items-center gap-2 px-4 py-3 text-body-sm text-on-background">
                            <span class="material-symbols-outlined text-primary text-[18px]">edit_note</span> Write content
                        </summary>
                        <form method="POST" action="{{ route('admin.lessons.content-blocks.add', ['course' => $course->slug, 'lesson' => $lesson->ulid]) }}" class="p-4 pt-0 space-y-3">
                            @csrf
                            <input type="hidden" name="block_type" value="html">
                            <div
                                data-quill-editor
                                data-upload-url="{{ route('admin.lessons.content-image', ['course' => $course->slug, 'lesson' => $lesson->ulid]) }}"
                                data-csrf-token="{{ csrf_token() }}"
                                class="quill-editor"
                            >
                                <div data-quill-target></div>
                                <input type="hidden" name="body" data-quill-input>
                            </div>
                            @error('body')
                                <p class="text-body-sm text-error">{{ $message }}</p>
                            @enderror
                            <button class="px-6 py-2 bg-primary text-on-primary rounded font-label-caps text-label-caps uppercase hover:bg-primary-fixed transition-colors">Add to lesson</button>
                        </form>
                    </details>

                    <details class="bg-surface-container-lowest border border-outline-variant rounded-lg">
                        <summary class="cursor-pointer flex items-center gap-2 px-4 py-3 text-body-sm text-on-background">
                            <span class="material-symbols-outlined text-primary text-[18px]">upload_file</span> Upload an HTML file
                        </summary>
                        <form method="POST" action="{{ route('admin.lessons.content-blocks.add', ['course' => $course->slug, 'lesson' => $lesson->ulid]) }}" enctype="multipart/form-data" class="p-4 pt-0 space-y-3">
                            @csrf
                            <input type="hidden" name="block_type" value="html_file">
                            <input type="file" name="html_file" accept=".html,.htm,text/html" class="w-full text-body-sm text-on-surface-variant file:mr-4 file:px-4 file:py-2 file:rounded file:border-0 file:bg-surface-container-highest file:text-on-background file:font-label-caps file:text-label-caps file:uppercase">
                            <p class="text-code-md font-code-md text-on-surface-variant">Its markup is stripped of scripts/unsafe tags and saved as-is — dropped in wherever you position it below.</p>
                            @error('html_file')
                                <p class="text-body-sm text-error">{{ $message }}</p>
                            @enderror
                            <button class="px-6 py-2 bg-primary text-on-primary rounded font-label-caps text-label-caps uppercase hover:bg-primary-fixed transition-colors">Add to lesson</button>
                        </form>
                    </details>

                    <details class="bg-surface-container-lowest border border-outline-variant rounded-lg">
                        <summary class="cursor-pointer flex items-center gap-2 px-4 py-3 text-body-sm text-on-background">
                            <span class="material-symbols-outlined text-primary text-[18px]">add_photo_alternate</span> Add an image
                        </summary>
                        <form method="POST" action="{{ route('admin.lessons.content-blocks.add', ['course' => $course->slug, 'lesson' => $lesson->ulid]) }}" enctype="multipart/form-data" class="p-4 pt-0 space-y-3">
                            @csrf
                            <input type="hidden" name="block_type" value="image">
                            <input type="file" name="image" accept="image/*" class="w-full text-body-sm text-on-surface-variant file:mr-4 file:px-4 file:py-2 file:rounded file:border-0 file:bg-surface-container-highest file:text-on-background file:font-label-caps file:text-label-caps file:uppercase">
                            <x-input name="caption" placeholder="Caption (optional)" class="text-body-sm" />
                            @error('image')
                                <p class="text-body-sm text-error">{{ $message }}</p>
                            @enderror
                            <button class="px-6 py-2 bg-primary text-on-primary rounded font-label-caps text-label-caps uppercase hover:bg-primary-fixed transition-colors">Add to lesson</button>
                        </form>
                    </details>
                </div>
            </div>

            @if ($lesson->type->value === 'video')
                <div
                    id="video-section"
                    x-data="{ source: @js($lesson->video?->isYoutube() ? 'youtube' : ($lesson->video?->provider === 'upload' ? 'upload' : 'url')) }"
                    class="bg-surface-container border border-outline-variant rounded-xl p-6 space-y-4 scroll-mt-24"
                >
                    <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background">Video</h2>

                    @if ($lesson->video)
                        <div class="flex items-center gap-3 bg-surface-container-highest rounded-lg p-3">
                            <div class="w-24 h-14 rounded overflow-hidden bg-surface-container-lowest shrink-0 flex items-center justify-center border border-outline-variant">
                                @if ($lesson->video->isYoutube())
                                    <img src="{{ $lesson->video->youtubeThumbnailUrl() }}" class="w-full h-full object-cover" alt="">
                                @else
                                    <span class="material-symbols-outlined text-on-surface-variant text-[24px]">movie</span>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <span class="inline-block text-label-caps font-label-caps text-primary uppercase tracking-wider mb-1">
                                    {{ match(true) { $lesson->video->isYoutube() => 'YouTube', $lesson->video->provider === 'upload' => 'Uploaded file', default => 'Direct URL' } }}
                                </span>
                                <p class="text-body-sm text-on-background truncate">{{ $lesson->video->isYoutube() ? $lesson->video->external_url : ($lesson->video->provider === 'upload' ? $lesson->video->media?->original_name : $lesson->video->external_url) }}</p>
                            </div>
                            <form method="POST" action="{{ route('admin.lessons.video.remove', ['course' => $course->slug, 'lesson' => $lesson->ulid]) }}">
                                @csrf
                                @method('DELETE')
                                <button class="text-on-surface-variant hover:text-error transition-colors shrink-0">
                                    <span class="material-symbols-outlined text-[18px]">delete</span>
                                </button>
                            </form>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.lessons.video.attach', ['course' => $course->slug, 'lesson' => $lesson->ulid]) }}" enctype="multipart/form-data" class="space-y-3">
                        @csrf

                        <div class="inline-flex bg-surface-container-lowest border border-outline-variant rounded-lg p-1">
                            <button type="button" @click="source = 'upload'" class="flex items-center gap-1.5 px-3 py-1.5 rounded text-label-caps font-label-caps uppercase transition-colors" :class="source === 'upload' ? 'bg-surface-container-high text-on-background' : 'text-on-surface-variant hover:text-primary'">
                                <span class="material-symbols-outlined text-[16px]">upload</span> Upload
                            </button>
                            <button type="button" @click="source = 'youtube'" class="flex items-center gap-1.5 px-3 py-1.5 rounded text-label-caps font-label-caps uppercase transition-colors" :class="source === 'youtube' ? 'bg-surface-container-high text-on-background' : 'text-on-surface-variant hover:text-primary'">
                                <span class="material-symbols-outlined text-[16px]">smart_display</span> YouTube
                            </button>
                            <button type="button" @click="source = 'url'" class="flex items-center gap-1.5 px-3 py-1.5 rounded text-label-caps font-label-caps uppercase transition-colors" :class="source === 'url' ? 'bg-surface-container-high text-on-background' : 'text-on-surface-variant hover:text-primary'">
                                <span class="material-symbols-outlined text-[16px]">link</span> Direct URL
                            </button>
                        </div>
                        <input type="hidden" name="source" :value="source">

                        <div x-show="source === 'upload'">
                            <input type="file" name="video" accept="video/mp4,video/webm,video/quicktime" class="w-full text-body-sm text-on-surface-variant file:mr-4 file:px-4 file:py-2 file:rounded file:border-0 file:bg-surface-container-highest file:text-on-background file:font-label-caps file:text-label-caps file:uppercase">
                            @error('video')
                                <p class="text-body-sm text-error mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div x-show="source === 'youtube'">
                            <x-input name="youtube_url" type="url" placeholder="https://www.youtube.com/watch?v=..." value="{{ old('youtube_url') }}" />
                            <p class="text-code-md font-code-md text-on-surface-variant mt-1">Paste any YouTube watch, share, or shorts link — it plays back embedded, click-to-play.</p>
                            @error('youtube_url')
                                <p class="text-body-sm text-error mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div x-show="source === 'url'">
                            <x-input name="external_url" type="url" placeholder="https://cdn.example.com/lesson.mp4" value="{{ old('external_url') }}" />
                            <p class="text-code-md font-code-md text-on-surface-variant mt-1">A direct video file URL (mp4/webm) — played back natively, not embedded.</p>
                            @error('external_url')
                                <p class="text-body-sm text-error mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <button class="px-6 py-2 bg-primary text-on-primary rounded font-label-caps text-label-caps uppercase hover:bg-primary-fixed transition-colors">{{ $lesson->video ? 'Replace video' : 'Attach video' }}</button>
                    </form>
                </div>
            @endif
        </div>

        <div class="space-y-gutter">
            <div class="bg-surface-container border border-outline-variant rounded-xl p-6 space-y-3">
                <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background">Resources</h2>

                @forelse ($lesson->resources as $resource)
                    <div class="flex items-center gap-3 text-body-sm">
                        <span class="material-symbols-outlined text-primary text-[18px] shrink-0">{{ $resource->type === 'link' ? 'link' : 'description' }}</span>
                        <span class="text-on-background flex-1 min-w-0 truncate">{{ $resource->title }}</span>
                        <form method="POST" action="{{ route('admin.lessons.resources.remove', ['course' => $course->slug, 'lesson' => $lesson->ulid, 'resource' => $resource->id]) }}">
                            @csrf
                            @method('DELETE')
                            <button class="text-on-surface-variant hover:text-error transition-colors">
                                <span class="material-symbols-outlined text-[18px]">delete</span>
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="text-body-sm text-on-surface-variant">No resources yet.</p>
                @endforelse

                <form method="POST" action="{{ route('admin.lessons.resources.add', ['course' => $course->slug, 'lesson' => $lesson->ulid]) }}" enctype="multipart/form-data" class="pt-3 border-t border-outline-variant/50 space-y-2" x-data="{ kind: 'link' }">
                    @csrf
                    <x-input name="title" placeholder="Resource title" class="text-body-sm" required />
                    <div class="flex gap-4 text-body-sm text-on-background">
                        <label class="flex items-center gap-2"><input type="radio" name="kind" value="link" x-model="kind"> Link</label>
                        <label class="flex items-center gap-2"><input type="radio" name="kind" value="file" x-model="kind"> File</label>
                    </div>
                    <div x-show="kind === 'link'">
                        <x-input name="url" type="url" placeholder="https://..." class="text-body-sm" />
                    </div>
                    <div x-show="kind === 'file'">
                        <input type="file" name="file" class="w-full text-body-sm text-on-surface-variant">
                    </div>
                    <button class="w-full px-4 py-2 bg-surface-container-highest border border-outline-variant rounded font-label-caps text-label-caps uppercase hover:border-primary transition-colors">Add resource</button>
                </form>
            </div>

            <div class="bg-surface-container border border-outline-variant rounded-xl p-6 space-y-3">
                <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background">Attachments</h2>

                @forelse ($lesson->attachments as $attachment)
                    <div class="flex items-center gap-3 text-body-sm">
                        <span class="material-symbols-outlined text-primary text-[18px] shrink-0">attach_file</span>
                        <span class="text-on-background flex-1 min-w-0 truncate">{{ $attachment->media?->original_name }}</span>
                        <form method="POST" action="{{ route('admin.lessons.attachments.remove', ['course' => $course->slug, 'lesson' => $lesson->ulid, 'attachment' => $attachment->id]) }}">
                            @csrf
                            @method('DELETE')
                            <button class="text-on-surface-variant hover:text-error transition-colors">
                                <span class="material-symbols-outlined text-[18px]">delete</span>
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="text-body-sm text-on-surface-variant">No attachments yet.</p>
                @endforelse

                <form method="POST" action="{{ route('admin.lessons.attachments.add', ['course' => $course->slug, 'lesson' => $lesson->ulid]) }}" enctype="multipart/form-data" class="pt-3 border-t border-outline-variant/50 space-y-2">
                    @csrf
                    <input type="file" name="file" class="w-full text-body-sm text-on-surface-variant" required>
                    <button class="w-full px-4 py-2 bg-surface-container-highest border border-outline-variant rounded font-label-caps text-label-caps uppercase hover:border-primary transition-colors">Add attachment</button>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
