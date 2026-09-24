@csrf
@if ($cohort->exists)
    @method('PUT')
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="md:col-span-2">
        <x-label for="title" value="Title" />
        <x-input id="title" name="title" value="{{ old('title', $cohort->title) }}" required autofocus />
        @error('title')
            <p class="text-body-sm text-error mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <x-label for="description" value="Description" />
        <textarea id="description" name="description" rows="3" class="w-full bg-surface-container-lowest border border-outline-variant rounded px-4 py-3 text-body-md text-on-background focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-colors">{{ old('description', $cohort->description) }}</textarea>
    </div>

    <div>
        <x-label for="starts_at" value="Starts at" />
        <x-input id="starts_at" type="date" name="starts_at" value="{{ old('starts_at', $cohort->starts_at?->format('Y-m-d')) }}" />
        @error('starts_at')
            <p class="text-body-sm text-error mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <x-label for="ends_at" value="Ends at" />
        <x-input id="ends_at" type="date" name="ends_at" value="{{ old('ends_at', $cohort->ends_at?->format('Y-m-d')) }}" />
        @error('ends_at')
            <p class="text-body-sm text-error mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <x-label for="free_weeks" value="Free weeks" />
        <x-input id="free_weeks" type="number" min="1" max="6" name="free_weeks" value="{{ old('free_weeks', $cohort->free_weeks) }}" required />
        @error('free_weeks')
            <p class="text-body-sm text-error mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>

<x-primary-button class="w-auto px-8 mt-6">{{ $cohort->exists ? 'Save changes' : 'Create cohort' }}</x-primary-button>
