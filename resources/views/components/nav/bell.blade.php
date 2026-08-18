@props(['user'])
@php $unread = $user->unreadNotifications()->count(); @endphp

<a href="{{ route('notifications.index') }}" class="relative text-on-surface-variant hover:text-primary transition-colors p-2 rounded-full hover:bg-surface-container-highest">
    <span class="material-symbols-outlined">notifications</span>
    @if ($unread > 0)
        <span class="absolute top-1 right-1 min-w-4 h-4 px-1 rounded-full bg-primary text-on-primary text-[10px] font-bold flex items-center justify-center">{{ $unread > 9 ? '9+' : $unread }}</span>
    @endif
</a>
