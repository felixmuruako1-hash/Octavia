<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name') }} — Learn Deeply. Practice Deliberately. Become a Professional.</title>
        @include('partials.theme-init')

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-background text-on-background font-body-md antialiased min-h-screen flex flex-col">

        {{-- Top nav --}}
        <nav class="w-full sticky top-0 z-50 bg-surface/95 backdrop-blur-md border-b border-outline-variant">
            <div class="flex justify-between items-center w-full px-margin-mobile md:px-margin-desktop py-4 max-w-container-max mx-auto">
                <a href="{{ url('/') }}" class="text-headline-lg-mobile font-headline-lg-mobile font-bold text-primary">Octavia</a>

                <div class="hidden md:flex items-center gap-8 font-label-caps text-label-caps">
                    <a href="#pathways" class="text-primary border-b-2 border-primary pb-1">Tracks</a>
                    <a href="{{ auth()->check() ? route('mentorship.index') : route('register') }}" class="text-on-surface-variant hover:text-primary transition-colors duration-200">Mentorship</a>
                    <a href="#how-it-works" class="text-on-surface-variant hover:text-primary transition-colors duration-200">How It Works</a>
                    <a href="#partners" class="text-on-surface-variant hover:text-primary transition-colors duration-200">For Companies</a>
                </div>

                <div class="flex items-center gap-2">
                    <x-theme-toggle/>
                    @auth
                        <a href="{{ route('dashboard') }}" class="bg-primary-container text-on-primary-container font-label-caps text-label-caps px-6 py-2 rounded active:opacity-80 transition-opacity glow-btn">Go to dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="font-label-caps text-label-caps text-on-surface hover:text-primary transition-colors duration-200 hidden md:block">Sign In</a>
                        <a href="{{ route('register') }}" class="bg-primary-container text-on-primary-container font-label-caps text-label-caps px-6 py-2 rounded active:opacity-80 transition-opacity glow-btn">Join Now</a>
                    @endauth
                </div>
            </div>
        </nav>

        <main class="flex-1">
            {{-- Hero — always rendered against a dark scrim over the photo,
                 independent of the active theme (light or dark), since a
                 washed-out light gradient here was erasing the artwork and
                 the mockup's pale hero text before it ever reached the fold. --}}
            <section class="relative w-full min-h-[80vh] flex items-center justify-center overflow-hidden">
                <div class="absolute inset-0 z-0 bg-cover bg-center opacity-70" style="background-image: url('{{ asset('images/herobg.png') }}')"></div>
                <div class="absolute inset-0 bg-primary-container/20 blur-[140px]"></div>
                <div class="absolute inset-0 bg-gradient-to-b from-black/25 via-black/55 to-background"></div>

                <div class="relative z-10 text-center px-margin-mobile md:px-margin-desktop max-w-4xl mx-auto flex flex-col items-center gap-8">
                    <span class="font-label-caps text-label-caps text-primary-fixed-dim uppercase tracking-wider border border-white/15 rounded-full px-4 py-1.5 bg-black/30 backdrop-blur-md">For Serious Learners</span>
                    <h1 class="font-headline-xl text-headline-xl text-white drop-shadow-lg">
                        Don't Just Learn a Skill. <br class="hidden md:block"> <span class="text-primary-fixed-dim">Master It.</span>
                    </h1>
                    <p class="font-body-md text-body-md text-secondary-fixed-dim max-w-2xl">
                        Octavia is where serious learners develop deep expertise through focused micro-courses, deliberate practice, mentorship from senior engineers, and real-world experience — not another pile of videos to half-watch.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 mt-4">
                        <a href="{{ auth()->check() ? route('courses.index') : route('register') }}" class="bg-primary text-on-primary font-label-caps text-label-caps px-8 py-3 rounded-lg glow-btn text-center">
                            Begin Your Journey
                        </a>
                        <a href="#pathways" class="border border-white/25 text-white hover:border-primary-fixed-dim hover:text-primary-fixed-dim font-label-caps text-label-caps px-8 py-3 rounded-lg transition-colors duration-200 bg-black/30 backdrop-blur-md text-center">
                            Explore Tracks
                        </a>
                    </div>
                </div>
            </section>

            {{-- Pathways --}}
            <section id="pathways" class="w-full px-margin-mobile md:px-margin-desktop py-24 max-w-container-max mx-auto">
                <div class="text-center mb-16">
                    <h2 class="font-headline-lg text-headline-lg text-on-background mb-4">Choose Your Track</h2>
                    <p class="font-body-md text-body-md text-on-surface-variant">Structured paths built from focused micro-courses — each one a clearly defined competency, together a professional direction.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
                    @foreach ([
                        ['title' => 'Frontend Engineering', 'copy' => 'Progress from web fundamentals to designing, building, testing, and shipping modern frontend applications you can stand behind.'],
                        ['title' => 'Backend Engineering', 'copy' => 'Develop the ability to design robust APIs, model real data, and build architectures that hold up under real usage.'],
                        ['title' => 'DevOps & Cloud', 'copy' => 'Build practical ability with deployment automation, containers, and infrastructure — the skills that keep production systems running.'],
                    ] as $track)
                        <div class="glass-panel border border-outline-variant/40 p-8 rounded-xl flex flex-col items-center text-center group hover:border-primary/50 transition-colors duration-300">
                            <div class="w-full h-48 mb-6 rounded-lg overflow-hidden relative">
                                <div class="bg-cover bg-center w-full h-full opacity-80 group-hover:scale-105 transition-transform duration-500" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBFCy3gMR-hTJAStTVn8bdDUJq6pEZmYyqyU_uVs4SHaXXgRU7ZqGjJm67RWfcwjRGdXeBLoW-wyO8viPXVmzZbCyTOuqpsa5pLFJjVSztU5DMZdTMrMPOEKTwH9Fpr1lFlKaASKOndkZlWg1SdAFvcAEO0G8MTOS53H03lKTQJC1xqH55hg3ncYpeA6lRINmomP7ss8jPpJe_JIE4p3_A7uIggG74kWJfsKfLitWxi_1c8ovU4Ho0-')"></div>
                            </div>
                            <h3 class="font-headline-lg-mobile text-headline-lg-mobile text-primary mb-2">{{ $track['title'] }}</h3>
                            <p class="font-body-sm text-body-sm text-on-surface-variant mb-6 flex-grow">{{ $track['copy'] }}</p>
                            <a href="{{ auth()->check() ? route('tracks.index') : route('register') }}" class="font-label-caps text-label-caps text-on-surface border border-outline px-4 py-2 rounded hover:bg-surface-container-high transition-colors w-full">Explore Track</a>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- How it works --}}
            <section id="how-it-works" class="w-full bg-surface-container-lowest py-24 border-y border-outline-variant">
                <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop">
                    <div class="mb-16">
                        <h2 class="font-headline-lg text-headline-lg text-on-background mb-2">The Octavia Journey</h2>
                        <p class="font-code-md text-code-md text-primary">// Learn deeply. Practice deliberately. Build confidently.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                        @foreach ([
                            ['n' => '01', 'title' => 'Learn', 'copy' => 'Work through focused micro-courses that build one clearly defined competency at a time.'],
                            ['n' => '02', 'title' => 'Practice', 'copy' => 'Apply what you\'ve learned through exercises, assignments, and real problem-solving — not just watching.'],
                            ['n' => '03', 'title' => 'Build & Get Feedback', 'copy' => 'Ship increasingly complex projects and get direct feedback from mentors and experienced engineers.'],
                            ['n' => '04', 'title' => 'Master & Gain Experience', 'copy' => 'Complete a track, demonstrate real competency, and become eligible for internship and professional opportunities.'],
                        ] as $step)
                            <div class="relative pl-6 border-l border-outline-variant pb-4 md:pb-0 md:border-l-0 md:border-t md:pt-6 md:pl-0">
                                <div class="absolute -left-[17px] top-0 md:-top-[17px] md:left-0 w-8 h-8 rounded-full bg-surface-container flex items-center justify-center border border-primary text-primary font-code-md text-sm step-glow">{{ $step['n'] }}</div>
                                <h4 class="font-headline-lg-mobile text-headline-lg-mobile text-on-surface mb-2 mt-2 md:mt-6">{{ $step['title'] }}</h4>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $step['copy'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- Companies / partners --}}
            <section id="partners" class="w-full px-margin-mobile md:px-margin-desktop py-24 max-w-container-max mx-auto">
                <div class="glass-panel border border-outline-variant/40 rounded-xl p-8 md:p-12 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-8 space-y-4">
                        <span class="font-label-caps text-label-caps text-primary uppercase tracking-wider">For Companies</span>
                        <h2 class="font-headline-lg text-headline-lg text-on-background">Companies Need Skilled People. Octavia Develops Them.</h2>
                        <p class="font-body-md text-body-md text-on-surface-variant max-w-2xl">
                            We're building a bridge between serious learners and organizations that need capable people — learning, turned into capability, turned into real-world experience, turned into opportunity. Tell us the expertise you're looking for and we'll help you discover qualified Octavia learners. Eligibility depends on demonstrated performance, and opportunities are limited — we don't promise placement, and companies always make their own hiring decisions.
                        </p>
                    </div>
                    <div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col gap-4">
                        <a href="{{ route('partners.create') }}" class="bg-primary text-on-primary font-label-caps text-label-caps px-8 py-3 rounded-lg glow-btn text-center flex-1">
                            Partner With Octavia
                        </a>
                        <a href="{{ auth()->check() ? route('tracks.index') : route('register') }}" class="border border-outline text-on-surface hover:border-primary hover:text-primary font-label-caps text-label-caps px-8 py-3 rounded-lg transition-colors duration-200 text-center flex-1">
                            Explore Our Talent
                        </a>
                    </div>
                </div>
            </section>
        </main>

        {{-- Footer --}}
        <footer class="w-full py-12 bg-surface-container-lowest border-t border-outline-variant">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
                <div class="font-label-caps text-label-caps font-bold text-primary">Octavia</div>

                <div class="flex flex-wrap justify-center gap-6 font-body-sm text-body-sm text-on-surface-variant">
                    <a href="#" class="hover:text-primary transition-colors duration-200">Privacy Policy</a>
                    <a href="#" class="hover:text-primary transition-colors duration-200">Terms of Service</a>
                    <a href="#" class="hover:text-primary transition-colors duration-200">Changelog</a>
                    <a href="{{ auth()->check() ? route('community.index') : route('register') }}" class="hover:text-primary transition-colors duration-200">Community</a>
                    <a href="{{ route('partners.create') }}" class="hover:text-primary transition-colors duration-200">For Companies</a>
                </div>

                <div class="font-body-sm text-body-sm text-on-surface-variant text-center md:text-right">
                    &copy; {{ now()->year }} ThinkShift Innovation and Solutions.
                </div>
            </div>
        </footer>

        <x-whatsapp-chat />
    </body>
</html>
