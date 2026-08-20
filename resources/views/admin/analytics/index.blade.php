@php
    $maxEnrollments = max($courseStats->max('new_enrollments'), 1);
    $maxRevenue = max($revenueStats->max('gross_revenue_cents'), 1);
@endphp
<x-layouts.app :title="'Analytics'">
    <header class="space-y-2">
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Analytics</h1>
        <p class="text-body-md text-on-surface-variant">Last 30 days, from daily aggregate snapshots.</p>
    </header>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-gutter">
        <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
            <span class="text-label-caps font-label-caps text-on-surface-variant uppercase">Total users</span>
            <p class="text-headline-lg font-headline-lg text-on-background">{{ $userStats->last()?->total_users ?? 0 }}</p>
        </div>
        <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
            <span class="text-label-caps font-label-caps text-on-surface-variant uppercase">New enrollments (30d)</span>
            <p class="text-headline-lg font-headline-lg text-on-background">{{ $courseStats->sum('new_enrollments') }}</p>
        </div>
        <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
            <span class="text-label-caps font-label-caps text-on-surface-variant uppercase">Lessons completed (30d)</span>
            <p class="text-headline-lg font-headline-lg text-on-background">{{ $learningStats->sum('lessons_completed') }}</p>
        </div>
        <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
            <span class="text-label-caps font-label-caps text-on-surface-variant uppercase">Revenue (30d)</span>
            <p class="text-headline-lg font-headline-lg text-on-background">₦{{ number_format($revenueStats->sum('gross_revenue_cents') / 100, 2) }}</p>
        </div>
    </div>

    <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
        <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background mb-4">Daily enrollments</h2>
        <div class="flex items-end gap-1 h-32">
            @forelse ($courseStats as $day)
                <div class="flex-1 bg-primary/30 rounded-t border-t border-primary hover:bg-primary/50 transition-all" style="height: {{ max(($day->new_enrollments / $maxEnrollments) * 100, 2) }}%" title="{{ $day->date }}: {{ $day->new_enrollments }}"></div>
            @empty
                <p class="text-body-sm text-on-surface-variant">No data yet — the daily aggregation job hasn't run.</p>
            @endforelse
        </div>
    </div>

    <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
        <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background mb-4">Daily revenue</h2>
        <div class="flex items-end gap-1 h-32">
            @forelse ($revenueStats as $day)
                <div class="flex-1 bg-primary/30 rounded-t border-t border-primary hover:bg-primary/50 transition-all" style="height: {{ max(($day->gross_revenue_cents / $maxRevenue) * 100, 2) }}%" title="{{ $day->date }}: ₦{{ number_format($day->gross_revenue_cents / 100, 2) }}"></div>
            @empty
                <p class="text-body-sm text-on-surface-variant">No data yet.</p>
            @endforelse
        </div>
    </div>
</x-layouts.app>
