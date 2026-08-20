<x-layouts.app :title="'Subscribe'">
    <header>
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Membership</h1>
        <p class="text-body-md text-on-surface-variant">One subscription, every course — except any explicitly marked as not included.</p>
    </header>

    @if (session('status') === 'subscription-cancelled')
        <p class="text-body-sm text-primary bg-primary-container/10 border border-primary/20 rounded-lg px-4 py-3">Your subscription won't renew. You'll keep access until the current period ends.</p>
    @endif

    @error('subscribe')
        <p class="text-body-sm text-error bg-error/10 border border-error/30 rounded-lg px-4 py-3">{{ $message }}</p>
    @enderror

    @if ($currentSubscription)
        <div class="bg-surface-container border border-outline-variant rounded-xl p-6 space-y-3">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-label-caps font-label-caps text-on-surface-variant uppercase tracking-wider">Your plan</p>
                    <p class="text-body-md font-bold text-on-background">{{ $currentSubscription->plan->interval->label() }} — {{ $currentSubscription->plan->formattedPrice() }}</p>
                </div>
                <span class="text-label-caps font-label-caps uppercase px-3 py-1 rounded-full border
                    {{ $currentSubscription->status->value === 'active' ? 'text-primary border-primary/30 bg-primary-container/10' : ($currentSubscription->status->value === 'past_due' ? 'text-error border-error/30 bg-error/10' : 'text-on-surface-variant border-outline-variant') }}">
                    {{ ucwords(str_replace('_', ' ', $currentSubscription->status->value)) }}
                </span>
            </div>

            @if ($currentSubscription->current_period_end)
                <p class="text-body-sm text-on-surface-variant">
                    {{ $currentSubscription->status->value === 'cancelled' ? 'Access ends' : 'Renews' }} {{ $currentSubscription->current_period_end->format('M j, Y') }}
                </p>
            @endif

            @if ($currentSubscription->status->value !== 'cancelled')
                <form method="POST" action="{{ route('subscriptions.cancel', $currentSubscription->ulid) }}" onsubmit="return confirm('Cancel your subscription? You will keep access until the current period ends.');">
                    @csrf
                    <button type="submit" class="text-label-caps font-label-caps text-error uppercase hover:underline">Cancel subscription</button>
                </form>
            @endif
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
            @foreach ($plans as $plan)
                <div class="bg-surface-container border border-outline-variant rounded-xl p-6 flex flex-col gap-4">
                    <div>
                        <p class="text-label-caps font-label-caps text-primary uppercase tracking-wider">{{ $plan->interval->label() }}</p>
                        <p class="text-headline-lg font-headline-lg text-on-background mt-1">{{ $plan->formattedPrice() }}</p>
                    </div>
                    <p class="text-body-sm text-on-surface-variant flex-1">Full access to every course not explicitly excluded from the subscription.</p>
                    @if ($plan->isSyncedWithPaystack())
                        <form method="POST" action="{{ route('subscriptions.store', $plan->interval->value) }}">
                            @csrf
                            <x-primary-button class="w-full">Subscribe</x-primary-button>
                        </form>
                    @else
                        <p class="text-label-caps font-label-caps text-on-surface-variant uppercase text-center">Not yet available</p>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</x-layouts.app>
