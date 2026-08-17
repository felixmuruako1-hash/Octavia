@props(['href', 'icon', 'active' => false])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors duration-100 '.($active ? 'bg-primary-container text-on-primary-container font-bold' : 'text-on-surface-variant hover:bg-surface-container-highest opacity-80 hover:opacity-100')]) }}>
    <span class="material-symbols-outlined" @if($active) style="font-variation-settings: 'FILL' 1;" @endif>{{ $icon }}</span>
    <span class="text-label-caps font-label-caps">{{ $slot }}</span>
</a>
