<x-layouts.app :title="'Payment'">
    <div class="max-w-md mx-auto bg-surface-container border border-outline-variant rounded-xl p-8 text-center space-y-4">
        @if (! $payment)
            <span class="material-symbols-outlined text-5xl text-error">error</span>
            <h1 class="text-headline-lg font-headline-lg text-on-background">Payment not found</h1>
        @elseif ($payment->status->value === 'success')
            <span class="material-symbols-outlined text-5xl text-primary">check_circle</span>
            <h1 class="text-headline-lg font-headline-lg text-on-background">Payment successful</h1>
            <p class="text-body-md text-on-surface-variant">You're all set. Redirecting you to your course shortly.</p>
        @elseif ($payment->status->value === 'failed')
            <span class="material-symbols-outlined text-5xl text-error">cancel</span>
            <h1 class="text-headline-lg font-headline-lg text-on-background">Payment failed</h1>
        @else
            <span class="material-symbols-outlined text-5xl text-primary animate-pulse">hourglass_top</span>
            <h1 class="text-headline-lg font-headline-lg text-on-background">Confirming payment...</h1>
            <p class="text-body-md text-on-surface-variant">This usually takes a few seconds. Refresh in a moment.</p>
        @endif

        <a href="{{ route('dashboard') }}" class="inline-block px-6 py-3 bg-primary text-on-primary rounded font-label-caps text-label-caps uppercase hover:bg-primary-fixed transition-colors">Go to dashboard</a>
    </div>
</x-layouts.app>
