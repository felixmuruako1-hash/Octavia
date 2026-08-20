@props(['title' => 'Sign in', 'subtitle' => 'Learn deeply. Practice deliberately. Become a professional.'])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? 'Sign in' }} — {{ config('app.name') }}</title>
        @include('partials.theme-init')

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-background text-on-background font-body-md antialiased min-h-screen flex items-center justify-center relative overflow-hidden">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[600px] bg-primary-container/10 rounded-full blur-[120px] pointer-events-none -z-10"></div>

        <x-theme-toggle class="absolute top-6 right-6"/>

        <main class="w-full max-w-md mx-auto px-margin-mobile py-12 space-y-8">
            <div class="text-center space-y-1">
                <a href="{{ url('/') }}" class="text-headline-lg-mobile font-headline-lg-mobile font-bold tracking-tight text-primary">OCTAVIA</a>
                <p class="text-body-sm text-on-surface-variant">{{ $subtitle ?? 'Learn deeply. Practice deliberately. Become a professional.' }}</p>
            </div>

            <div class="bg-surface-container border border-outline-variant rounded-xl p-8 space-y-6">
                {{ $slot }}
            </div>
        </main>
    </body>
</html>
