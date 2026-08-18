<x-layouts.app :title="'Profile'">
    <header class="space-y-2">
        <h1 class="text-headline-lg-mobile md:text-headline-lg font-headline-lg text-on-background">Profile settings</h1>
        <p class="text-body-md text-on-surface-variant">Manage your account information and security.</p>
    </header>

    <section class="bg-surface-container border border-outline-variant rounded-xl p-6 flex items-center gap-6">
        <img src="{{ $user->avatar_path ? asset('storage/'.$user->avatar_path) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=7c3aed&color=fff' }}" alt="{{ $user->name }}" class="w-20 h-20 rounded-full object-cover border border-outline-variant">
        <form method="POST" action="{{ route('profile.avatar.update') }}" enctype="multipart/form-data" class="flex items-center gap-3">
            @csrf
            <input type="file" name="avatar" accept="image/*" class="text-body-sm text-on-surface-variant file:mr-3 file:px-4 file:py-2 file:rounded file:border-0 file:bg-surface-container-highest file:text-on-background file:text-label-caps file:font-label-caps file:uppercase">
            <x-primary-button class="w-auto px-4">Upload</x-primary-button>
        </form>
        @error('avatar')
            <p class="text-body-sm text-error">{{ $message }}</p>
        @enderror
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter">
        <section class="bg-surface-container border border-outline-variant rounded-xl p-6 space-y-6">
            <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background">Profile information</h2>

            @if (session('status') === 'profile-updated')
                <div class="bg-primary-container/10 border border-primary/30 rounded-lg px-4 py-3">
                    <p class="text-body-sm text-primary">Profile updated.</p>
                </div>
            @endif

            <form method="POST" action="{{ route('user-profile-information.update') }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <x-label for="name" value="Full name" />
                    <x-input id="name" type="text" name="name" :value="old('name', $user->name)" required />
                    <x-input-error :messages="$errors->updateProfileInformation->get('name')" />
                </div>

                <div>
                    <x-label for="email" value="Email" />
                    <x-input id="email" type="email" name="email" :value="old('email', $user->email)" required />
                    <x-input-error :messages="$errors->updateProfileInformation->get('email')" />
                </div>

                <div>
                    <x-label for="bio" value="Bio" />
                    <textarea id="bio" name="bio" rows="3" class="w-full bg-surface-container-lowest border border-outline-variant rounded px-4 py-3 text-body-md text-on-background focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-colors">{{ old('bio', $user->bio) }}</textarea>
                    <x-input-error :messages="$errors->updateProfileInformation->get('bio')" />
                </div>

                <div>
                    <x-label for="timezone" value="Timezone" />
                    <select id="timezone" name="timezone" class="w-full bg-surface-container-lowest border border-outline-variant rounded px-4 py-3 text-body-md text-on-background focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-colors">
                        @foreach (timezone_identifiers_list() as $timezone)
                            <option value="{{ $timezone }}" @selected(old('timezone', $user->timezone) === $timezone)>{{ $timezone }}</option>
                        @endforeach
                    </select>
                </div>

                <x-primary-button class="w-auto px-6">Save changes</x-primary-button>
            </form>
        </section>

        <section class="bg-surface-container border border-outline-variant rounded-xl p-6 space-y-6">
            <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background">Update password</h2>

            <form method="POST" action="{{ route('user-password.update') }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <x-label for="current_password" value="Current password" />
                    <x-input id="current_password" type="password" name="current_password" autocomplete="current-password" />
                    <x-input-error :messages="$errors->updatePassword->get('current_password')" />
                </div>

                <div>
                    <x-label for="password" value="New password" />
                    <x-input id="password" type="password" name="password" autocomplete="new-password" />
                    <x-input-error :messages="$errors->updatePassword->get('password')" />
                </div>

                <div>
                    <x-label for="password_confirmation" value="Confirm new password" />
                    <x-input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" />
                    <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" />
                </div>

                <x-primary-button class="w-auto px-6">Update password</x-primary-button>
            </form>
        </section>
    </div>

    <section class="bg-surface-container border border-error/40 rounded-xl p-6 space-y-4">
        <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-error">Delete account</h2>
        <p class="text-body-sm text-on-surface-variant">Once your account is deleted, all of its data will be permanently removed. This action cannot be undone.</p>

        <form method="POST" action="{{ route('profile.destroy') }}" class="flex items-end gap-4" onsubmit="return confirm('Are you sure you want to delete your account?');">
            @csrf
            @method('DELETE')

            <div class="flex-1 max-w-xs">
                <x-label for="delete_password" value="Confirm password" />
                <x-input id="delete_password" type="password" name="password" autocomplete="current-password" />
                <x-input-error :messages="$errors->userDeletion->get('password')" />
            </div>

            <button type="submit" class="px-6 py-3 bg-error text-on-error rounded font-label-caps text-label-caps uppercase hover:opacity-90 transition-opacity">Delete account</button>
        </form>
    </section>
</x-layouts.app>
