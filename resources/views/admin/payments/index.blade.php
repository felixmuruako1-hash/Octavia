<x-layouts.app :title="'Payments'">
    <header class="space-y-2">
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Payments</h1>
    </header>

    @session('status')
        @if ($value === 'payment-confirmed')
            <div class="bg-primary-container/10 border border-primary/30 rounded-lg px-4 py-3">
                <p class="text-body-sm text-primary">Payment confirmed and fulfilled.</p>
            </div>
        @elseif ($value === 'payment-already-confirmed')
            <div class="bg-surface-variant/50 border border-outline-variant rounded-lg px-4 py-3">
                <p class="text-body-sm text-on-background">That payment was already confirmed.</p>
            </div>
        @endif
    @endsession

    @error('confirm')
        <div class="bg-error-container/20 border border-error/40 rounded-lg px-4 py-3">
            <p class="text-body-sm text-error">{{ $message }}</p>
        </div>
    @enderror

    <div class="bg-surface-container border border-outline-variant rounded-xl overflow-x-auto">
        <table class="w-full text-body-sm">
            <thead>
                <tr class="text-left text-label-caps font-label-caps text-on-surface-variant uppercase border-b border-outline-variant">
                    <th class="px-4 py-3">Reference</th>
                    <th class="px-4 py-3">User</th>
                    <th class="px-4 py-3">Amount</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/50">
                @foreach ($payments as $payment)
                    <tr>
                        <td class="px-4 py-3 font-code-md text-code-md text-on-background">{{ $payment->reference }}</td>
                        <td class="px-4 py-3 text-on-surface-variant">{{ $payment->user->name }}</td>
                        <td class="px-4 py-3 text-on-background">{{ $payment->currency }} {{ number_format($payment->amount_cents / 100, 2) }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded text-code-md font-code-md {{ $payment->status->value === 'success' ? 'bg-primary-container/10 text-primary' : ($payment->status->value === 'failed' ? 'bg-error-container/10 text-error' : 'bg-surface-variant text-on-surface-variant') }}">{{ ucfirst($payment->status->value) }}</span>
                            @if ($payment->manually_confirmed_at)
                                <span class="block text-label-caps font-label-caps text-on-surface-variant mt-1">Confirmed by {{ $payment->confirmedBy?->name ?? 'an admin' }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-on-surface-variant">{{ $payment->created_at->format('M j, Y') }}</td>
                        <td class="px-4 py-3 text-right">
                            @if ($payment->status->value === 'pending')
                                <form method="POST" action="{{ route('admin.payments.confirm', $payment) }}" onsubmit="return confirm('Re-verify this transaction with Paystack and fulfill it if successful?');">
                                    @csrf
                                    <button class="text-label-caps font-label-caps text-primary uppercase hover:underline">Confirm</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="flex justify-center gap-4">
        @if ($payments->previousCursor())
            <a href="{{ route('admin.payments.index', ['cursor' => $payments->previousCursor()->encode()]) }}" class="px-4 py-2 border border-outline-variant rounded font-label-caps text-label-caps uppercase text-on-surface-variant hover:border-primary transition-colors">Previous</a>
        @endif
        @if ($payments->nextCursor())
            <a href="{{ route('admin.payments.index', ['cursor' => $payments->nextCursor()->encode()]) }}" class="px-4 py-2 border border-outline-variant rounded font-label-caps text-label-caps uppercase text-on-surface-variant hover:border-primary transition-colors">Next</a>
        @endif
    </div>
</x-layouts.app>
