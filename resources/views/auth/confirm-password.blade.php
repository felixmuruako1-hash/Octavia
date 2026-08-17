<x-guest-layout :title="'Confirm password'">
    <p class="text-body-sm text-on-surface-variant">
        This is a secure area. Please confirm your password before continuing.
    </p>

    <x-validation-errors />

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf

        <div>
            <x-label for="password" value="Password" />
            <x-input id="password" type="password" name="password" required autofocus autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <x-primary-button>Confirm</x-primary-button>
    </form>
</x-guest-layout>
