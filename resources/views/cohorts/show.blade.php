<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $cohort->title }} — {{ config('app.name') }}</title>
        @include('partials.theme-init')

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-background text-on-background font-body-md antialiased min-h-screen flex flex-col">

        <nav class="w-full sticky top-0 z-50 bg-surface/95 backdrop-blur-md border-b border-outline-variant">
            <div class="flex justify-between items-center w-full px-margin-mobile md:px-margin-desktop py-4 max-w-container-max mx-auto">
                <a href="{{ url('/') }}" class="text-headline-lg-mobile font-headline-lg-mobile font-bold text-primary">Octavia</a>

                <div class="hidden md:flex items-center gap-8 font-label-caps text-label-caps">
                    <a href="#tracks" class="text-on-surface-variant hover:text-primary transition-colors duration-200">Tracks</a>
                    <a href="#program" class="text-on-surface-variant hover:text-primary transition-colors duration-200">How It Works</a>
                    <a href="#pricing" class="text-on-surface-variant hover:text-primary transition-colors duration-200">Pricing</a>
                </div>

                <div class="flex items-center gap-2">
                    <x-theme-toggle/>
                    @auth
                        <a href="{{ route('dashboard') }}" class="bg-primary-container text-on-primary-container font-label-caps text-label-caps px-6 py-2 rounded active:opacity-80 transition-opacity glow-btn">Dashboard</a>
                    @endauth
                    <a href="{{ route('cohorts.signup.create', $cohort) }}" class="bg-primary-container text-on-primary-container font-label-caps text-label-caps px-6 py-2 rounded active:opacity-80 transition-opacity glow-btn">Join Free</a>
                </div>
            </div>
        </nav>

        <main class="flex-1">
            {{-- Hero --}}
            <section class="relative w-full min-h-[70vh] flex items-center justify-center overflow-hidden">
                <div class="absolute inset-0 z-0 bg-cover bg-center opacity-70" style="background-image: url('{{ asset('images/herobg.png') }}')"></div>
                <div class="absolute inset-0 bg-primary-container/20 blur-[140px]"></div>
                <div class="absolute inset-0 bg-gradient-to-b from-black/25 via-black/55 to-background"></div>

                <div class="relative z-10 text-center px-margin-mobile md:px-margin-desktop max-w-4xl mx-auto flex flex-col items-center gap-8 py-24">
                    <span class="font-label-caps text-label-caps text-primary-fixed-dim uppercase tracking-wider border border-white/15 rounded-full px-4 py-1.5 bg-black/30 backdrop-blur-md">{{ $cohort->title }}</span>
                    <h1 class="font-headline-xl text-headline-xl text-white drop-shadow-lg">
                        Ten Skills. One Cohort. <br class="hidden md:block"> <span class="text-primary-fixed-dim">Real Careers.</span>
                    </h1>
                    <p class="font-body-md text-body-md text-secondary-fixed-dim max-w-2xl">
                        Hands-on, project-based courses in software, hardware, marketing, AI content, security and IT. Pick your track. Build real skills. Leave with work you can show.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 mt-4">
                        <a href="{{ route('cohorts.signup.create', $cohort) }}" class="bg-primary text-on-primary font-label-caps text-label-caps px-8 py-3 rounded-lg glow-btn text-center">
                            Start Free — Weeks 1 &amp; 2
                        </a>
                        <a href="#tracks" class="border border-white/25 text-white hover:border-primary-fixed-dim hover:text-primary-fixed-dim font-label-caps text-label-caps px-8 py-3 rounded-lg transition-colors duration-200 bg-black/30 backdrop-blur-md text-center">
                            See the 10 tracks
                        </a>
                    </div>
                    <p class="text-body-sm text-white/70">No card required to start. Unlock weeks 3-6 only if you decide to continue.</p>
                </div>
            </section>

            {{-- How the program works --}}
            <section id="program" class="w-full bg-surface-container-lowest py-24 border-y border-outline-variant">
                <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop">
                    <div class="mb-16 text-center">
                        <h2 class="font-headline-lg text-headline-lg text-on-background mb-2">How Cohort 1 Works</h2>
                        <p class="font-body-md text-body-md text-on-surface-variant">Six weeks. One track. A real result.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                        @foreach ([
                            ['n' => 'Weeks 1-2', 'title' => 'Learn Free', 'copy' => 'Pick one of 10 tracks and start immediately — full lesson access, no payment required.'],
                            ['n' => 'Weeks 3-6', 'title' => 'Go Deeper', 'copy' => 'Unlock the rest of the curriculum for your track, priced per track, whenever you decide to continue.'],
                            ['n' => 'Every Week', 'title' => 'Live Class', 'copy' => 'A scheduled live class for your track each week, plus the recording if you miss it.'],
                            ['n' => 'On Completion', 'title' => 'Get Ahead', 'copy' => 'A certificate, CV/resume coaching, gig-hunting tips, and internship referral for our top performers.'],
                        ] as $step)
                            <div class="relative pl-6 border-l border-outline-variant pb-4 md:pb-0 md:border-l-0 md:border-t md:pt-6 md:pl-0">
                                <div class="text-code-md font-code-md text-primary mb-2 md:mb-0 md:mt-6">{{ $step['n'] }}</div>
                                <h4 class="font-headline-lg-mobile text-headline-lg-mobile text-on-surface mb-2 mt-2">{{ $step['title'] }}</h4>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $step['copy'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- Tracks --}}
            <section id="tracks" class="w-full px-margin-mobile md:px-margin-desktop py-24 max-w-container-max mx-auto">
                <div class="text-center mb-16">
                    <h2 class="font-headline-lg text-headline-lg text-on-background mb-4">Pick Your Track</h2>
                    <p class="font-body-md text-body-md text-on-surface-variant max-w-2xl mx-auto">Ten hands-on, project-based tracks. Weeks 1-2 are free on every one of them.</p>
                </div>

                <div id="pricing" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter">
                    @foreach ($cohort->courses as $index => $course)
                        @php $copy = $trackCopy[$index] ?? null; @endphp
                        <div class="glass-panel border border-outline-variant/40 p-6 rounded-xl flex flex-col group hover:border-primary/50 transition-colors duration-300">
                            <span class="font-label-caps text-label-caps text-primary uppercase tracking-wider mb-2">Track {{ $index + 1 }}</span>
                            <h3 class="font-headline-lg-mobile text-headline-lg-mobile text-on-background mb-1">{{ $course->title }}</h3>
                            <p class="font-body-sm text-body-sm text-on-surface-variant mb-4">{{ $course->subtitle }}</p>

                            @if ($copy)
                                <div class="mb-4">
                                    <b class="block text-label-caps font-label-caps text-on-surface-variant uppercase mb-2">You'll learn</b>
                                    <ul class="space-y-1 text-body-sm text-on-surface-variant list-disc list-inside">
                                        @foreach (array_slice($copy['learn'], 0, 3) as $item)
                                            <li>{{ $item }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                                <p class="text-body-sm text-on-background mb-4 flex-grow">{{ $copy['outcome'] }}</p>
                            @endif

                            <div class="flex items-center justify-between mt-auto pt-4 border-t border-outline-variant">
                                <span class="text-body-sm text-on-surface-variant">Weeks 3-6</span>
                                <span class="text-headline-lg-mobile font-headline-lg-mobile text-primary">₦{{ number_format($course->pivot->price_cents / 100) }}</span>
                            </div>
                            <a href="{{ route('cohorts.signup.create', $cohort) }}" class="mt-4 font-label-caps text-label-caps text-on-surface border border-outline px-4 py-2 rounded hover:bg-surface-container-high transition-colors w-full text-center">Start free</a>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Why join --}}
            <section class="w-full px-margin-mobile md:px-margin-desktop py-24 max-w-container-max mx-auto">
                <div class="glass-panel border border-outline-variant/40 rounded-xl p-8 md:p-12 grid grid-cols-1 lg:grid-cols-3 gap-8">
                    @foreach ([
                        ['icon' => 'workspace_premium', 'title' => 'A real certificate', 'copy' => 'Complete your track through week 6 and earn a certificate you can show employers or clients.'],
                        ['icon' => 'description', 'title' => 'CV &amp; resume coaching', 'copy' => 'Paid-tier students get a dedicated Career Toolkit: CV writing, gig-hunting, interview prep.'],
                        ['icon' => 'handshake', 'title' => 'Internship referral', 'copy' => 'Our best-performing paid students are considered for internship referrals to partner organizations.'],
                    ] as $item)
                        <div class="text-center">
                            <span class="material-symbols-outlined text-primary text-4xl mb-3">{{ $item['icon'] }}</span>
                            <h3 class="font-headline-lg-mobile text-headline-lg-mobile text-on-background mb-2">{!! $item['title'] !!}</h3>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $item['copy'] }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="w-full px-margin-mobile md:px-margin-desktop pb-24 max-w-3xl mx-auto text-center">
                <p class="q border-l-4 border-primary pl-6 font-body-md text-body-md italic text-on-surface-variant">
                    "Pick your track. Build real skills. Leave with work you can show."
                </p>
                <a href="{{ route('cohorts.signup.create', $cohort) }}" class="inline-block mt-8 bg-primary text-on-primary font-label-caps text-label-caps px-8 py-3 rounded-lg glow-btn">
                    Join {{ $cohort->title }} Free
                </a>
            </section>
        </main>

        <footer class="w-full py-12 bg-surface-container-lowest border-t border-outline-variant">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
                <div class="font-label-caps text-label-caps font-bold text-primary">Octavia</div>
                <div class="font-body-sm text-body-sm text-on-surface-variant text-center md:text-right">
                    &copy; {{ now()->year }} ThinkShift Innovation and Solutions.
                </div>
            </div>
        </footer>
    </body>
</html>
