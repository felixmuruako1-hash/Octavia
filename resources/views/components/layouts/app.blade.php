@props(['title' => null, 'vite' => []])
@php
    $navItems ??= \App\Support\Navigation\NavigationBuilder::forUser(auth()->user());
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $title ? $title.' — ' : '' }}{{ config('app.name') }}</title>
        @include('partials.theme-init')

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet">

        {{-- Page-specific entries (e.g. the coding sandbox's CodeMirror
             bundle) load before app.js so their `alpine:init` listeners
             register before Alpine.start() fires. --}}
        @vite([...$vite, 'resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="bg-background text-on-background font-body-md antialiased min-h-screen flex overflow-hidden" x-data="{ sidebarOpen: false }">

        {{-- Navigation Drawer (Desktop) --}}
        <aside class="hidden md:flex flex-col gap-unit p-gutter h-full fixed left-0 w-72 bg-surface-container border-r border-outline-variant shadow-xl z-50">
            <x-nav.brand :user="auth()->user()" />
            <x-nav.links :items="$navItems" class="flex-1" />
            <div class="mt-auto border-t border-outline-variant pt-4 space-y-1">
                <x-nav.link href="{{ route('profile.edit') }}" icon="settings" :active="request()->routeIs('profile.*')">Settings</x-nav.link>
                <x-nav.logout-button />
            </div>
        </aside>

        {{-- Mobile slide-out drawer --}}
        <aside
            x-show="sidebarOpen"
            x-cloak
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="-translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"
            class="md:hidden flex flex-col gap-unit p-gutter h-full fixed left-0 top-0 w-72 bg-surface-container border-r border-outline-variant shadow-xl z-50"
            @click.outside="sidebarOpen = false"
        >
            <x-nav.brand :user="auth()->user()" />
            <x-nav.links :items="$navItems" class="flex-1" />
            <div class="mt-auto border-t border-outline-variant pt-4 space-y-1">
                <x-nav.link href="{{ route('profile.edit') }}" icon="settings" :active="request()->routeIs('profile.*')">Settings</x-nav.link>
                <x-nav.logout-button />
            </div>
        </aside>

        <div class="flex-1 md:ml-72 flex flex-col h-screen overflow-hidden relative">
            <div class="absolute top-0 left-1/4 w-[800px] h-[600px] bg-primary-container/10 rounded-full blur-[120px] pointer-events-none -z-10"></div>

            <header class="bg-background/80 backdrop-blur-md border-b border-outline-variant flex justify-between items-center w-full px-gutter h-16 shrink-0 z-40 sticky top-0 md:hidden">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = true" class="text-on-surface-variant hover:bg-surface-container-highest p-2 rounded-full transition-colors">
                        <span class="material-symbols-outlined">menu</span>
                    </button>
                    <span class="text-headline-lg-mobile font-headline-lg-mobile font-bold tracking-tight text-primary">OCTAVIA</span>
                </div>
                <div class="flex items-center gap-2">
                    <x-theme-toggle/>
                    <x-nav.bell :user="auth()->user()" />
                    <x-avatar :user="auth()->user()" size="w-8 h-8"/>
                </div>
            </header>

            <header class="hidden md:flex justify-end items-center gap-2 w-full px-margin-desktop h-16 shrink-0 z-40">
                <x-theme-toggle/>
                <x-nav.bell :user="auth()->user()" />
            </header>

            <main class="flex-1 overflow-y-auto p-margin-mobile md:p-margin-desktop scroll-smooth pb-24 md:pb-margin-desktop">
                <div class="max-w-container-max mx-auto space-y-8">
                    {{ $slot }}
                </div>
            </main>
        </div>

        {{-- BottomNavBar (Mobile) --}}
        {{-- Coding Sandbox is excluded here (desktop sidebar still shows it) so the
             limited mobile bar has room for the other student-facing sections. --}}
        <nav class="md:hidden fixed bottom-0 left-0 w-full flex justify-around items-center h-20 px-4 pb-safe bg-surface-container-low border-t border-outline-variant z-40 rounded-t-xl shadow-lg">
            @foreach ($navItems->reject(fn ($item) => $item['route'] === 'coding.index')->take(5) as $item)
                <a href="{{ $item['href'] }}" class="flex flex-col items-center justify-center transition-all {{ $item['active'] ? 'text-primary scale-90' : 'text-on-secondary-container opacity-70 hover:text-primary' }}">
                    <span class="material-symbols-outlined" @if($item['active']) style="font-variation-settings: 'FILL' 1;" @endif>{{ $item['icon'] }}</span>
                    <span class="text-label-caps font-label-caps mt-1">{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <x-whatsapp-chat />

        @livewireScripts
        {{ $scripts ?? '' }}
    </body>
</html>
