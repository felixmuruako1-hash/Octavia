@csrf
@if ($session->exists)
    @method('PUT')
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <x-label for="course_id" value="Track" />
        <select id="course_id" name="course_id" required class="w-full bg-surface-container-lowest border border-outline-variant rounded px-4 py-3 text-body-md text-on-background focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-colors">
            @foreach ($cohort->courses as $course)
                <option value="{{ $course->id }}" @selected(old('course_id', $session->course_id) == $course->id)>{{ $course->title }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <x-label for="week_number" value="Week" />
        <x-input id="week_number" type="number" min="1" max="6" name="week_number" value="{{ old('week_number', $session->week_number) }}" required />
    </div>

    <div class="md:col-span-2">
        <x-label for="title" value="Title" />
        <x-input id="title" name="title" value="{{ old('title', $session->title) }}" required autofocus />
        @error('title')
            <p class="text-body-sm text-error mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <x-label for="scheduled_at" value="Scheduled at" />
        <x-input id="scheduled_at" type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at', $session->scheduled_at?->format('Y-m-d\TH:i')) }}" required />
        @error('scheduled_at')
            <p class="text-body-sm text-error mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <x-label for="duration_minutes" value="Duration (minutes)" />
        <x-input id="duration_minutes" type="number" min="1" name="duration_minutes" value="{{ old('duration_minutes', $session->duration_minutes) }}" required />
    </div>

    <div class="md:col-span-2">
        <x-label for="meeting_url" value="Meeting link" />
        <x-input id="meeting_url" type="url" name="meeting_url" value="{{ old('meeting_url', $session->meeting_url) }}" placeholder="https://meet.google.com/..." />
        @error('meeting_url')
            <p class="text-body-sm text-error mt-1">{{ $message }}</p>
        @enderror
    </div>

    @if ($session->exists)
        <div>
            <x-label for="status" value="Status" />
            <select id="status" name="status" class="w-full bg-surface-container-lowest border border-outline-variant rounded px-4 py-3 text-body-md text-on-background focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-colors">
                @foreach (['scheduled', 'completed', 'cancelled'] as $status)
                    <option value="{{ $status }}" @selected($session->status->value === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
        </div>
    @endif
</div>

<x-primary-button class="w-auto px-8 mt-6">{{ $session->exists ? 'Save changes' : 'Schedule session' }}</x-primary-button>
