<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Join {{ $cohort->title }} — {{ config('app.name') }}</title>
        @include('partials.theme-init')

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-background text-on-background font-body-md antialiased min-h-screen relative">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[600px] bg-primary-container/10 rounded-full blur-[120px] pointer-events-none -z-10"></div>

        <x-theme-toggle class="absolute top-6 right-6"/>

        <main class="w-full max-w-3xl mx-auto px-margin-mobile py-16 space-y-8">
            <div class="text-center space-y-2">
                <a href="{{ route('cohorts.show', $cohort) }}" class="text-headline-lg-mobile font-headline-lg-mobile font-bold tracking-tight text-primary">OCTAVIA</a>
                <h1 class="font-headline-lg text-headline-lg text-on-background">Join {{ $cohort->title }}</h1>
                <p class="text-body-sm text-on-surface-variant">Weeks 1 &amp; 2 are free. Pick a track to get started.</p>
            </div>

            <x-validation-errors />

            <form method="POST" action="{{ route('cohorts.signup.store', $cohort) }}" class="space-y-8">
                @csrf

                <fieldset class="space-y-4">
                    <legend class="text-label-caps font-label-caps text-on-surface-variant uppercase tracking-wider mb-2">Choose your track</legend>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach ($cohort->courses as $index => $course)
                            @php $copy = $trackCopy[$index] ?? null; @endphp
                            <label class="block bg-surface-container border border-outline-variant rounded-xl p-5 cursor-pointer has-[:checked]:border-primary has-[:checked]:bg-surface-container-high transition-colors">
                                <div class="flex items-start gap-3">
                                    <input type="radio" name="course_id" value="{{ $course->id }}" class="mt-1 accent-primary" required @checked(old('course_id') == $course->id)>
                                    <div>
                                        <span class="block text-body-md font-bold text-on-background">{{ $course->title }}</span>
                                        <span class="block text-body-sm text-on-surface-variant mt-1">{{ $course->subtitle }}</span>
                                        <span class="block text-code-md font-code-md text-primary mt-2">Free weeks 1-2 · ₦{{ number_format($course->pivot->price_cents / 100) }} to unlock weeks 3-6</span>
                                        @if ($copy)
                                            <span class="block text-body-sm text-on-surface-variant mt-2">{{ $copy['outcome'] }}</span>
                                        @endif
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                    <x-input-error :messages="$errors->get('course_id')" />
                </fieldset>

                @auth
                    <div class="bg-surface-container border border-outline-variant rounded-xl p-5">
                        <p class="text-body-sm text-on-surface-variant">Signing up as <strong class="text-on-background">{{ auth()->user()->email }}</strong>.</p>
                    </div>
                @else
                    <fieldset class="space-y-5 bg-surface-container border border-outline-variant rounded-xl p-6">
                        <legend class="text-label-caps font-label-caps text-on-surface-variant uppercase tracking-wider px-1">Create your account</legend>

                        <div>
                            <x-label for="name" value="Full name" />
                            <x-input id="name" type="text" name="name" :value="old('name')" required autocomplete="name" />
                            <x-input-error :messages="$errors->get('name')" />
                        </div>

                        <div>
                            <x-label for="email" value="Email" />
                            <x-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" />
                            <x-input-error :messages="$errors->get('email')" />
                        </div>

                        <div>
                            <x-label for="password" value="Password" />
                            <x-input id="password" type="password" name="password" required autocomplete="new-password" />
                            <x-input-error :messages="$errors->get('password')" />
                        </div>

                        <div>
                            <x-label for="password_confirmation" value="Confirm password" />
                            <x-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
                            <x-input-error :messages="$errors->get('password_confirmation')" />
                        </div>

                        <p class="text-body-sm text-on-surface-variant">
                            Already have an account? <x-text-link href="{{ route('login') }}">Sign in</x-text-link>, then come back here to pick your track.
                        </p>
                    </fieldset>
                @endauth

                <x-primary-button>Start free — weeks 1 &amp; 2</x-primary-button>
            </form>
        </main>
    </body>
</html>
