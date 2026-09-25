<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Join {{ $cohort->title }} — {{ config('app.name') }}</title>
        @include('partials.theme-init')

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        {{-- Same "Kinetic Credibility" type scale as cohorts/show.blade.php --
             see that file's comment for why these are ck-prefixed rather than
             reusing the site-wide Geist-based text-headline-*/text-body-*
             utilities. Form primitives below (x-input, x-label, ...) keep
             their existing site-wide styling deliberately, since they're
             shared across every form in the app. --}}
        <style>
            .text-ck-headline-lg { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; font-size: 28px; line-height: 36px; letter-spacing: -0.015em; }
            @media (min-width: 1024px) { .text-ck-headline-lg { font-size: 32px; line-height: 40px; letter-spacing: -0.02em; } }
            .text-ck-headline-md { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; font-size: 22px; line-height: 30px; letter-spacing: -0.01em; }
            .text-ck-headline-sm { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 600; font-size: 18px; line-height: 26px; }
            .text-ck-body-md { font-family: 'Inter', sans-serif; font-weight: 400; font-size: 15px; line-height: 24px; }
            .text-ck-body-sm { font-family: 'Inter', sans-serif; font-weight: 400; font-size: 13px; line-height: 20px; }
            .text-ck-label-md { font-family: 'JetBrains Mono', monospace; font-weight: 500; font-size: 13px; line-height: 18px; letter-spacing: 0.02em; }
            .text-ck-label-sm { font-family: 'JetBrains Mono', monospace; font-weight: 600; font-size: 11px; line-height: 16px; letter-spacing: 0.06em; }
            .ck-icon { width: 20px; height: 20px; stroke: currentColor; fill: none; stroke-width: 2; }
        </style>
    </head>
    <body class="bg-surface text-on-surface text-ck-body-md antialiased">
        <div class="min-h-screen grid lg:grid-cols-[420px_1fr]">

            {{-- Graphic panel — hero-style gradient + photo, stats, and a closing quote,
                 mirroring the landing page's hero and closing CTA treatment so this
                 feels like a continuation of the same funnel, not a bare form. --}}
            <aside class="relative overflow-hidden bg-gradient-to-br from-[#09331B] via-primary to-[#068644] text-on-primary px-8 py-10 lg:py-12 flex flex-col">
                <div class="absolute inset-0 opacity-10 pointer-events-none">
                    <svg class="w-full h-full">
                        <defs>
                            <pattern id="signup-grid" width="40" height="40" patternUnits="userSpaceOnUse">
                                <path d="M 40 0 L 0 0 0 40" fill="none" stroke="#ffffff" stroke-width="1"/>
                            </pattern>
                        </defs>
                        <rect width="100%" height="100%" fill="url(#signup-grid)"/>
                    </svg>
                </div>
                <div class="absolute -bottom-24 -left-16 w-64 h-64 rounded-full bg-on-primary/10 blur-3xl pointer-events-none"></div>

                <div class="relative z-10 flex flex-col h-full">
                    <a href="{{ route('cohorts.show', $cohort) }}" class="text-ck-headline-sm text-on-primary tracking-tight">Octavia<span class="text-primary-fixed">.</span></a>

                    <div class="mt-10 lg:mt-16">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-on-primary/10 text-primary-fixed text-ck-label-sm uppercase tracking-wider backdrop-blur-sm">
                            <span class="w-1.5 h-1.5 rounded-full bg-primary-fixed animate-pulse"></span>
                            <span>{{ strtoupper($cohort->title) }} ENROLLING</span>
                        </div>
                        <h1 class="text-ck-headline-lg mt-4">Weeks 1 &amp; 2 are free.<br>Pick your track to start.</h1>
                    </div>

                    <div class="relative mt-8 rounded-2xl overflow-hidden shadow-2xl aspect-[4/3] hidden sm:block">
                        <img src="{{ asset('images/herobg.png') }}" alt="" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#09331B]/80 via-transparent to-transparent"></div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 mt-8">
                        @foreach ([
                            ['icon' => 'lock_open', 'label' => '₦0 to start'],
                            ['icon' => 'schedule', 'label' => '6 weeks'],
                            ['icon' => 'layers', 'label' => $cohort->courses->count().' tracks'],
                            ['icon' => 'group', 'label' => 'Live mentorship'],
                        ] as $stat)
                            <div class="flex items-center gap-2 px-3 py-2 rounded-lg bg-on-primary/10 backdrop-blur-sm">
                                <span class="material-symbols-outlined text-primary-fixed text-[18px]">{{ $stat['icon'] }}</span>
                                <span class="text-ck-label-sm">{{ $stat['label'] }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-auto pt-10">
                        <p class="text-ck-body-md text-on-primary/90 italic">&ldquo;Pick your track. Build real skills. Leave with work you can show.&rdquo;</p>
                        <div class="flex items-center gap-2 text-primary-fixed text-ck-label-sm pt-3">
                            <span class="material-symbols-outlined text-[16px]">verified_user</span>
                            <span>No payment details needed for weeks 1 &amp; 2.</span>
                        </div>
                    </div>
                </div>
            </aside>

            {{-- Form --}}
            <main class="w-full px-6 py-10 lg:py-14 flex justify-center">
                <div class="w-full max-w-xl space-y-8">
                    <div class="flex items-center justify-between lg:justify-end">
                        <a href="{{ route('cohorts.show', $cohort) }}" class="lg:hidden text-ck-headline-sm text-on-surface">Octavia<span class="text-primary">.</span></a>
                        <x-theme-toggle/>
                    </div>

                    <div class="space-y-1">
                        <h2 class="text-ck-headline-lg text-on-surface">Join {{ $cohort->title }}</h2>
                        <p class="text-ck-body-sm text-on-surface-variant">Choose one track below — you can always explore the others later.</p>
                    </div>

                    <x-validation-errors />

                    <form method="POST" action="{{ route('cohorts.signup.store', $cohort) }}" class="space-y-8">
                        @csrf

                        <fieldset class="space-y-4">
                            <legend class="text-ck-label-sm text-on-surface-variant uppercase tracking-wider mb-1">Choose your track</legend>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @foreach ($cohort->courses as $index => $course)
                                    @php $copy = $trackCopy[$index] ?? null; @endphp
                                    <label class="group block bg-surface-container-lowest border border-outline-variant rounded-xl p-4 cursor-pointer has-[:checked]:border-primary has-[:checked]:ring-1 has-[:checked]:ring-primary has-[:checked]:bg-primary-container/20 transition-colors">
                                        <div class="flex items-start gap-3">
                                            <input type="radio" name="course_id" value="{{ $course->id }}" class="mt-1 accent-primary" required @checked(old('course_id') == $course->id)>
                                            <div class="min-w-0">
                                                <div class="flex items-center gap-2 mb-1.5">
                                                    <div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-primary shrink-0">
                                                        @if ($copy)
                                                            <svg class="ck-icon" viewBox="0 0 24 24">{!! $copy['icon'] !!}</svg>
                                                        @endif
                                                    </div>
                                                    <span class="text-ck-label-sm text-on-surface-variant uppercase tracking-wider truncate">{{ $copy['category'] ?? '' }}</span>
                                                </div>
                                                <span class="block text-ck-headline-sm text-on-surface">{{ $course->title }}</span>
                                                <span class="block text-ck-body-sm text-on-surface-variant mt-1">{{ $course->subtitle }}</span>
                                                <span class="block text-ck-label-md text-primary mt-2">Free weeks 1-2 &middot; ₦{{ number_format($course->pivot->price_cents / 100) }} for weeks 3-6</span>
                                            </div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                            <x-input-error :messages="$errors->get('course_id')" />
                        </fieldset>

                        @auth
                            <fieldset class="space-y-5 bg-surface-container-lowest border border-outline-variant rounded-xl p-6">
                                <legend class="text-ck-label-sm text-on-surface-variant uppercase tracking-wider px-1">Your details</legend>

                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined text-primary text-[22px]">check_circle</span>
                                    <p class="text-ck-body-sm text-on-surface-variant">Signing up as <strong class="text-on-surface">{{ auth()->user()->email }}</strong>.</p>
                                </div>

                                <div>
                                    <x-label for="phone" value="Phone number" />
                                    <x-input id="phone" type="tel" name="phone" :value="old('phone', auth()->user()->phone)" required autocomplete="tel" placeholder="e.g. 08012345678" />
                                    <x-input-error :messages="$errors->get('phone')" />
                                    <p class="text-ck-body-sm text-on-surface-variant mt-1.5">Used for live class reminders and session logistics.</p>
                                </div>
                            </fieldset>
                        @else
                            <fieldset class="space-y-5 bg-surface-container-lowest border border-outline-variant rounded-xl p-6">
                                <legend class="text-ck-label-sm text-on-surface-variant uppercase tracking-wider px-1">Create your account</legend>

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
                                    <x-label for="phone" value="Phone number" />
                                    <x-input id="phone" type="tel" name="phone" :value="old('phone')" required autocomplete="tel" placeholder="e.g. 08012345678" />
                                    <x-input-error :messages="$errors->get('phone')" />
                                    <p class="text-ck-body-sm text-on-surface-variant mt-1.5">Used for live class reminders and session logistics.</p>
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

                                <p class="text-ck-body-sm text-on-surface-variant">
                                    Already have an account? <x-text-link href="{{ route('login') }}">Sign in</x-text-link>, then come back here to pick your track.
                                </p>
                            </fieldset>
                        @endauth

                        <x-primary-button class="!py-4 shadow-lg shadow-primary/20">Start free — weeks 1 &amp; 2</x-primary-button>
                    </form>
                </div>
            </main>
        </div>
    </body>
</html>
