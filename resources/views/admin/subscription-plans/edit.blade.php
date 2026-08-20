<x-layouts.app :title="'Edit — '.$plan->name">
    <a href="{{ route('admin.subscription-plans.index') }}" class="text-body-sm text-on-surface-variant hover:text-primary inline-flex items-center gap-1">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span> Subscription plans
    </a>

    <header>
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">{{ $plan->name }}</h1>
    </header>

    @if (session('status') === 'plan-updated')
        <p class="text-body-sm text-primary bg-primary-container/10 border border-primary/20 rounded-lg px-4 py-3">Changes saved.</p>
    @elseif (session('status') === 'plan-synced')
        <p class="text-body-sm text-primary bg-primary-container/10 border border-primary/20 rounded-lg px-4 py-3">Plan created on Paystack — it's now available for checkout.</p>
    @endif

    @error('sync')
        <p class="text-body-sm text-error bg-error/10 border border-error/30 rounded-lg px-4 py-3">{{ $message }}</p>
    @enderror

    <form method="POST" action="{{ route('admin.subscription-plans.update', $plan->interval->value) }}" class="bg-surface-container border border-outline-variant rounded-xl p-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <x-label for="name" value="Name" />
                <x-input id="name" name="name" value="{{ old('name', $plan->name) }}" required :disabled="$plan->isSyncedWithPaystack()" />
            </div>

            <div>
                <x-label for="price_cents" value="Price (kobo / smallest unit)" />
                <x-input id="price_cents" type="number" min="0" name="price_cents" value="{{ old('price_cents', $plan->price_cents) }}" :disabled="$plan->isSyncedWithPaystack()" />
                @if ($plan->isSyncedWithPaystack())
                    <p class="text-body-sm text-on-surface-variant mt-1">Locked — this plan is already live on Paystack. Existing subscribers are billed at this price regardless of what's shown here.</p>
                @endif
            </div>

            <div>
                <x-label for="currency" value="Currency" />
                <x-input id="currency" name="currency" value="{{ old('currency', $plan->currency) }}" maxlength="3" :disabled="$plan->isSyncedWithPaystack()" />
            </div>

            <div class="md:col-span-2 flex items-center gap-2">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $plan->is_active)) class="rounded border-outline-variant">
                <label for="is_active" class="text-body-sm text-on-background">Offer this plan to new subscribers</label>
            </div>
        </div>

        <x-primary-button class="w-auto px-8 mt-6">Save changes</x-primary-button>
    </form>

    @unless ($plan->isSyncedWithPaystack())
        <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
            <h2 class="text-body-md font-bold text-on-background mb-1">Create on Paystack</h2>
            <p class="text-body-sm text-on-surface-variant mb-4">Locks in the price above and makes this plan available for learners to subscribe to. Do this last, after the price is final.</p>
            <form method="POST" action="{{ route('admin.subscription-plans.sync', $plan->interval->value) }}">
                @csrf
                <x-primary-button class="w-auto px-8">Create on Paystack</x-primary-button>
            </form>
        </div>
    @endunless
</x-layouts.app>
