<x-layouts.app :title="'Users'">
    <header class="flex items-center justify-between gap-4">
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Users</h1>
        <a href="{{ route('admin.users.create') }}" class="px-6 py-2 bg-primary text-on-primary rounded font-label-caps text-label-caps uppercase hover:bg-primary-fixed transition-colors">Add user</a>
    </header>

    <form method="GET" class="flex gap-3">
        <x-input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or email" class="flex-1" />
        <select name="role" class="bg-surface-container-lowest border border-outline-variant rounded px-4 py-2 text-body-sm text-on-background">
            <option value="">All roles</option>
            @foreach (['learner', 'mentor', 'instructor', 'moderator', 'administrator'] as $role)
                <option value="{{ $role }}" @selected(request('role') === $role)>{{ ucfirst($role) }}</option>
            @endforeach
        </select>
        <button class="px-6 py-2 bg-primary text-on-primary rounded font-label-caps text-label-caps uppercase">Filter</button>
    </form>

    <div class="bg-surface-container border border-outline-variant rounded-xl overflow-x-auto">
        <table class="w-full text-body-sm">
            <thead>
                <tr class="text-left text-label-caps font-label-caps text-on-surface-variant uppercase border-b border-outline-variant">
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Roles</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Joined</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/50">
                @foreach ($users as $user)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-bold text-on-background">{{ $user->name }}</p>
                            <p class="text-on-surface-variant">{{ $user->email }}</p>
                        </td>
                        <td class="px-4 py-3 text-on-surface-variant">{{ $user->roles->pluck('name')->map(fn ($r) => ucfirst($r))->join(', ') }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded text-code-md font-code-md {{ $user->status->value === 'active' ? 'bg-primary-container/10 text-primary' : 'bg-error-container/10 text-error' }}">{{ $user->status->label() }}</span>
                        </td>
                        <td class="px-4 py-3 text-on-surface-variant">{{ $user->created_at->format('M j, Y') }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.users.show', $user) }}" class="text-label-caps font-label-caps text-primary uppercase hover:underline">Manage</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $users->links() }}
</x-layouts.app>
