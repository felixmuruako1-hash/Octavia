@csrf
@if ($track->exists)
    @method('PUT')
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="md:col-span-2">
        <x-label for="title" value="Title" />
        <x-input id="title" name="title" value="{{ old('title', $track->title) }}" required autofocus />
        @error('title')
            <p class="text-body-sm text-error mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <x-label for="description" value="Description" />
        <textarea id="description" name="description" rows="4" class="w-full bg-surface-container-lowest border border-outline-variant rounded px-4 py-3 text-body-md text-on-background focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-colors" placeholder="What will learners be able to do once they complete this track?">{{ old('description', $track->description) }}</textarea>
    </div>

    <div>
        <x-label for="category_id" value="Category" />
        <select id="category_id" name="category_id" class="w-full bg-surface-container-lowest border border-outline-variant rounded px-4 py-3 text-body-md text-on-background focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-colors">
            <option value="">None</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $track->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <x-label for="order" value="Display order" />
        <x-input id="order" type="number" min="0" name="order" value="{{ old('order', $track->order) }}" />
    </div>

    <div class="md:col-span-2">
        <x-label for="thumbnail" value="Thumbnail" />
        @if ($track->thumbnail_path)
            <img src="{{ asset('storage/'.$track->thumbnail_path) }}" class="w-40 h-24 object-cover rounded-lg border border-outline-variant mb-2" alt="Current thumbnail">
        @endif
        <input id="thumbnail" type="file" name="thumbnail" accept="image/*" class="w-full text-body-sm text-on-surface-variant file:mr-4 file:px-4 file:py-2 file:rounded file:border-0 file:bg-surface-container-highest file:text-on-background file:font-label-caps file:text-label-caps file:uppercase">
        @error('thumbnail')
            <p class="text-body-sm text-error mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>

@if ($track->exists)
    <div class="mt-8 pt-6 border-t border-outline-variant">
        <h2 class="text-body-md font-bold text-on-background mb-1">Courses in this track</h2>
        <p class="text-body-sm text-on-surface-variant mb-4">Check the courses that belong to this track and give each a sequence number — lower numbers come first for learners. A course can only belong to one track at a time; checking it here moves it out of any other track it's currently in.</p>

        <div class="border border-outline-variant rounded-lg divide-y divide-outline-variant/50">
            @forelse ($courses as $course)
                @php $inTrack = in_array($course->id, old('course_ids', $trackCourseIds ?? [])); @endphp
                <label class="flex items-center gap-4 px-4 py-3">
                    <input type="checkbox" name="course_ids[]" value="{{ $course->id }}" @checked($inTrack) class="rounded border-outline-variant">
                    <span class="flex-1 text-body-sm text-on-background">{{ $course->title }}</span>
                    @if ($course->track_id && $course->track_id !== $track->id)
                        <span class="text-label-caps font-label-caps text-on-surface-variant uppercase">In {{ $course->track?->title }}</span>
                    @endif
                    <input type="number" min="0" name="course_order[{{ $course->id }}]" value="{{ old('course_order.'.$course->id, $course->track_id === $track->id ? $course->path_order : 0) }}" class="w-20 bg-surface-container-lowest border border-outline-variant rounded px-2 py-1 text-body-sm text-on-background focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-colors">
                </label>
            @empty
                <p class="px-4 py-3 text-body-sm text-on-surface-variant">No courses exist yet.</p>
            @endforelse
        </div>
    </div>
@endif

<x-primary-button class="w-auto px-8 mt-6">{{ $track->exists ? 'Save changes' : 'Create track' }}</x-primary-button>
