@component('layouts.app')
    <div class="px-3 sm:px-4 pt-12 pb-12">
        {{-- Page header --}}
        <div class="mx-auto max-w-6xl">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h1 class="text-xl sm:text-2xl font-semibold text-gray-900">My Transactions</h1>
                    <p class="mt-1 text-sm text-gray-500">
                        A detailed list of your deposits, earnings and withdrawals.
                    </p>
                </div>
                @if (!empty($data['limitedTransactions']) && $data['limitedTransactions']->count())
                    <div class="text-sm text-gray-500">
                        Showing activity since
                        <span class="font-medium text-gray-700">
                            {{ optional($data['limitedTransactions']->last())->date ?? now()->format('F jS, Y') }}
                        </span>
                    </div>
                @endif
            </div>
        </div>

        {{-- Summary card --}}
        <div class="mx-auto mt-6 max-w-6xl">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-semibold text-gray-900">Summary</h2>
                    <button type="button"
                        class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium text-gray-600 hover:bg-gray-50">
                        Options
                        <svg xmlns="http://www.w3.org/2000/svg" class="ml-1 h-4 w-4" viewBox="0 0 16 16"
                            fill="currentColor">
                            <path
                                d="M3 9.5a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3m5 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3m5 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3" />
                        </svg>
                    </button>
                </div>

                @if (!empty($data['limitedTransactions']) && $data['limitedTransactions']->count())
                    <div class="mt-4 space-y-2 text-sm">
                        @foreach ($data['limitedTransactions'] as $transaction)
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="inline-flex items-center rounded-md bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-700">
                                        {{ $transaction->type_text }}
                                    </span>

                                    @if (auth()->user()->account->active)
                                        <span
                                            class="inline-flex items-center rounded-md bg-green-50 px-2 py-0.5 text-[11px] font-semibold text-green-700 ring-1 ring-inset ring-green-200">
                                            CLASSIFIED
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center rounded-md bg-amber-50 px-2 py-0.5 text-[11px] font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">
                                            UNCLASSIFIED
                                        </span>
                                    @endif
                                </div>

                                <div class="tabular-nums font-medium text-gray-900">
                                    $ {{ number_format($transaction->amount, 2) }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4 border-t border-gray-200 pt-4">
                        <div class="flex items-center justify-between text-sm font-semibold text-gray-900">
                            <span>Total</span>
                            <span class="tabular-nums">
                                $ {{ number_format($data['limitedTransactions']->sum('amount'), 2) }}
                            </span>
                        </div>
                    </div>
                @else
                    <p class="mt-2 text-sm text-gray-500">No recent activity yet.</p>
                @endif
            </div>
        </div>

        {{-- Full list --}}
        <div class="mx-auto mt-8 max-w-6xl">
            @forelse ($data['transactions'] as $transaction)
                @php
                    $status = \Illuminate\Support\Str::lower($transaction->status_text);
                    $statusClasses = match (true) {
                        str_contains($status, 'success') ||
                            str_contains($status, 'complete') ||
                            str_contains($status, 'paid')
                            => 'bg-green-50 text-green-700 ring-green-200',
                        str_contains($status, 'pending') || str_contains($status, 'review')
                            => 'bg-amber-50 text-amber-700 ring-amber-200',
                        str_contains($status, 'failed') ||
                            str_contains($status, 'rejected') ||
                            str_contains($status, 'cancel')
                            => 'bg-rose-50 text-rose-700 ring-rose-200',
                        default => 'bg-gray-50 text-gray-700 ring-gray-200',
                    };
                @endphp

                <div class="mb-4 rounded-2xl border border-gray-200 bg-white p-4 shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span
                                    class="inline-flex items-center rounded-md bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-700">
                                    {{ $transaction->type_text }}
                                </span>
                                <span
                                    class="inline-flex items-center rounded-md px-2 py-0.5 text-[11px] font-semibold ring-1 ring-inset {{ $statusClasses }}">
                                    {{ $transaction->status_text }}
                                </span>
                            </div>

                            <div class="mt-2 text-sm text-gray-500">
                                <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                                    <span class="tabular-nums">$ {{ number_format($transaction->amount, 2) }}</span>
                                    <span class="text-gray-300">•</span>
                                    <span>Method: <span
                                            class="font-medium text-gray-700">{{ $transaction->method }}</span></span>
                                    <span class="text-gray-300">•</span>
                                    <span>ID: <span
                                            class="font-mono text-xs text-gray-600">{{ $transaction->fake_id }}</span></span>
                                </div>
                                <div class="mt-1 text-xs text-gray-500">
                                    Date: <span class="font-medium text-gray-700">{{ $transaction->date }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="text-right">
                            <div class="text-sm font-semibold text-gray-900 tabular-nums">$
                                {{ number_format($transaction->amount, 2) }}</div>
                            <div class="mt-1 text-xs text-gray-500">Amount</div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-gray-200 bg-white p-8 text-center shadow-sm">
                    <p class="text-sm text-gray-600">
                        You don’t have any transactions yet.
                    </p>
                </div>
            @endforelse
        </div>
    </div>
@endcomponent
