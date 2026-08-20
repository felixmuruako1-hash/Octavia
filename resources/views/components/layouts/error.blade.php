@props(['code', 'heading', 'message', 'icon' => 'error'])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $code }} — {{ $heading }} — {{ config('app.name') }}</title>
        @include('partials.theme-init')

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-background text-on-background font-body-md antialiased min-h-screen flex flex-col">
        <header class="w-full px-margin-mobile md:px-margin-desktop py-6 flex items-center justify-between max-w-container-max mx-auto">
            <a href="/" class="text-headline-lg-mobile font-headline-lg-mobile font-bold tracking-tight text-primary">OCTAVIA</a>
            <x-theme-toggle />
        </header>

        <main class="flex-1 flex items-center justify-center px-margin-mobile md:px-margin-desktop">
            <div class="max-w-lg w-full text-center space-y-6">
                <div class="relative inline-flex items-center justify-center mx-auto">
                    <span class="absolute inset-0 bg-primary-container/10 rounded-full blur-[60px]"></span>
                    <span class="material-symbols-outlined relative text-primary text-6xl">{{ $icon }}</span>
                </div>

                <div class="space-y-2">
                    <p class="text-label-caps font-label-caps text-primary uppercase tracking-wider">Error {{ $code }}</p>
                    <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">{{ $heading }}</h1>
                    <p class="text-body-md text-on-surface-variant">{{ $message }}</p>
                </div>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
                    {{ $slot }}
                    <a href="/" class="px-6 py-3 bg-primary text-on-primary rounded font-label-caps text-label-caps uppercase hover:bg-primary-fixed transition-colors">Go home</a>
                    <button type="button" onclick="history.back()" class="px-6 py-3 border border-outline-variant text-on-background rounded font-label-caps text-label-caps uppercase hover:border-primary transition-colors">Go back</button>
                </div>
            </div>
        </main>
    </body>
</html>
