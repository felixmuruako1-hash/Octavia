{{-- A small "HUD" accent frame — four corner brackets in the primary
     color — used around the lesson video player per the mockup's
     technical/viewfinder aesthetic. --}}
<div {{ $attributes->merge(['class' => 'relative']) }}>
    <span class="pointer-events-none absolute -top-px -left-px z-20 w-7 h-7 border-t-2 border-l-2 border-primary rounded-tl-xl"></span>
    <span class="pointer-events-none absolute -top-px -right-px z-20 w-7 h-7 border-t-2 border-r-2 border-primary rounded-tr-xl"></span>
    <span class="pointer-events-none absolute -bottom-px -left-px z-20 w-7 h-7 border-b-2 border-l-2 border-primary rounded-bl-xl"></span>
    <span class="pointer-events-none absolute -bottom-px -right-px z-20 w-7 h-7 border-b-2 border-r-2 border-primary rounded-br-xl"></span>
    {{ $slot }}
</div>
