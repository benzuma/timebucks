<x-app-layout>
    {{-- Alpine Store (left intact) --}}
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('dashboard', {
                data: @js($data),
                dashboardModal: true,
                webPushModal: false,
                closeModal() {
                    this.dashboardModal = false;
                },
                openWebPushModal() {
                    this.webPushModal = true;
                },
                init() {
                    console.log(this.data.activeModal?.colors);
                    setTimeout(() => {
                        this.openWebPushModal();
                    }, 4000);
                },
                callMethod(method) {
                    this[method]();
                }
            });
        });
    </script>


    <div class="pt-10 pb-16">
        <div class=" mx-auto max-w-7xl px-4 sm:px-6 lg:px-8"">

            @if ($data['activeModal'])
                @component('components.dashboard.modal', ['data' => $data])
                @endcomponent
            @endif
        </div>
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Header + quick actions --}}
            <div class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-900">Dashboard</h1>
                    <p class="mt-1 text-sm text-gray-500">Overview of your earnings, watch time, and activity.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('home') }}"
                        class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50">
                        Watch paid videos
                    </a>
                    <a href="{{ route('team') }}"
                        class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50">
                        Friends
                    </a>
                    <a href="{{ route('sponsored-referrals') }}"
                        class="inline-flex items-center gap-2 rounded-lg border border-cyan-500/40 bg-cyan-50 px-3 py-2 text-sm font-semibold text-cyan-700 hover:bg-cyan-100">
                        Hire marketer
                    </a>
                </div>
            </div>

            {{-- KPI cards --}}
            <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Profit Value</p>
                    <p class="mt-2 text-2xl font-semibold text-gray-900">
                        {{ number_format($data['user']->account->balance, 2) }}
                    </p>
                    <p class="text-xs text-gray-500">
                        {{ number_format($data['user']->account->balance * userConversionRate(), 2) }}
                        {{ userCurrency() }}
                    </p>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Watch Time</p>
                    <p class="mt-2 text-2xl font-semibold text-gray-900">
                        {{ number_format($data['user']->account->watch_time / 60, 2) }}
                        <span class="text-sm font-medium text-gray-500">mins</span>
                    </p>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Total Invites</p>
                    <p class="mt-2 text-2xl font-semibold text-gray-900">
                        {{ $data['user']->referrees->count() }}
                    </p>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Referral Earnings</p>
                    <p class="mt-2 text-2xl font-semibold text-gray-900">
                        $ {{ number_format($data['totalReferralEarnings'], 2) }}
                    </p>
                </div>
            </section>

            {{-- Secondary stats --}}
            <section class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Monthly Earnings</p>
                    <p class="mt-2 text-xl font-semibold text-gray-900">
                        $
                        {{ number_format(($data['totalWithdrawals'] + $data['account']->balance) / max(1, $data['daysAfterRegister'] / 30), 2) }}
                    </p>
                </div>
                <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Daily Earnings</p>
                    <p class="mt-2 text-xl font-semibold text-gray-900">
                        $
                        {{ number_format(($data['totalWithdrawals'] + $data['account']->balance) / max(1, $data['daysAfterRegister']), 2) }}
                    </p>
                </div>
                <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Joined</p>
                    <p class="mt-2 text-xl font-semibold text-gray-900">{{ $data['user']->date }}</p>
                </div>
                @isset($data['transactions']->first()->date)
                    <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Last Withdrawal</p>
                        <p class="mt-2 text-xl font-semibold text-gray-900">{{ $data['transactions']->first()->date }}</p>
                    </div>
                @endisset
            </section>

            {{-- Recent transactions (table on md+, cards on mobile) --}}
            <section class="mt-10">
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900">My Recent Transactions</h2>
                </div>

                <div class="hidden overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm md:block">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                    Type</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                    Amount</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                    Status</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                    Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @foreach ($data['transactions'] as $transaction)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm text-gray-700">{{ $transaction->type_text }}</td>
                                    <td class="px-4 py-3 text-sm font-medium text-gray-900">$
                                        {{ number_format($transaction->amount, 2) }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600">{{ $transaction->status_text }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600">{{ $transaction->date }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Mobile cards --}}
                <div class="md:hidden space-y-3">
                    @foreach ($data['transactions'] as $transaction)
                        <div class="rounded-xl border border-gray-200 bg-white p-3 shadow-sm">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-semibold text-gray-900">$
                                        {{ number_format($transaction->amount, 2) }}</p>
                                    <p class="text-xs text-gray-500">{{ $transaction->type_text }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-gray-500">{{ $transaction->status_text }}</p>
                                    <p class="text-xs text-gray-500">{{ $transaction->date }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Feature shortcuts --}}
            <section class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm">
                    <div class="aspect-square w-full rounded-lg bg-gray-50 flex items-center justify-center">
                        <img src="{{ asset('telegram.png') }}" class="w-32" alt="Telegram">
                    </div>
                    <div class="mt-4 text-center">
                        <p class="font-semibold text-gray-900">Telegram Channel</p>
                        <p class="text-sm text-gray-500">Live updates on our Telegram channel</p>
                        <a href="{{ config('app.telegram-channel') }}"
                            class="mt-3 inline-flex rounded-lg border border-cyan-500/40 bg-cyan-50 px-4 py-1.5 text-sm font-semibold text-cyan-700 hover:bg-cyan-100">Join
                            now</a>
                    </div>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm">
                    <div class="aspect-square w-full rounded-lg bg-gray-50 flex items-center justify-center">
                        <img src="{{ asset('watch-videos.png') }}" class="w-32" alt="Watch videos">
                    </div>
                    <div class="mt-4 text-center">
                        <p class="font-semibold text-gray-900">Paid Videos</p>
                        <p class="text-sm text-gray-500">Watch paid videos</p>
                        <a href="{{ route('home') }}"
                            class="mt-3 inline-flex rounded-lg border border-gray-300 bg-white px-4 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50">View
                            now</a>
                    </div>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm">
                    <div class="aspect-square w-full rounded-lg bg-gray-50 flex items-center justify-center">
                        <img src="{{ asset('withdraw.png') }}" class="w-32" alt="Withdraw">
                    </div>
                    <div class="mt-4 text-center">
                        <p class="font-semibold text-gray-900">Withdraw</p>
                        <p class="text-sm text-gray-500">Withdraw your earnings</p>
                        <a href="{{ route('withdraw') }}"
                            class="mt-3 inline-flex rounded-lg border border-gray-300 bg-white px-4 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50">View
                            now</a>
                    </div>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm">
                    <div class="aspect-square w-full rounded-lg bg-gray-50 flex items-center justify-center">
                        <img src="{{ asset('creditcard.png') }}" class="w-32" alt="Credit card withdraw">
                    </div>
                    <div class="mt-4 text-center">
                        <p class="font-semibold text-gray-900">Credit Card Withdraw</p>
                        <p class="text-sm text-gray-500">Withdraw your earnings</p>
                        <a href="{{ route('credit-card-withdrawal') }}"
                            class="mt-3 inline-flex rounded-lg border border-gray-300 bg-white px-4 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50">View
                            now</a>
                    </div>
                </div>
            </section>

            {{-- Live withdrawals --}}
            <section class="mt-10">
                <h2 class="text-lg font-semibold text-gray-900">Live withdrawals</h2>
                <div class="mt-3 space-y-3">
                    @foreach ($data['recentTransactions'] as $transaction)
                        <div class="rounded-xl border border-cyan-500/30 bg-cyan-50 p-3 shadow-sm">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-semibold text-cyan-800">{{ $transaction->data['amount'] }}
                                    </p>
                                    <p class="text-xs capitalize text-cyan-700/90">{{ $transaction->data['name'] }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-cyan-700/90">{{ $transaction->data['country'] }}</p>
                                    <p class="text-xs text-cyan-700/90">{{ $transaction->date }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

        </div>
    </div>
</x-app-layout>
