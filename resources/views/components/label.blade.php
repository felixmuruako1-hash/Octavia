@props(['value' => null])

<label {{ $attributes->merge(['class' => 'block text-label-caps font-label-caps text-on-surface-variant uppercase tracking-wider mb-2']) }}>
    {{ $value ?? $slot }}
</label>
