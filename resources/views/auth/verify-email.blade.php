<x-guest-layout :title="'Verify email'">
    <p class="text-body-sm text-on-surface-variant">
        Thanks for signing up! Before getting started, please verify your email address by clicking the link we just emailed you. If you didn't receive the email, we'll gladly send another.
    </p>

    @if (session('status') === 'verification-link-sent')
        <div class="bg-primary-container/10 border border-primary/30 rounded-lg px-4 py-3">
            <p class="text-body-sm text-primary">A new verification link has been sent to the email address you provided during registration.</p>
        </div>
    @endif

    <div class="flex items-center justify-between gap-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button type="submit">Resend verification email</x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-body-sm text-on-surface-variant hover:text-on-background underline">Log out</button>
        </form>
    </div>
</x-guest-layout>
