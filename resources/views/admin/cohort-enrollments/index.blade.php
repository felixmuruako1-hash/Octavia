<x-layouts.app :title="'Cohort students'">
    <header class="space-y-2">
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Cohort students</h1>
    </header>

    @if (session('status'))
        <p class="text-body-sm text-primary bg-primary-container/10 border border-primary/20 rounded-lg px-4 py-3">Saved.</p>
    @endif

    @error('confirm')
        <div class="bg-error-container/20 border border-error/40 rounded-lg px-4 py-3">
            <p class="text-body-sm text-error">{{ $message }}</p>
        </div>
    @enderror

    <div class="bg-surface-container border border-outline-variant rounded-xl overflow-x-auto">
        <table class="w-full text-body-sm">
            <thead>
                <tr class="text-left text-label-caps font-label-caps text-on-surface-variant uppercase border-b border-outline-variant">
                    <th class="px-4 py-3">Student</th>
                    <th class="px-4 py-3">Cohort</th>
                    <th class="px-4 py-3">Track</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Referral</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/50">
                @foreach ($enrollments as $enrollment)
                    <tr>
                        <td class="px-4 py-3 text-on-background font-bold">{{ $enrollment->user->name }}</td>
                        <td class="px-4 py-3 text-on-surface-variant">{{ $enrollment->cohort->title }}</td>
                        <td class="px-4 py-3 text-on-surface-variant">{{ $enrollment->course->title }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded text-code-md font-code-md {{ $enrollment->status->value === 'paid' ? 'bg-primary-container/10 text-primary' : 'bg-surface-variant text-on-surface-variant' }}">{{ $enrollment->status->label() }}</span>
                            @if ($enrollment->status->value !== 'paid')
                                <form method="POST" action="{{ route('admin.cohort-enrollments.confirm-payment', $enrollment->ulid) }}" onsubmit="return confirm('Re-verify with Paystack and unlock weeks 3-6 if successful?');" class="inline">
                                    @csrf
                                    <button class="block text-label-caps font-label-caps text-primary uppercase hover:underline mt-1">Confirm payment</button>
                                </form>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.cohort-enrollments.referral', $enrollment->ulid) }}" class="space-y-2">
                                @csrf
                                @method('PUT')
                                <label class="inline-flex items-center gap-2">
                                    <input type="hidden" name="referral_eligible" value="0">
                                    <input type="checkbox" name="referral_eligible" value="1" @checked($enrollment->referral_eligible) class="rounded border-outline-variant">
                                    <span class="text-body-sm text-on-background">Eligible</span>
                                </label>
                                <input type="text" name="referral_note" value="{{ old('referral_note', $enrollment->referral_note) }}" placeholder="Note (optional)" class="w-full bg-surface-container-lowest border border-outline-variant rounded px-3 py-1.5 text-body-sm text-on-background focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-colors">
                                <button class="text-label-caps font-label-caps text-primary uppercase hover:underline">Save</button>
                            </form>
                        </td>
                        <td class="px-4 py-3"></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $enrollments->links() }}
</x-layouts.app>
