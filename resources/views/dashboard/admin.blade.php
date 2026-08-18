<x-layouts.app :title="'Admin overview'">
    <header class="space-y-2">
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Platform overview</h1>
        <p class="text-body-md text-on-surface-variant">Quick counts below; full trends live on the Analytics page.</p>
    </header>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-gutter">
        @foreach ([
            ['label' => 'Learners', 'icon' => 'school', 'value' => \App\Models\User::role('learner')->count()],
            ['label' => 'Mentors', 'icon' => 'psychology', 'value' => \App\Models\User::role('mentor')->count()],
            ['label' => 'Instructors', 'icon' => 'cast_for_education', 'value' => \App\Models\User::role('instructor')->count()],
            ['label' => 'Administrators', 'icon' => 'admin_panel_settings', 'value' => \App\Models\User::role('administrator')->count()],
        ] as $stat)
            <div class="bg-surface-container border border-outline-variant rounded-xl p-6 space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-label-caps font-label-caps text-on-surface-variant uppercase">{{ $stat['label'] }}</span>
                    <span class="material-symbols-outlined text-primary">{{ $stat['icon'] }}</span>
                </div>
                <p class="text-headline-lg font-headline-lg text-on-background">{{ $stat['value'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-5 gap-gutter">
        @foreach ([
            ['label' => 'Users', 'icon' => 'group', 'route' => 'admin.users.index'],
            ['label' => 'Courses', 'icon' => 'menu_book', 'route' => 'admin.courses.index'],
            ['label' => 'Mentorship', 'icon' => 'psychology', 'route' => 'admin.mentorship.index'],
            ['label' => 'Payments', 'icon' => 'payments', 'route' => 'admin.payments.index'],
            ['label' => 'Analytics', 'icon' => 'monitoring', 'route' => 'admin.analytics.index'],
        ] as $link)
            <a href="{{ route($link['route']) }}" class="bg-surface-container border border-outline-variant rounded-xl p-6 flex flex-col items-center gap-2 text-center hover:border-primary/50 transition-colors">
                <span class="material-symbols-outlined text-primary text-3xl">{{ $link['icon'] }}</span>
                <span class="text-label-caps font-label-caps text-on-background uppercase">{{ $link['label'] }}</span>
            </a>
        @endforeach
    </div>
</x-layouts.app>
