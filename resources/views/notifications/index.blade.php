<x-layouts.app :title="'Notifications'">
    <header class="flex items-center justify-between">
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Notifications</h1>
        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf
            <button class="text-label-caps font-label-caps text-primary uppercase hover:underline">Mark all read</button>
        </form>
    </header>

    <div class="bg-surface-container border border-outline-variant rounded-xl divide-y divide-outline-variant/50">
        @forelse ($notifications as $notification)
            <div class="flex items-start gap-4 p-4 {{ $notification->read_at ? '' : 'bg-primary-container/5' }}">
                <span class="material-symbols-outlined text-primary mt-1">
                    @switch($notification->data['type'] ?? null)
                        @case('assignment_submitted') fact_check @break
                        @case('assignment_reviewed') grading @break
                        @case('mentor_assigned') psychology @break
                        @case('new_message') forum @break
                        @case('course_completed') celebration @break
                        @case('quiz_graded') quiz @break
                        @case('certificate_issued') workspace_premium @break
                        @default notifications
                    @endswitch
                </span>
                <div class="flex-1">
                    <p class="text-body-md text-on-background">
                        @switch($notification->data['type'] ?? null)
                            @case('assignment_submitted')
                                {{ $notification->data['learner_name'] }} submitted "{{ $notification->data['assignment_title'] }}"
                                @break
                            @case('assignment_reviewed')
                                "{{ $notification->data['assignment_title'] }}" was {{ $notification->data['status'] }}
                                @break
                            @case('mentor_assigned')
                                {{ $notification->data['mentor_name'] }} and {{ $notification->data['learner_name'] }} are now connected
                                @break
                            @case('new_message')
                                {{ $notification->data['sender_name'] }}: {{ $notification->data['preview'] }}
                                @break
                            @case('course_completed')
                                You completed "{{ $notification->data['course_title'] }}" 🎉
                                @break
                            @case('quiz_graded')
                                "{{ $notification->data['quiz_title'] }}" graded — {{ $notification->data['score_percentage'] }}%
                                @break
                            @case('certificate_issued')
                                Your certificate for "{{ $notification->data['course_title'] }}" is ready 🎓
                                @break
                            @default
                                New notification
                        @endswitch
                    </p>
                    <p class="text-body-sm text-on-surface-variant">{{ $notification->created_at->diffForHumans() }}</p>
                </div>
                @unless ($notification->read_at)
                    <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                        @csrf
                        <button class="text-label-caps font-label-caps text-primary uppercase hover:underline">Mark read</button>
                    </form>
                @endunless
            </div>
        @empty
            <div class="text-center py-16 text-on-surface-variant">No notifications yet.</div>
        @endforelse
    </div>
</x-layouts.app>
