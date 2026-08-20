<x-layouts.app :title="'Add user'">
    <header class="space-y-2">
        <a href="{{ route('admin.users.index') }}" class="text-body-sm text-on-surface-variant hover:text-primary inline-flex items-center gap-1">
            <span class="material-symbols-outlined text-[16px]">arrow_back</span> Users
        </a>
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Add user</h1>
        <p class="text-body-md text-on-surface-variant max-w-lg">
            Creates the account immediately with the role you choose below and emails them a link to set their own password — you never see or set their credentials.
        </p>
    </header>

    <form method="POST" action="{{ route('admin.users.store') }}" class="max-w-lg bg-surface-container border border-outline-variant rounded-xl p-6 space-y-6">
        @csrf

        <div>
            <x-label for="name" value="Name" />
            <x-input id="name" name="name" value="{{ old('name') }}" required autofocus />
            @error('name')
                <p class="text-body-sm text-error mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <x-label for="email" value="Email" />
            <x-input id="email" type="email" name="email" value="{{ old('email') }}" required />
            @error('email')
                <p class="text-body-sm text-error mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <x-label for="role" value="Role" />
            <select id="role" name="role" class="w-full bg-surface-container-lowest border border-outline-variant rounded px-4 py-3 text-body-md text-on-background focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-colors" required>
                <option value="" disabled selected>Select a role</option>
                @foreach ($roles as $role)
                    <option value="{{ $role->value }}" @selected(old('role') === $role->value)>{{ $role->label() }}</option>
                @endforeach
            </select>
            @error('role')
                <p class="text-body-sm text-error mt-1">{{ $message }}</p>
            @enderror
        </div>

        <x-primary-button class="w-auto px-8">Create user</x-primary-button>
    </form>
</x-layouts.app>
