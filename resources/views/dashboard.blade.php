<x-app-layout>
    {{-- Alpine Store (unchanged) --}}
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('dashboard', {
                data: @js($data),
                dashboardModal: Boolean(@js($data['activeModal'] ?? false)),
                webPushModal: false,
                closeModal() {
                    this.dashboardModal = false;
                },
                openWebPushModal() {
                    this.webPushModal = true;
                },
                init() {
                    // Never stack the web-push prompt on top of an
                    // active modal pop-up.
                    if (this.data.activeModal) {
                        return;
                    }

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

    @php
        $user = $data['user'] ?? null;
        $account = $user->account ?? null;

        $balance = (float) ($account->balance ?? 0);
        $balanceLocal = $balance * (float) (function_exists('userConversionRate') ? userConversionRate() : 1);
        $currency = function_exists('userCurrency') ? userCurrency() : '';

        $watchMinutes = (int) floor(((int) ($account->watch_time ?? 0)) / 60);
        $invites = (int) (optional($user->referrees)->count() ?? 0);
        // $teamWatchMinutes = (int) data_get($data, 'team_watch_minutes', 0);
        $teamWatchMinutes = (int) ($data['user']->referrees->sum('user.account.watch_time') / 60);

        $targets = ['watch' => 750, 'invites' => 15, 'team' => 1500];

        $pWatch = min(100, $targets['watch'] ? ($watchMinutes / $targets['watch']) * 100 : 0);
        $pInvites = min(100, $targets['invites'] ? ($invites / $targets['invites']) * 100 : 0);
        $pTeam = min(100, $targets['team'] ? ($teamWatchMinutes / $targets['team']) * 100 : 0);

        $eligible =
            $watchMinutes >= $targets['watch'] &&
            $invites >= $targets['invites'] &&
            $teamWatchMinutes >= $targets['team'];

        $monthly = (float) number_format(
            (($data['totalWithdrawals'] ?? 0) + $balance) / max(1, ($data['daysAfterRegister'] ?? 1) / 30),
            2,
            '.',
            '',
        );
        $daily = (float) number_format(
            (($data['totalWithdrawals'] ?? 0) + $balance) / max(1, $data['daysAfterRegister'] ?? 1),
            2,
            '.',
            '',
        );

        $transactions = $data['transactions'] ?? collect();
        $recentTransactions = $data['recentTransactions'] ?? collect();
    @endphp

    <div class="pb-16">
        {{-- HERO / SUMMARY — colorful, subtle, professional --}}
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-8">
            <div class="rounded-2xl bg-white ring-1 ring-slate-200 overflow-hidden">
                {{-- Gradient top bar --}}
                <div class="h-1 w-full bg-gradient-to-r from-emerald-500 via-cyan-500 to-indigo-500"></div>

                <div class="p-6 sm:p-8">
                    <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <h1 class="text-2xl font-semibold text-slate-900">
                                Welcome back{{ $user?->name ? ', ' . $user->name : '' }} 👋
                            </h1>
                            <p class="mt-1 text-sm text-slate-600">Your earnings, progress, and recent activity at a
                                glance.</p>

                            @if (!$eligible)
                                <div class="mt-4 text-xs">
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-1 font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11V5H9v2h2zm0 8v-6H9v6h2z" />
                                        </svg>
                                        Complete the 1st withdrawal requirements below
                                    </span>
                                </div>
                            @else
                                <div class="mt-4 text-xs">
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-1 font-medium text-emerald-800 ring-1 ring-inset ring-emerald-700/20">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                                            <path
                                                d="M16.707 5.293a1 1 0 00-1.414 0L8.5 12.086 6.207 9.793a1 1 0 10-1.414 1.414l3 3c.39.39 1.024.39 1.414 0l7-7a1 1 0 000-1.414z" />
                                        </svg>
                                        You’re eligible to withdraw
                                    </span>
                                </div>
                            @endif
                        </div>

                        {{-- Colorful quick actions --}}
                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 lg:w-[52%]">
                            <a href="{{ route('home') }}"
                                class="group rounded-xl bg-gradient-to-br from-emerald-50 to-white p-3 text-sm ring-1 ring-emerald-200/60 hover:from-emerald-100 hover:ring-emerald-300 transition">
                                <div class="font-semibold text-slate-900">Watch Videos</div>
                                <div class="text-emerald-700/80">Earn by watching</div>
                            </a>
                            <a href="{{ config('app.telegram-channel') }}"
                                class="group rounded-xl bg-gradient-to-br from-cyan-50 to-white p-3 text-sm ring-1 ring-cyan-200/60 hover:from-cyan-100 hover:ring-cyan-300 transition">
                                <div class="font-semibold text-slate-900">Join Telegram </div>
                                <div class="text-cyan-700/80">Stay updated</div>
                            </a>
                            <a href="{{ route('sponsored-referrals') }}"
                                class="group rounded-xl bg-gradient-to-br from-indigo-50 to-white p-3 text-sm ring-1 ring-indigo-200/60 hover:from-indigo-100 hover:ring-indigo-300 transition">
                                <div class="font-semibold text-slate-900">Hire Marketer</div>
                                <div class="text-indigo-700/80">Get referrals</div>
                            </a>

                            @if ($data['totalWithdrawals'] > 0)
                                <a href="{{ route('disbursement-attempt') }}"
                                    class="group rounded-xl bg-gradient-to-br from-fuchsia-50 to-white p-3 text-sm ring-1 ring-fuchsia-200/60 hover:from-fuchsia-100 hover:ring-fuchsia-300 transition">
                                    <div class="font-semibold text-slate-900">Disbursement</div>
                                    <div class="text-fuchsia-700/80">Track withdrawals</div>
                                </a>
                            @else
                                <a href="{{ route('withdraw') }}"
                                    class="group rounded-xl bg-gradient-to-br from-fuchsia-50 to-white p-3 text-sm ring-1 ring-fuchsia-200/60 hover:from-fuchsia-100 hover:ring-fuchsia-300 transition">
                                    <div class="font-semibold text-slate-900">Withdraw</div>
                                    <div class="text-fuchsia-700/80">Payouts</div>
                                </a>
                            @endif


                        </div>
                    </div>
                </div>
            </div>

            {{-- Optional modal from server --}}
            @if ($data['activeModal'] ?? false)
                <div class="mt-4">
                    @component('components.dashboard.modal', ['data' => $data])
                    @endcomponent
                </div>
            @endif
        </div>

        {{-- MAIN GRID --}}
        <div class="mx-auto mt-8 max-w-7xl px-4 sm:px-6 lg:px-8 grid grid-cols-1 gap-6 lg:grid-cols-3">
            {{-- MAIN COLUMN --}}
            <div class="space-y-6 lg:col-span-2">
                {{-- KPI CARDS — gradient accents + readable numbers --}}
                <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <div class="rounded-xl border border-emerald-200/60 bg-white p-4 shadow-sm">
                        <div class="h-1 -mt-1 -mx-4 rounded-t-xl bg-gradient-to-r from-emerald-500 to-teal-400"></div>
                        <p class="mt-2 text-xs font-medium uppercase tracking-wide text-emerald-700">Profit Value</p>
                        <p
                            class="mt-1 text-2xl font-semibold bg-gradient-to-r from-emerald-600 to-teal-600 bg-clip-text text-transparent">
                            ${{ number_format($balance, 2) }}
                        </p>
                        <p class="text-xs text-slate-500">{{ number_format($balanceLocal, 2) }} {{ $currency }}</p>
                    </div>

                    <div class="rounded-xl border border-cyan-200/60 bg-white p-4 shadow-sm">
                        <div class="h-1 -mt-1 -mx-4 rounded-t-xl bg-gradient-to-r from-cyan-500 to-sky-400"></div>
                        <p class="mt-2 text-xs font-medium uppercase tracking-wide text-cyan-700">Watch Time</p>
                        <p
                            class="mt-1 text-2xl font-semibold bg-gradient-to-r from-cyan-600 to-sky-600 bg-clip-text text-transparent">
                            {{ number_format($watchMinutes) }} <span
                                class="text-sm font-medium text-slate-500">mins</span>
                        </p>
                    </div>

                    <div class="rounded-xl border border-indigo-200/60 bg-white p-4 shadow-sm">
                        <div class="h-1 -mt-1 -mx-4 rounded-t-xl bg-gradient-to-r from-indigo-500 to-violet-500"></div>
                        <p class="mt-2 text-xs font-medium uppercase tracking-wide text-indigo-700">Total Invites</p>
                        <p
                            class="mt-1 text-2xl font-semibold bg-gradient-to-r from-indigo-600 to-violet-600 bg-clip-text text-transparent">
                            {{ $invites }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-fuchsia-200/60 bg-white p-4 shadow-sm">
                        <div class="h-1 -mt-1 -mx-4 rounded-t-xl bg-gradient-to-r from-fuchsia-500 to-pink-500"></div>
                        <p class="mt-2 text-xs font-medium uppercase tracking-wide text-fuchsia-700">Referral Earnings
                        </p>
                        <p
                            class="mt-1 text-2xl font-semibold bg-gradient-to-r from-fuchsia-600 to-pink-600 bg-clip-text text-transparent">
                            $ {{ number_format($data['totalReferralEarnings'] ?? 0, 2) }}
                        </p>
                    </div>
                </section>

                {{-- ELIGIBILITY PROGRESS — gradient bars --}}
                {{-- <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <h2 class="text-base font-semibold text-slate-900">First Withdrawal Requirements</h2>
                        @if ($eligible)
                            <span class="text-xs font-medium text-emerald-600">All requirements met</span>
                        @else
                            <span class="text-xs text-slate-500">Complete the steps below</span>
                        @endif
                    </div>

                    <div class="mt-4 space-y-4">
                        <div>
                            <div class="mb-1 flex items-center justify-between text-sm">
                                <span class="font-medium text-slate-700">Watch Videos</span>
                                <span class="text-slate-500">{{ $watchMinutes }} / {{ $targets['watch'] }} mins</span>
                            </div>
                            <div class="h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-teal-500"
                                    style="width: {{ $pWatch }}%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="mb-1 flex items-center justify-between text-sm">
                                <span class="font-medium text-slate-700">Invite Friends</span>
                                <span class="text-slate-500">{{ $invites }} / {{ $targets['invites'] }}</span>
                            </div>
                            <div class="h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full bg-gradient-to-r from-cyan-500 to-sky-500"
                                    style="width: {{ $pInvites }}%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="mb-1 flex items-center justify-between text-sm">
                                <span class="font-medium text-slate-700">Team Watch Time</span>
                                <span class="text-slate-500">{{ $teamWatchMinutes }} / {{ $targets['team'] }}
                                    mins</span>
                            </div>
                            <div class="h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full bg-gradient-to-r from-indigo-500 to-violet-500"
                                    style="width: {{ $pTeam }}%"></div>
                            </div>
                        </div>
                    </div>

                    @if (!$eligible)
                        <div class="mt-4 flex flex-wrap gap-2">
                            <a href="{{ route('home') }}"
                                class="inline-flex items-center rounded-lg bg-gradient-to-r from-emerald-600 to-teal-600 px-3 py-2 text-sm font-semibold text-white hover:from-emerald-700 hover:to-teal-700">Watch
                                paid videos</a>
                            <a href="{{ route('team') }}"
                                class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Invite
                                friends</a>
                            <a href="{{ route('sponsored-referrals') }}"
                                class="inline-flex items-center rounded-lg bg-gradient-to-r from-cyan-600 to-sky-600 px-3 py-2 text-sm font-semibold text-white hover:from-cyan-700 hover:to-sky-700">Hire
                                marketer</a>
                        </div>
                    @endif
                </section> --}}

                {{-- EARNINGS PACE — subtle tinted backgrounds --}}
                <section class="grid gap-4 sm:grid-cols-2">
                    <div
                        class="rounded-2xl border border-emerald-200/60 bg-gradient-to-br from-white to-emerald-50/60 p-5 shadow-sm">
                        <p class="text-xs font-medium uppercase tracking-wide text-emerald-700">Estimated Monthly</p>
                        <p class="mt-1 text-2xl font-semibold text-emerald-800">$ {{ number_format($monthly, 2) }}</p>
                        <p class="text-xs text-emerald-800/80">Based on your average so far.</p>
                    </div>
                    <div
                        class="rounded-2xl border border-cyan-200/60 bg-gradient-to-br from-white to-cyan-50/60 p-5 shadow-sm">
                        <p class="text-xs font-medium uppercase tracking-wide text-cyan-700">Estimated Daily</p>
                        <p class="mt-1 text-2xl font-semibold text-cyan-800">$ {{ number_format($daily, 2) }}</p>
                        <p class="text-xs text-cyan-800/80">Lasting average since join date.</p>
                    </div>
                </section>

                {{-- RECENT TRANSACTIONS --}}
                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="mb-3 flex items-center justify-between">
                        <h2 class="text-base font-semibold text-slate-900">My Recent Transactions</h2>
                    </div>

                    @if (($transactions?->count() ?? 0) > 0)
                        <div class="hidden overflow-hidden rounded-xl border border-slate-200 bg-white md:block">
                            <table class="min-w-full divide-y divide-slate-200">
                                <thead class="bg-slate-50">
                                    <tr>
                                        <th
                                            class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">
                                            Type</th>
                                        <th
                                            class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">
                                            Amount</th>
                                        <th
                                            class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">
                                            Status</th>
                                        <th
                                            class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">
                                            Date</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200 bg-white">
                                    @foreach ($transactions as $transaction)
                                        <tr class="hover:bg-slate-50">
                                            <td class="px-4 py-3 text-sm text-slate-700">{{ $transaction->type_text }}
                                            </td>
                                            <td class="px-4 py-3 text-sm font-medium text-slate-900">$
                                                {{ number_format($transaction->amount, 2) }}</td>
                                            <td class="px-4 py-3 text-sm">
                                                <span
                                                    class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium
                                                    @class([
                                                        'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20' => str(
                                                            $transaction->status_text)->contains(['Paid', 'Completed', 'Success']),
                                                        'bg-amber-50 text-amber-800 ring-1 ring-amber-600/20' => str(
                                                            $transaction->status_text)->contains(['Pending', 'Processing']),
                                                        'bg-rose-50 text-rose-700 ring-1 ring-rose-600/20' => str(
                                                            $transaction->status_text)->contains(['Failed', 'Declined']),
                                                    ])">
                                                    {{ $transaction->status_text }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 text-sm text-slate-600">{{ $transaction->date }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- Mobile cards --}}
                        <div class="md:hidden space-y-3">
                            @foreach ($transactions as $transaction)
                                <div class="rounded-xl border border-slate-200 bg-white p-3 shadow-sm">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-sm font-semibold text-slate-900">$
                                                {{ number_format($transaction->amount, 2) }}</p>
                                            <p class="text-xs text-slate-500">{{ $transaction->type_text }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-xs">
                                                <span
                                                    class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium
                                                    @class([
                                                        'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20' => str(
                                                            $transaction->status_text)->contains(['Paid', 'Completed', 'Success']),
                                                        'bg-amber-50 text-amber-800 ring-1 ring-amber-600/20' => str(
                                                            $transaction->status_text)->contains(['Pending', 'Processing']),
                                                        'bg-rose-50 text-rose-700 ring-1 ring-rose-600/20' => str(
                                                            $transaction->status_text)->contains(['Failed', 'Declined']),
                                                    ])">
                                                    {{ $transaction->status_text }}
                                                </span>
                                            </p>
                                            <p class="text-xs text-slate-500 mt-1">{{ $transaction->date }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center">
                            <p class="font-medium text-slate-800">No transactions yet</p>
                            <p class="mt-1 text-sm text-slate-600">Start by watching paid videos or inviting friends to
                                earn.</p>
                            <div class="mt-3 flex justify-center gap-2">
                                <a href="{{ route('home') }}"
                                    class="inline-flex items-center rounded-lg bg-gradient-to-r from-emerald-600 to-teal-600 px-3 py-2 text-sm font-semibold text-white hover:from-emerald-700 hover:to-teal-700">Watch
                                    videos</a>
                                <a href="{{ route('team') }}"
                                    class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Invite
                                    friends</a>
                            </div>
                        </div>
                    @endif
                </section>
            </div>

            {{-- SIDEBAR --}}
            <aside class="space-y-6">
                {{-- REFERRAL / QUICK SHARE --}}
                <div x-data="{
                    link: @js(optional(auth()->user()->referral)->link),
                    copied: false,
                    async copy() {
                        try {
                            if (navigator.clipboard?.writeText) { await navigator.clipboard.writeText(this.link); } else {
                                const i = $refs.refInput;
                                i.removeAttribute('readonly');
                                i.select();
                                document.execCommand('copy');
                                i.setAttribute('readonly', true);
                            }
                            this.copied = true;
                            setTimeout(() => this.copied = false, 1500);
                            window.toastify?.success?.('Referral link copied');
                        } catch (e) { alert('Unable to copy'); }
                    }
                }" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h3 class="text-base font-semibold text-slate-900">Invite & Earn</h3>
                    <p class="mt-1 text-sm text-slate-600">Share your unique link and earn from referrals.</p>

                    <div class="mt-3">
                        <label class="sr-only">Referral link</label>
                        <div class="flex items-stretch gap-2">
                            <input x-ref="refInput" :value="link" readonly
                                class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                            <button @click="copy"
                                class="rounded-lg bg-gradient-to-r from-indigo-600 to-violet-600 px-3 py-2 text-sm font-semibold text-white hover:from-indigo-700 hover:to-violet-700"
                                x-text="copied ? 'Copied' : 'Copy'"></button>
                        </div>
                    </div>

                    <div class="mt-3 flex flex-wrap gap-2">
                        <a href="{{ route('team') }}"
                            class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">Manage
                            referrals</a>
                        <a href="{{ route('sponsored-referrals') }}"
                            class="inline-flex items-center rounded-lg bg-gradient-to-r from-cyan-600 to-sky-600 px-3 py-2 text-xs font-semibold text-white hover:from-cyan-700 hover:to-sky-700">Hire
                            marketer</a>
                    </div>
                </div>

                {{-- QUICK ACTIONS --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h3 class="text-base font-semibold text-slate-900">Quick Actions</h3>
                    <ul class="mt-3 space-y-2 text-sm">
                        <li>
                            <a class="group flex justify-between rounded-lg border border-emerald-200/60 px-3 py-2 bg-gradient-to-r from-emerald-50 to-white hover:from-emerald-100"
                                href="{{ route('home') }}">
                                <span class="text-emerald-900">Watch paid videos</span><span
                                    class="text-emerald-700/60 group-hover:text-emerald-800">→</span>
                            </a>
                        </li>
                        <li>
                            <a class="group flex justify-between rounded-lg border border-fuchsia-200/60 px-3 py-2 bg-gradient-to-r from-fuchsia-50 to-white hover:from-fuchsia-100"
                                href="{{ route('withdraw') }}">
                                <span class="text-fuchsia-900">Withdraw earnings</span><span
                                    class="text-fuchsia-700/60 group-hover:text-fuchsia-800">→</span>
                            </a>
                        </li>
                        <li>
                            <a class="group flex justify-between rounded-lg border border-indigo-200/60 px-3 py-2 bg-gradient-to-r from-indigo-50 to-white hover:from-indigo-100"
                                href="{{ route('credit-card-withdrawal') }}">
                                <span class="text-indigo-900">Credit card withdraw</span><span
                                    class="text-indigo-700/60 group-hover:text-indigo-800">→</span>
                            </a>
                        </li>
                        <li>
                            <a class="group flex justify-between rounded-lg border border-cyan-200/60 px-3 py-2 bg-gradient-to-r from-cyan-50 to-white hover:from-cyan-100"
                                href="{{ config('app.telegram-channel') }}">
                                <span class="text-cyan-900">Join Telegram updates</span><span
                                    class="text-cyan-700/60 group-hover:text-cyan-800">→</span>
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- LIVE WITHDRAWALS --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h3 class="text-base font-semibold text-slate-900">Live Withdrawals</h3>
                    <div class="mt-3 space-y-3">
                        @forelse ($recentTransactions as $transaction)
                            <div
                                class="rounded-xl border border-emerald-200/70 bg-gradient-to-r from-emerald-50 to-white p-3">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-semibold text-emerald-800">
                                            {{ $transaction->data['amount'] ?? '' }}</p>
                                        <p class="text-xs capitalize text-emerald-700/90">
                                            {{ $transaction->data['name'] ?? '' }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-xs text-emerald-700/90">
                                            {{ $transaction->data['country'] ?? '' }}</p>
                                        <p class="text-xs text-emerald-700/90">{{ $transaction->date ?? '' }}</p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div
                                class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-4 text-center text-sm text-slate-600">
                                No live withdrawals yet.
                            </div>
                        @endforelse
                    </div>
                </div>
            </aside>
        </div>
    </div>
</x-app-layout>
