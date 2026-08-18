<x-layouts.app :title="'Payments'">
    <header class="space-y-2">
        <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">Payments</h1>
    </header>

    <div class="bg-surface-container border border-outline-variant rounded-xl overflow-x-auto">
        <table class="w-full text-body-sm">
            <thead>
                <tr class="text-left text-label-caps font-label-caps text-on-surface-variant uppercase border-b border-outline-variant">
                    <th class="px-4 py-3">Reference</th>
                    <th class="px-4 py-3">User</th>
                    <th class="px-4 py-3">Amount</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Date</th>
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
                        </td>
                        <td class="px-4 py-3 text-on-surface-variant">{{ $payment->created_at->format('M j, Y') }}</td>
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
