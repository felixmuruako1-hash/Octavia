@csrf
@if ($course->exists)
    @method('PUT')
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="md:col-span-2">
        <x-label for="title" value="Title" />
        <x-input id="title" name="title" value="{{ old('title', $course->title) }}" required autofocus />
        @error('title')
            <p class="text-body-sm text-error mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <x-label for="subtitle" value="Subtitle" />
        <x-input id="subtitle" name="subtitle" value="{{ old('subtitle', $course->subtitle) }}" />
    </div>

    <div class="md:col-span-2">
        <x-label for="description" value="Description" />
        <textarea id="description" name="description" rows="5" class="w-full bg-surface-container-lowest border border-outline-variant rounded px-4 py-3 text-body-md text-on-background focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-colors">{{ old('description', $course->description) }}</textarea>
    </div>

    <div>
        <x-label for="category_id" value="Category" />
        <select id="category_id" name="category_id" class="w-full bg-surface-container-lowest border border-outline-variant rounded px-4 py-3 text-body-md text-on-background focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-colors">
            <option value="">None</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $course->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <x-label for="track_id" value="Track" />
        <select id="track_id" name="track_id" class="w-full bg-surface-container-lowest border border-outline-variant rounded px-4 py-3 text-body-md text-on-background focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-colors">
            <option value="">None</option>
            @foreach ($tracks as $track)
                <option value="{{ $track->id }}" @selected(old('track_id', $course->track_id) == $track->id)>{{ $track->title }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <x-label for="level" value="Level" />
        <select id="level" name="level" class="w-full bg-surface-container-lowest border border-outline-variant rounded px-4 py-3 text-body-md text-on-background focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-colors">
            @foreach ($levels as $level)
                <option value="{{ $level->value }}" @selected(old('level', $course->level?->value) === $level->value)>{{ $level->label() }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <x-label for="estimated_minutes" value="Estimated minutes" />
        <x-input id="estimated_minutes" type="number" min="0" name="estimated_minutes" value="{{ old('estimated_minutes', $course->estimated_minutes) }}" />
    </div>

    <div class="md:col-span-2 flex items-center gap-3" x-data="{ free: {{ old('is_free', $course->is_free) ? 'true' : 'false' }} }">
        <input type="hidden" name="is_free" :value="free ? '1' : '0'">
        <label class="flex items-center gap-2 text-body-sm text-on-background">
            <input type="checkbox" x-model="free" class="rounded border-outline-variant">
            This course is free
        </label>

        <div x-show="! free" class="flex items-center gap-2">
            <x-label for="price_cents" value="Price (kobo / smallest unit)" class="mb-0" />
            <x-input id="price_cents" type="number" min="0" name="price_cents" value="{{ old('price_cents', $course->price_cents) }}" class="w-40" />
            <x-input name="currency" value="{{ old('currency', $course->currency ?? 'NGN') }}" class="w-20" maxlength="3" />
        </div>
    </div>

    <div class="md:col-span-2 flex items-center gap-2">
        <input type="hidden" name="excluded_from_subscription" value="0">
        <input type="checkbox" id="excluded_from_subscription" name="excluded_from_subscription" value="1" @checked(old('excluded_from_subscription', $course->excluded_from_subscription)) class="rounded border-outline-variant">
        <label for="excluded_from_subscription" class="text-body-sm text-on-background">Exclude from the platform subscription (learners must purchase this course separately even if subscribed)</label>
    </div>

    <div class="md:col-span-2">
        <x-label for="thumbnail" value="Thumbnail" />
        @if ($course->thumbnail_path)
            <img src="{{ asset('storage/'.$course->thumbnail_path) }}" class="w-40 h-24 object-cover rounded-lg border border-outline-variant mb-2" alt="Current thumbnail">
        @endif
        <input id="thumbnail" type="file" name="thumbnail" accept="image/*" class="w-full text-body-sm text-on-surface-variant file:mr-4 file:px-4 file:py-2 file:rounded file:border-0 file:bg-surface-container-highest file:text-on-background file:font-label-caps file:text-label-caps file:uppercase">
        @error('thumbnail')
            <p class="text-body-sm text-error mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>

<x-primary-button class="w-auto px-8 mt-6">{{ $course->exists ? 'Save changes' : 'Create course' }}</x-primary-button>
