<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Partner With Octavia — {{ config('app.name') }}</title>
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
                <div class="flex items-center gap-2">
                    <x-theme-toggle/>
                    <a href="{{ url('/') }}" class="font-label-caps text-label-caps text-on-surface hover:text-primary transition-colors duration-200 px-4 py-2">Back to home</a>
                </div>
            </div>
        </nav>

        <main class="flex-1 w-full px-margin-mobile md:px-margin-desktop py-16 max-w-3xl mx-auto space-y-10">
            <header class="text-center space-y-4">
                <span class="font-label-caps text-label-caps text-primary uppercase tracking-wider">For Companies</span>
                <h1 class="font-headline-lg text-headline-lg text-on-background">Partner With Octavia</h1>
                <p class="font-body-md text-body-md text-on-surface-variant max-w-xl mx-auto">
                    Tell us what expertise you're looking for and we'll help you discover qualified Octavia learners — people who've demonstrated real, practical ability through focused learning, mentorship, and project work. Octavia connects qualified learners with internship and professional opportunities through our network of partner organizations; eligibility depends on demonstrated performance, opportunities may be limited, placement is never guaranteed, and your organization makes its own hiring decisions. Learner privacy and consent are always respected.
                </p>
            </header>

            @session('status')
                @if ($value === 'partner-inquiry-received')
                    <div class="bg-primary-container/10 border border-primary/30 rounded-lg px-4 py-3 text-center">
                        <p class="text-body-sm text-primary">Thanks — we've received your inquiry and will be in touch.</p>
                    </div>
                @endif
            @endsession

            <div class="bg-surface-container border border-outline-variant rounded-xl p-8">
                <x-validation-errors class="mb-6" />

                <form method="POST" action="{{ route('partners.store') }}" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <x-label for="company_name" value="Company name" />
                            <x-input id="company_name" type="text" name="company_name" :value="old('company_name')" required />
                        </div>
                        <div>
                            <x-label for="contact_name" value="Contact person" />
                            <x-input id="contact_name" type="text" name="contact_name" :value="old('contact_name')" required />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <x-label for="email" value="Email" />
                            <x-input id="email" type="email" name="email" :value="old('email')" required />
                        </div>
                        <div>
                            <x-label for="industry" value="Industry" />
                            <x-input id="industry" type="text" name="industry" :value="old('industry')" />
                        </div>
                    </div>

                    <div>
                        <x-label for="expertise_needed" value="Expertise you're looking for" />
                        <x-input id="expertise_needed" type="text" name="expertise_needed" :value="old('expertise_needed')" placeholder="e.g. Frontend Engineering, Backend Engineering, DevOps" required />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div>
                            <x-label for="experience_level" value="Experience level" />
                            <select id="experience_level" name="experience_level" class="w-full bg-surface-container-lowest border border-outline-variant rounded px-4 py-3 text-body-md text-on-background focus:outline-none focus:ring-2 focus:ring-primary">
                                <option value="">Select one</option>
                                @foreach (['Internship', 'Entry-level', 'Junior', 'Intermediate', 'Senior'] as $level)
                                    <option value="{{ $level }}" @selected(old('experience_level') === $level)>{{ $level }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-label for="engagement_type" value="Engagement type" />
                            <select id="engagement_type" name="engagement_type" class="w-full bg-surface-container-lowest border border-outline-variant rounded px-4 py-3 text-body-md text-on-background focus:outline-none focus:ring-2 focus:ring-primary">
                                <option value="">Select one</option>
                                @foreach (['Internship', 'Full-time', 'Part-time', 'Contract'] as $type)
                                    <option value="{{ $type }}" @selected(old('engagement_type') === $type)>{{ $type }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-label for="location" value="Location" />
                            <x-input id="location" type="text" name="location" :value="old('location')" placeholder="Remote, hybrid, city..." />
                        </div>
                    </div>

                    <div>
                        <x-label for="message" value="Message" />
                        <textarea id="message" name="message" rows="4" class="w-full bg-surface-container-lowest border border-outline-variant rounded px-4 py-3 text-body-md text-on-background focus:outline-none focus:ring-2 focus:ring-primary">{{ old('message') }}</textarea>
                    </div>

                    <x-primary-button class="w-auto px-8">Submit inquiry</x-primary-button>
                </form>
            </div>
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
