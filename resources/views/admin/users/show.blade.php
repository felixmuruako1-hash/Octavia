<x-layouts.app :title="$user->name">
    <a href="{{ route('admin.users.index') }}" class="text-body-sm text-on-surface-variant hover:text-primary inline-flex items-center gap-1">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span> Users
    </a>

    @if (session('status') === 'user-created')
        <p class="text-body-sm text-primary bg-primary-container/10 border border-primary/20 rounded-lg px-4 py-3">User created — they've been emailed a link to set their password.</p>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
        <div class="bg-surface-container border border-outline-variant rounded-xl p-6 space-y-3 text-center">
            <x-avatar :user="$user" size="w-20 h-20" class="mx-auto"/>
            <h1 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background">{{ $user->name }}</h1>
            <p class="text-body-sm text-on-surface-variant">{{ $user->email }}</p>
            <p class="text-label-caps font-label-caps text-primary uppercase">{{ $user->roles->pluck('name')->map(fn ($r) => ucfirst($r))->join(', ') }}</p>

            <form method="POST" action="{{ route('admin.users.status', $user) }}" class="pt-4 border-t border-outline-variant space-y-2">
                @csrf
                @method('PUT')
                <select name="status" class="w-full bg-surface-container-lowest border border-outline-variant rounded px-4 py-2 text-body-sm text-on-background">
                    @foreach (['active', 'suspended', 'deactivated'] as $status)
                        <option value="{{ $status }}" @selected($user->status->value === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                <button class="w-full px-4 py-2 bg-primary text-on-primary rounded font-label-caps text-label-caps uppercase">Update status</button>
            </form>
        </div>

        <div class="lg:col-span-2 space-y-gutter">
            <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
                <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background mb-3">Enrollments</h2>
                <ul class="space-y-2">
                    @forelse ($user->courseEnrollments as $enrollment)
                        <li class="flex justify-between text-body-sm">
                            <span class="text-on-background">{{ $enrollment->course->title }}</span>
                            <span class="text-on-surface-variant">{{ $enrollment->status->value }}</span>
                        </li>
                    @empty
                        <li class="text-body-sm text-on-surface-variant">No enrollments.</li>
                    @endforelse
                </ul>
            </div>

            <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
                <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background mb-3">Certificates</h2>
                <ul class="space-y-2">
                    @forelse ($user->certificates as $certificate)
                        <li class="text-body-sm text-on-background">{{ $certificate->certificate_number }}</li>
                    @empty
                        <li class="text-body-sm text-on-surface-variant">None yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</x-layouts.app>
