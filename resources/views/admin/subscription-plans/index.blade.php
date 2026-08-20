<x-layouts.app :title="'Subscription plans'">
    <header>
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Subscription plans</h1>
        <p class="text-body-md text-on-surface-variant">The three fixed billing intervals learners can subscribe to.</p>
    </header>

    <div class="bg-surface-container border border-outline-variant rounded-xl overflow-x-auto">
        <table class="w-full text-body-sm">
            <thead>
                <tr class="text-left text-label-caps font-label-caps text-on-surface-variant uppercase border-b border-outline-variant">
                    <th class="px-4 py-3">Plan</th>
                    <th class="px-4 py-3">Price</th>
                    <th class="px-4 py-3">Subscribers</th>
                    <th class="px-4 py-3">Paystack</th>
                    <th class="px-4 py-3">Active</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/50">
                @foreach ($plans as $plan)
                    <tr>
                        <td class="px-4 py-3 text-on-background font-bold">{{ $plan->name }}</td>
                        <td class="px-4 py-3 text-on-surface-variant">{{ $plan->formattedPrice() }}</td>
                        <td class="px-4 py-3 text-on-surface-variant">{{ $plan->subscriptions_count }}</td>
                        <td class="px-4 py-3">
                            @if ($plan->isSyncedWithPaystack())
                                <span class="text-label-caps font-label-caps text-primary uppercase">Synced</span>
                            @else
                                <span class="text-label-caps font-label-caps text-on-surface-variant uppercase">Not synced</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-on-surface-variant">{{ $plan->is_active ? 'Yes' : 'No' }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.subscription-plans.edit', $plan->interval->value) }}" class="text-label-caps font-label-caps text-primary uppercase hover:underline">Edit</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layouts.app>
