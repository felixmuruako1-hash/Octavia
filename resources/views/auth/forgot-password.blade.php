<x-guest-layout :title="'Forgot password'">
    <p class="text-body-sm text-on-surface-variant">
        Enter your email and we'll send you a link to reset your password.
    </p>

    <x-validation-errors />

    @session('status')
        <div class="bg-primary-container/10 border border-primary/30 rounded-lg px-4 py-3">
            <p class="text-body-sm text-primary">{{ $value }}</p>
        </div>
    @endsession

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
            <x-label for="email" value="Email" />
            <x-input id="email" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <x-primary-button>Email password reset link</x-primary-button>
    </form>
</x-guest-layout>
