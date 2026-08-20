<x-layouts.app :title="'Certificates'">
    <header class="space-y-2">
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Certificates</h1>
        <p class="text-body-md text-on-surface-variant">A verified record of the skills you've demonstrated — your practical ability matters more than the certificate itself.</p>
    </header>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
        @forelse ($certificates as $certificate)
            <div class="bg-surface-container border border-outline-variant rounded-xl p-6 flex items-center gap-4">
                <span class="material-symbols-outlined text-primary text-4xl">workspace_premium</span>
                <div class="flex-1">
                    <p class="font-bold text-on-background">{{ $certificate->course->title }}</p>
                    <p class="text-body-sm text-on-surface-variant">Issued {{ $certificate->issued_at->format('M j, Y') }} &middot; {{ $certificate->certificate_number }}</p>
                </div>
                <a href="{{ route('certificates.download', $certificate) }}" class="text-label-caps font-label-caps text-primary uppercase hover:underline">Download</a>
            </div>
        @empty
            <div class="col-span-full text-center py-16 text-on-surface-variant">Demonstrate your skills in a course to earn your first verified record of achievement.</div>
        @endforelse
    </div>
</x-layouts.app>
