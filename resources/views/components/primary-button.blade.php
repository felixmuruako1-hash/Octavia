@props(['type' => 'submit'])

<button type="{{ $type }}" {{ $attributes->merge(['class' => 'w-full flex items-center justify-center px-6 py-3 bg-primary text-on-primary rounded font-label-caps text-label-caps uppercase hover:bg-primary-fixed transition-colors disabled:opacity-50 disabled:cursor-not-allowed']) }}>
    {{ $slot }}
</button>
