@csrf
@if ($category->exists)
    @method('PUT')
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="md:col-span-2">
        <x-label for="name" value="Name" />
        <x-input id="name" name="name" value="{{ old('name', $category->name) }}" required autofocus />
        @error('name')
            <p class="text-body-sm text-error mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <x-label for="description" value="Description" />
        <textarea id="description" name="description" rows="3" class="w-full bg-surface-container-lowest border border-outline-variant rounded px-4 py-3 text-body-md text-on-background focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-colors">{{ old('description', $category->description) }}</textarea>
    </div>

    <div>
        <x-label for="icon" value="Icon (Material Symbol name)" />
        <x-input id="icon" name="icon" value="{{ old('icon', $category->icon) }}" placeholder="e.g. code, storage, terminal" />
    </div>

    <div>
        <x-label for="order" value="Display order" />
        <x-input id="order" type="number" min="0" name="order" value="{{ old('order', $category->order) }}" />
    </div>
</div>

<x-primary-button class="w-auto px-8 mt-6">{{ $category->exists ? 'Save changes' : 'Create category' }}</x-primary-button>
