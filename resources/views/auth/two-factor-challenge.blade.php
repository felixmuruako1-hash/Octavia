<x-guest-layout :title="'Two-factor authentication'">
    <p class="text-body-sm text-on-surface-variant" x-data="{ recovery: false }">
        <span x-show="!recovery">Please confirm access to your account by entering the authentication code provided by your authenticator application.</span>
        <span x-show="recovery" x-cloak>Please confirm access to your account by entering one of your emergency recovery codes.</span>
    </p>

    <x-validation-errors />

    <form method="POST" action="{{ route('two-factor.login') }}" x-data="{ recovery: false }" class="space-y-5">
        @csrf

        <div x-show="!recovery">
            <x-label for="code" value="Code" />
            <x-input id="code" type="text" inputmode="numeric" name="code" required autofocus autocomplete="one-time-code" />
            <x-input-error :messages="$errors->get('code')" />
        </div>

        <div x-show="recovery" x-cloak>
            <x-label for="recovery_code" value="Recovery code" />
            <x-input id="recovery_code" type="text" name="recovery_code" required autocomplete="one-time-code" />
            <x-input-error :messages="$errors->get('recovery_code')" />
        </div>

        <x-primary-button>Log in</x-primary-button>

        <p class="text-center text-body-sm text-on-surface-variant">
            <a href="#" class="text-primary hover:underline" x-on:click.prevent="recovery = !recovery">
                <span x-show="!recovery">Use a recovery code instead</span>
                <span x-show="recovery" x-cloak>Use an authentication code instead</span>
            </a>
        </p>
    </form>
</x-guest-layout>
