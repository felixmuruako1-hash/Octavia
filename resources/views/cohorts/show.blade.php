<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $cohort->title }} — {{ config('app.name') }}</title>
        @include('partials.theme-init')

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        {{--
            "Kinetic Credibility" type scale, ported from cohort/DESIGN.md (the
            Stitch-generated design for this page). Prefixed ck- so these never
            collide with the site-wide text-body-md/text-headline-lg/etc.
            Tailwind utilities generated from app.css's @theme block, which use
            Geist rather than this page's Plus Jakarta Sans / Inter pairing.
        --}}
        <style>
            .text-ck-display-hero { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 36px; line-height: 44px; letter-spacing: -0.02em; }
            @media (min-width: 1024px) { .text-ck-display-hero { font-size: 56px; line-height: 64px; letter-spacing: -0.03em; } }
            .text-ck-headline-lg { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; font-size: 28px; line-height: 36px; letter-spacing: -0.015em; }
            @media (min-width: 1024px) { .text-ck-headline-lg { font-size: 36px; line-height: 44px; letter-spacing: -0.02em; } }
            .text-ck-headline-md { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; font-size: 24px; line-height: 32px; letter-spacing: -0.01em; }
            .text-ck-headline-sm { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 600; font-size: 20px; line-height: 28px; }
            .text-ck-body-lg { font-family: 'Inter', sans-serif; font-weight: 400; font-size: 18px; line-height: 28px; }
            .text-ck-body-md { font-family: 'Inter', sans-serif; font-weight: 400; font-size: 15px; line-height: 24px; }
            .text-ck-body-sm { font-family: 'Inter', sans-serif; font-weight: 400; font-size: 13px; line-height: 20px; }
            .text-ck-label-lg { font-family: 'JetBrains Mono', monospace; font-weight: 600; font-size: 16px; line-height: 24px; letter-spacing: -0.01em; }
            .text-ck-label-md { font-family: 'JetBrains Mono', monospace; font-weight: 500; font-size: 13px; line-height: 18px; letter-spacing: 0.02em; }
            .text-ck-label-sm { font-family: 'JetBrains Mono', monospace; font-weight: 600; font-size: 11px; line-height: 16px; letter-spacing: 0.06em; }
            .ck-icon { width: 24px; height: 24px; stroke: currentColor; fill: none; stroke-width: 2; }
        </style>
    </head>
    <body class="bg-surface text-on-surface text-ck-body-md antialiased">

        {{-- Nav --}}
        <header class="sticky top-0 z-50 w-full bg-surface/85 backdrop-blur-md shadow-[0_1px_8px_rgba(0,0,0,0.03)]">
            <div class="h-20 max-w-[1240px] mx-auto px-margin-mobile md:px-margin-desktop flex items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <a href="{{ url('/') }}" class="text-ck-headline-sm text-on-surface tracking-tight">Octavia<span class="text-primary">.</span></a>
                    <div class="hidden lg:flex items-center gap-2 px-3 py-1 rounded-full bg-secondary-container/50 text-on-secondary-container text-ck-label-sm uppercase">
                        <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
                        {{ $cohort->title }} Enrolling
                    </div>
                </div>

                <nav class="hidden md:flex items-center gap-1">
                    <a href="#tracks" class="px-3 py-2 rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low transition-colors text-ck-body-sm">Tracks</a>
                    <a href="#how-it-works" class="px-3 py-2 rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low transition-colors text-ck-body-sm">How It Works</a>
                    <a href="#why-join" class="px-3 py-2 rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low transition-colors text-ck-body-sm">Why Join</a>
                </nav>

                <div class="flex items-center gap-2">
                    <x-theme-toggle/>
                    @auth
                        <a href="{{ route('cohorts.dashboard', $cohort) }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-primary hover:bg-primary-container text-on-primary text-ck-label-md transition-all shadow-[0_4px_14px_rgba(0,106,52,0.2)] hover:shadow-[0_6px_20px_rgba(0,106,52,0.3)] hover:-translate-y-0.5">Dashboard</a>
                    @else
                        <a href="{{ route('cohorts.signup.create', $cohort) }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-primary hover:bg-primary-container text-on-primary text-ck-label-md transition-all shadow-[0_4px_14px_rgba(0,106,52,0.2)] hover:shadow-[0_6px_20px_rgba(0,106,52,0.3)] hover:-translate-y-0.5">Join Free</a>
                    @endauth
                </div>
            </div>
        </header>

        <main class="w-full bg-surface">
            {{-- Hero --}}
            <section class="relative w-full overflow-hidden bg-surface py-12 md:py-20">
                <div class="max-w-[1240px] mx-auto px-margin-mobile md:px-margin-desktop">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
                        <div class="lg:col-span-6 flex flex-col items-start space-y-6">
                            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-secondary-container/60 text-primary text-ck-label-sm uppercase tracking-wider">
                                <span class="w-2 h-2 rounded-full bg-primary animate-ping"></span>
                                <span>{{ strtoupper($cohort->title) }} &bull; APPLICATIONS OPEN &bull; REMOTE</span>
                            </div>
                            <h1 class="text-ck-display-hero text-on-surface">
                                {{ $cohort->courses->count() }} Skills. One Cohort. <span class="text-primary block mt-1">Real Careers.</span>
                            </h1>
                            <p class="text-ck-body-lg text-on-surface-variant max-w-xl">
                                Hands-on, project-based courses in software, hardware, marketing, AI content, security and IT. Pick your track. Build real skills. Leave with work you can show.
                            </p>
                            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4 w-full sm:w-auto pt-2">
                                <a href="#tracks" class="inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-lg bg-primary hover:bg-primary-container text-on-primary text-ck-headline-sm shadow-lg shadow-primary/20 hover:-translate-y-0.5 transition-all">
                                    <span>Start Free — Weeks 1 &amp; 2</span>
                                    <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                                </a>
                                <a href="#tracks" class="inline-flex items-center justify-center px-7 py-3.5 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface text-ck-headline-sm transition-all">
                                    See the {{ $cohort->courses->count() }} Tracks
                                </a>
                            </div>
                            <div class="flex items-center gap-2 text-on-surface-variant text-ck-label-md pt-1">
                                <span class="material-symbols-outlined text-primary text-[20px]">check_circle</span>
                                <span>No card required to start. Unlock weeks 3–6 only if you decide to continue.</span>
                            </div>
                        </div>

                        <div class="lg:col-span-6 relative">
                            <div class="relative w-full aspect-[4/3] sm:aspect-[16/11] rounded-2xl overflow-hidden shadow-2xl bg-surface-container">
                                <img src="{{ asset('images/herobg.png') }}" alt="Octavia Cohort 1 students learning hands-on" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-tr from-on-background/60 via-transparent to-primary/20 pointer-events-none"></div>

                                <div class="absolute top-4 left-4 bg-surface/95 backdrop-blur-md px-3.5 py-1.5 rounded-full shadow-md flex items-center gap-2 text-primary text-ck-label-sm">
                                    <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                                    <span>₦0 TO START</span>
                                </div>
                                <div class="absolute top-4 right-4 bg-on-background/85 backdrop-blur-md px-3.5 py-1.5 rounded-full shadow-md text-surface text-ck-label-sm flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-[16px] text-primary-fixed">bolt</span>
                                    <span>6 WEEKS FAST-TRACK</span>
                                </div>
                                <div class="absolute bottom-4 left-4 bg-surface-container-lowest/95 backdrop-blur-md px-4 py-2 rounded-xl shadow-lg flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center text-primary">
                                        <span class="material-symbols-outlined text-[20px]">layers</span>
                                    </div>
                                    <div>
                                        <p class="text-ck-headline-sm text-on-surface leading-none">{{ $cohort->courses->count() }} Tracks</p>
                                        <p class="text-ck-label-sm text-on-surface-variant">Software to Hardware</p>
                                    </div>
                                </div>
                                <div class="absolute bottom-4 right-4 bg-primary text-on-primary px-3.5 py-2 rounded-xl shadow-lg flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[18px]">group</span>
                                    <span class="text-ck-label-sm uppercase tracking-wide">Live Mentorship</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Stat badges --}}
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-16">
                        @foreach ([
                            ['label' => 'Syllabus Depth', 'icon' => 'category', 'value' => $cohort->courses->count().' Tracks', 'sub' => 'Engineering, Cyber & Growth', 'bar' => 'w-full', 'accent' => false],
                            ['label' => 'Duration', 'icon' => 'schedule', 'value' => '6 Weeks', 'sub' => 'High-intensity sprint format', 'bar' => 'w-4/5', 'accent' => false],
                            ['label' => 'Commitment', 'icon' => 'lock_open', 'value' => '₦0 Free', 'sub' => 'Weeks 1 & 2 fully open', 'bar' => 'w-1/3', 'accent' => true],
                            ['label' => 'Methodology', 'icon' => 'terminal', 'value' => '100% Practical', 'sub' => 'No rote theory or exams', 'bar' => 'w-full', 'accent' => false],
                        ] as $stat)
                            <div class="p-5 rounded-xl bg-surface-container-lowest shadow-sm flex flex-col justify-between gap-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-ck-label-sm uppercase text-on-surface-variant">{{ $stat['label'] }}</span>
                                    <span class="material-symbols-outlined text-primary text-[22px]">{{ $stat['icon'] }}</span>
                                </div>
                                <div>
                                    <h3 class="text-ck-headline-md {{ $stat['accent'] ? 'text-primary' : 'text-on-surface' }}">{{ $stat['value'] }}</h3>
                                    <p class="text-ck-body-sm text-on-surface-variant">{{ $stat['sub'] }}</p>
                                </div>
                                <div class="w-full bg-surface-container rounded-full h-1.5 overflow-hidden">
                                    <div class="bg-primary h-full rounded-full {{ $stat['bar'] }}"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- How Cohort 1 Works --}}
            <section id="how-it-works" class="w-full py-20 bg-surface-container-low">
                <div class="max-w-[1240px] mx-auto px-margin-mobile md:px-margin-desktop">
                    <div class="flex flex-col items-center text-center max-w-2xl mx-auto mb-16 space-y-3">
                        <span class="text-ck-label-md text-primary uppercase tracking-widest">Architected for Confidence</span>
                        <h2 class="text-ck-headline-lg text-on-surface">How {{ $cohort->title }} Works</h2>
                        <p class="text-ck-body-md text-on-surface-variant">A 6-week progressive roadmap designed to minimize entry friction and maximize portfolio outputs.</p>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch mb-14">
                        <div class="lg:col-span-5 bg-surface-container-lowest p-8 rounded-2xl shadow-sm flex flex-col justify-between relative overflow-hidden">
                            <div class="absolute -top-12 -right-12 w-32 h-32 bg-primary/5 rounded-full pointer-events-none"></div>
                            <div>
                                <div class="flex items-center justify-between mb-4">
                                    <span class="px-3 py-1 rounded-full bg-primary-fixed text-on-primary-fixed text-ck-label-sm uppercase font-bold">STAGE 01 // FREE ENTRY</span>
                                    <span class="text-ck-label-md text-primary font-bold">₦0 FREE ACCESS</span>
                                </div>
                                <h3 class="text-ck-headline-md text-on-surface mb-2">Weeks 1–2: Test Drive &amp; Foundations</h3>
                                <p class="text-ck-body-md text-on-surface-variant mb-6">Experience real academy instruction with zero credit card commitment. Lay core mental models and validate your track fit.</p>
                                <ul class="space-y-3 text-ck-body-sm text-on-surface">
                                    <li class="flex items-start gap-2.5"><span class="material-symbols-outlined text-primary text-[18px] mt-0.5">verified</span><span>Immediate cohort platform access upon enrollment.</span></li>
                                    <li class="flex items-start gap-2.5"><span class="material-symbols-outlined text-primary text-[18px] mt-0.5">verified</span><span>Live kickoff masterclass &amp; direct Q&amp;A with track leads.</span></li>
                                    <li class="flex items-start gap-2.5"><span class="material-symbols-outlined text-primary text-[18px] mt-0.5">verified</span><span>Complete Foundation Project 01 with peer &amp; TA feedback.</span></li>
                                </ul>
                            </div>
                            <div class="pt-6 mt-6 bg-surface-container-low p-4 rounded-xl">
                                <p class="text-ck-label-sm text-on-surface-variant uppercase tracking-wider">Zero Risk Guarantee</p>
                                <p class="text-ck-body-sm text-on-surface font-medium">Decide at the end of Week 2 if you want to proceed into advanced labs.</p>
                            </div>
                        </div>

                        <div class="lg:col-span-2 flex flex-col items-center justify-center p-6 bg-primary text-on-primary rounded-2xl shadow-md text-center">
                            <div class="w-12 h-12 rounded-full bg-on-primary/10 flex items-center justify-center mb-3">
                                <span class="material-symbols-outlined text-[28px] text-primary-fixed">rule</span>
                            </div>
                            <span class="text-ck-label-sm tracking-widest uppercase text-primary-fixed mb-1">MILESTONE</span>
                            <h4 class="text-ck-headline-sm mb-2">Week 2 Decision Gate</h4>
                            <p class="text-ck-body-sm text-primary-container leading-tight">Pay only if you love the experience to unlock advanced modules.</p>
                            <span class="material-symbols-outlined text-[24px] mt-3 animate-bounce">arrow_forward</span>
                        </div>

                        <div class="lg:col-span-5 bg-surface-container-lowest p-8 rounded-2xl shadow-sm flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-4">
                                    <span class="px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container text-ck-label-sm uppercase font-bold">STAGE 02 // ADVANCED LABS</span>
                                    <span class="text-ck-label-md text-on-surface font-semibold">WEEKS 3 – 6</span>
                                </div>
                                <h3 class="text-ck-headline-md text-on-surface mb-2">Deep Mastery &amp; Capstones</h3>
                                <p class="text-ck-body-md text-on-surface-variant mb-6">Transition from basics to job-grade production. Build complex systems, diagnose hardware faults, or deploy commercial campaigns.</p>
                                <ul class="space-y-3 text-ck-body-sm text-on-surface">
                                    <li class="flex items-start gap-2.5"><span class="material-symbols-outlined text-primary text-[18px] mt-0.5">task_alt</span><span>Track-specific tuition paid once (₦30,000 to ₦55,000 max).</span></li>
                                    <li class="flex items-start gap-2.5"><span class="material-symbols-outlined text-primary text-[18px] mt-0.5">task_alt</span><span>Comprehensive Capstone Artifact evaluated by industry reviewers.</span></li>
                                    <li class="flex items-start gap-2.5"><span class="material-symbols-outlined text-primary text-[18px] mt-0.5">task_alt</span><span>Complete career launch kit, resume audit, and reference letter.</span></li>
                                </ul>
                            </div>
                            <div class="pt-6 mt-6 bg-surface-container-low p-4 rounded-xl">
                                <p class="text-ck-label-sm text-on-surface-variant uppercase tracking-wider">Final Deliverable</p>
                                <p class="text-ck-body-sm text-on-surface font-medium">Leave with an indisputable public portfolio link or bench repair certification.</p>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="p-6 rounded-xl bg-surface-container-lowest shadow-sm flex items-start gap-4">
                            <div class="w-12 h-12 rounded-xl bg-primary-fixed/30 text-primary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[26px]">video_camera_front</span>
                            </div>
                            <div>
                                <h4 class="text-ck-headline-sm text-on-surface mb-1">Every Week — Live Class</h4>
                                <p class="text-ck-body-sm text-on-surface-variant leading-relaxed">Interactive live masterclasses per track every week, recorded with high-definition playback. Dedicated weekly office hours with your lead engineer or mentor for direct unblocking.</p>
                            </div>
                        </div>
                        <div class="p-6 rounded-xl bg-surface-container-lowest shadow-sm flex items-start gap-4">
                            <div class="w-12 h-12 rounded-xl bg-secondary-fixed text-on-secondary-fixed-variant flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[26px]">workspace_premium</span>
                            </div>
                            <div>
                                <h4 class="text-ck-headline-sm text-on-surface mb-1">On Completion — Get Ahead</h4>
                                <p class="text-ck-body-sm text-on-surface-variant leading-relaxed">A certificate, personalized CV/resume coaching, gig-hunting tips, and internship referral for our top-performing graduates.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Pick Your Track --}}
            <section id="tracks" class="w-full py-20 bg-surface">
                <div class="max-w-[1240px] mx-auto px-margin-mobile md:px-margin-desktop">
                    <div class="flex flex-col items-center text-center max-w-2xl mx-auto mb-16 space-y-3">
                        <span class="text-ck-label-md text-primary uppercase tracking-widest">Specialized Curriculum</span>
                        <h2 class="text-ck-headline-lg text-on-surface">Pick Your Track</h2>
                        <p class="text-ck-body-md text-on-surface-variant">{{ $cohort->courses->count() }} practical paths across software development, design, board-level hardware, cybersecurity, and algorithmic growth channels.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($cohort->courses as $index => $course)
                            @php $copy = $trackCopy[$index] ?? null; @endphp
                            <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
                                <div>
                                    <div class="flex items-center justify-between mb-4">
                                        <span class="text-ck-label-sm text-on-surface-variant uppercase tracking-wider">TRACK {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }} // {{ $copy['category'] ?? '' }}</span>
                                        <span class="px-2.5 py-0.5 rounded-full bg-secondary-container/50 text-primary text-ck-label-sm font-semibold">6 WEEKS</span>
                                    </div>
                                    <div class="w-12 h-12 rounded-xl bg-surface-container flex items-center justify-center text-primary mb-4">
                                        @if ($copy)
                                            <svg class="ck-icon" viewBox="0 0 24 24">{!! $copy['icon'] !!}</svg>
                                        @endif
                                    </div>
                                    <h3 class="text-ck-headline-md text-on-surface mb-1">{{ $course->title }}</h3>
                                    <p class="text-ck-label-md text-primary mb-4">{{ $course->subtitle }}</p>

                                    @if ($copy)
                                        <ul class="space-y-2 mb-6 text-ck-body-sm text-on-surface-variant">
                                            @foreach (array_slice($copy['learn'], 0, 3) as $item)
                                                <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-primary shrink-0"></span>{{ $item }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>

                                <div class="space-y-4 pt-4 bg-surface-container-low p-4 rounded-xl">
                                    @if ($copy)
                                        <div>
                                            <span class="text-ck-label-sm text-on-surface-variant uppercase block">Target Outcome</span>
                                            <p class="text-ck-body-sm text-on-surface font-medium">{{ $copy['outcome'] }}</p>
                                        </div>
                                    @endif
                                    <div class="flex items-center justify-between pt-2">
                                        <div>
                                            <span class="text-ck-label-sm text-on-surface-variant block">Weeks 3–6 Tuition</span>
                                            <span class="text-ck-label-lg font-bold text-on-surface">₦{{ number_format($course->pivot->price_cents / 100) }}</span>
                                        </div>
                                        <a href="{{ route('cohorts.signup.create', $cohort) }}" class="px-4 py-2 rounded-lg bg-primary hover:bg-primary-container text-on-primary text-ck-body-sm font-semibold transition-all shadow-sm">Start free</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- Why Join --}}
            <section id="why-join" class="w-full py-20 bg-surface-container-low">
                <div class="max-w-[1240px] mx-auto px-margin-mobile md:px-margin-desktop">
                    <div class="flex flex-col items-center text-center max-w-2xl mx-auto mb-16 space-y-3">
                        <span class="text-ck-label-md text-primary uppercase tracking-widest">Built For Employability</span>
                        <h2 class="text-ck-headline-lg text-on-surface">Why Join {{ $cohort->title }}</h2>
                        <p class="text-ck-body-md text-on-surface-variant">We designed this bootcamp backwards from what employers and freelance clients actually pay for.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        @foreach ([
                            [
                                'icon' => '<circle cx="12" cy="8" r="6"/><path d="M15.4 12.8L17 22l-5-3-5 3 1.6-9.2" stroke-linecap="round"/>',
                                'bg' => 'bg-secondary-container/60',
                                'title' => 'A Real Certificate',
                                'copy' => 'Complete all 6 weeks and pass your capstone review to earn a certificate that employers and freelance clients trust.',
                                'tag' => 'VERIFIED ON COMPLETION',
                            ],
                            [
                                'icon' => '<rect height="14" rx="2" width="20" x="2" y="7"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16" stroke-linecap="round"/>',
                                'bg' => 'bg-primary-fixed/40',
                                'title' => 'CV & Resume Coaching',
                                'copy' => 'Paid-tier students get a dedicated Career Toolkit: CV writing, gig-hunting, and interview prep for remote and local roles.',
                                'tag' => 'CAREER TOOLKIT INCLUDED',
                            ],
                            [
                                'icon' => '<path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z" stroke-linecap="round" stroke-linejoin="round"/>',
                                'bg' => 'bg-secondary-fixed',
                                'title' => 'Internship Referrals',
                                'copy' => 'Our best-performing paid students are considered for internship referrals to partner organizations.',
                                'tag' => 'TOP PERFORMER REFERRALS',
                            ],
                        ] as $item)
                            <div class="bg-surface-container-lowest p-8 rounded-2xl shadow-sm flex flex-col items-start space-y-5">
                                <div class="w-14 h-14 rounded-2xl {{ $item['bg'] }} text-primary flex items-center justify-center">
                                    <svg class="ck-icon w-8 h-8" viewBox="0 0 24 24">{!! $item['icon'] !!}</svg>
                                </div>
                                <h3 class="text-ck-headline-md text-on-surface">{{ $item['title'] }}</h3>
                                <p class="text-ck-body-md text-on-surface-variant leading-relaxed">{{ $item['copy'] }}</p>
                                <div class="pt-2 text-primary text-ck-label-sm flex items-center gap-1.5 font-bold">
                                    <span>{{ $item['tag'] }}</span>
                                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- Closing CTA --}}
            <section class="w-full py-20 bg-surface">
                <div class="max-w-[1240px] mx-auto px-margin-mobile md:px-margin-desktop">
                    <div class="relative w-full rounded-3xl overflow-hidden bg-gradient-to-br from-[#09331B] via-primary to-[#068644] p-10 md:p-16 text-center text-on-primary shadow-2xl">
                        <div class="absolute inset-0 opacity-10 pointer-events-none">
                            <svg class="w-full h-full">
                                <defs>
                                    <pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse">
                                        <path d="M 40 0 L 0 0 0 40" fill="none" stroke="#ffffff" stroke-width="1"/>
                                    </pattern>
                                </defs>
                                <rect width="100%" height="100%" fill="url(#grid)"/>
                            </svg>
                        </div>
                        <div class="relative z-10 max-w-2xl mx-auto space-y-6">
                            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-on-primary/10 text-primary-fixed text-ck-label-sm uppercase tracking-wider backdrop-blur-sm">
                                <span class="w-2 h-2 rounded-full bg-primary-fixed animate-ping"></span>
                                <span>{{ strtoupper($cohort->title) }} ENROLLING NOW</span>
                            </div>
                            <h2 class="text-ck-headline-lg text-on-primary font-extrabold">
                                &ldquo;Pick your track. Build real skills. Leave with work you can show.&rdquo;
                            </h2>
                            <p class="text-ck-body-lg text-on-primary/90 max-w-xl mx-auto">
                                Limited live spots per track to maintain instructor-to-student ratios.
                            </p>
                            <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-4">
                                <a href="{{ route('cohorts.signup.create', $cohort) }}" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-4 rounded-xl bg-surface-container-lowest text-primary hover:bg-surface-bright text-ck-headline-sm shadow-xl hover:-translate-y-0.5 transition-all">
                                    Join {{ $cohort->title }} Free — Start Weeks 1 &amp; 2
                                </a>
                            </div>
                            <div class="flex items-center justify-center gap-2 text-primary-fixed text-ck-label-sm pt-2">
                                <span class="material-symbols-outlined text-[18px]">verified_user</span>
                                <span>No payment details needed. Free access activates instantly.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="w-full bg-surface-container-lowest shadow-[0_-1px_0_rgba(15,23,42,0.06)]">
            <div class="max-w-[1240px] mx-auto px-margin-mobile md:px-margin-desktop py-10">
                <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6 pb-6">
                    <div class="space-y-1 max-w-md">
                        <span class="text-ck-headline-sm text-on-surface tracking-tight">Octavia</span>
                        <p class="text-on-surface-variant text-ck-body-sm leading-relaxed">Practical, job-ready tech &amp; hardware skills for Africa&rsquo;s next builder generation.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-ck-label-md text-on-surface-variant">
                        <a href="#tracks" class="hover:text-primary transition-colors">Tracks</a>
                        <a href="#how-it-works" class="hover:text-primary transition-colors">How It Works</a>
                        <a href="#why-join" class="hover:text-primary transition-colors">Why Join</a>
                    </div>
                </div>
                <div class="pt-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-on-surface-variant text-ck-label-sm">
                    <p>&copy; {{ now()->year }} ThinkShift Innovation and Solutions.</p>
                    <div class="flex items-center gap-2 text-secondary">
                        <span class="w-2 h-2 rounded-full bg-primary"></span>
                        <span>{{ strtoupper($cohort->title) }} // ADMISSIONS OPEN</span>
                    </div>
                </div>
            </div>
        </footer>
    </body>
</html>
