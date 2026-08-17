<x-guest-layout :title="'Sign in'">
    <x-validation-errors />

    @session('status')
        <div class="bg-primary-container/10 border border-primary/30 rounded-lg px-4 py-3">
            <p class="text-body-sm text-primary">{{ $value }}</p>
        </div>
    @endsession

    <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
        @csrf

        <div>
            <x-label for="email" value="Email" />
            <x-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div>
            <x-label for="password" value="Password" />
            <x-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="flex items-center justify-between">
            <label class="flex items-center gap-2 text-body-sm text-on-surface-variant">
                <input type="checkbox" name="remember" class="rounded border-outline-variant bg-surface-container-lowest text-primary focus:ring-primary">
                Remember me
            </label>

            @if (Route::has('password.request'))
                <x-text-link href="{{ route('password.request') }}">Forgot password?</x-text-link>
            @endif
        </div>

        <x-primary-button>Sign in</x-primary-button>

        <p class="text-center text-body-sm text-on-surface-variant">
            New to Octavia? <x-text-link href="{{ route('register') }}">Create an account</x-text-link>
        </p>
    </form>
</x-guest-layout>
