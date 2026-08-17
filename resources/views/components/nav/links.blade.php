@props(['items'])

<nav {{ $attributes->merge(['class' => 'flex flex-col gap-2']) }}>
    @foreach ($items as $item)
        <x-nav.link :href="$item['href']" :icon="$item['icon']" :active="$item['active']">
            {{ $item['label'] }}
        </x-nav.link>
    @endforeach
</nav>
