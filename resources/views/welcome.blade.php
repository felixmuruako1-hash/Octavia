<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name') }} — Learn. Practice. Build. Ship.</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-background text-on-background font-body-md antialiased min-h-screen flex items-center justify-center">
        <main class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop text-center space-y-6">
            <span class="text-label-caps font-label-caps text-primary uppercase tracking-wider">Developer Mentorship Platform</span>
            <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Octavia</h1>
            <p class="text-body-md text-on-surface-variant max-w-xl mx-auto">
                Learn &rarr; Practice &rarr; Build &rarr; Get Feedback &rarr; Improve &rarr; Become a professional developer.
            </p>
            <div class="flex items-center justify-center gap-4 pt-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-6 py-3 bg-primary text-on-primary rounded font-label-caps text-label-caps uppercase hover:bg-primary-fixed transition-colors">Go to dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="px-6 py-3 bg-primary text-on-primary rounded font-label-caps text-label-caps uppercase hover:bg-primary-fixed transition-colors">Sign in</a>
                        <a href="{{ route('register') }}" class="px-6 py-3 border border-outline-variant text-on-background rounded font-label-caps text-label-caps uppercase hover:border-primary transition-colors">Create account</a>
                    @endauth
                @endif
            </div>
        </main>
    </body>
</html>
