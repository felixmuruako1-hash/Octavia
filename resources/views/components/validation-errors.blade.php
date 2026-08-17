@if ($errors->any())
    <div {{ $attributes->merge(['class' => 'bg-error-container/20 border border-error/40 rounded-lg px-4 py-3']) }}>
        <p class="text-body-sm text-error font-medium">{{ __('Whoops! Something went wrong.') }}</p>
        <ul class="mt-2 list-disc list-inside space-y-1">
            @foreach ($errors->all() as $error)
                <li class="text-body-sm text-error">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
