@props(['user'])

<div class="flex items-center gap-4 mb-8 pt-4">
    <x-avatar :user="$user" size="w-12 h-12"/>
    <div class="flex flex-col text-left overflow-hidden">
        <span class="text-body-md font-body-md font-bold text-on-background truncate">{{ $user->name }}</span>
        <span class="text-body-sm font-body-sm text-on-surface-variant truncate">{{ $user->getRoleNames()->map(fn ($role) => ucfirst($role))->join(', ') ?: 'Member' }}</span>
    </div>
</div>
