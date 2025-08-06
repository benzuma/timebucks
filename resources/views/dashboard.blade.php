<x-app-layout>
    {{-- Alpine Store (left intact, with a small tweak to avoid auto-opening both modals) --}}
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
        $teamWatchMinutes = (int) data_get($data, 'team_watch_minutes', 0); // fallback if not provided

        $targets = [
            'watch' => 500,
            'invites' => 20,
            'team' => 2000,
        ];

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
        {{-- Hero / Summary (light version for bg-slate-50 layouts) --}}
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-8">
            <div class="rounded-2xl bg-white ring-1 ring-slate-200">
                <div class="p-6 sm:p-8">
                    <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <h1 class="text-2xl font-semibold text-slate-900">
                                Welcome back{{ $user?->name ? ', ' . $user->name : '' }} 👋
                            </h1>
                            <p class="mt-1 text-sm text-slate-600">
                                Your earnings, progress, and recent activity at a glance.
                            </p>

                            @if (!$eligible)
                                <div class="mt-4 text-xs">
                                    <span
                                        class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-1 font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                        Complete the 1st withdrawal requirements below
                                    </span>
                                </div>
                            @else
                                <div class="mt-4 text-xs">
                                    <span
                                        class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-1 font-medium text-emerald-800 ring-1 ring-inset ring-emerald-700/20">
                                        You’re eligible to withdraw
                                    </span>
                                </div>
                            @endif
                        </div>

                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 lg:w-[52%]">
                            <a href="{{ route('home') }}"
                                class="group rounded-xl bg-white p-3 text-sm ring-1 ring-slate-200 hover:bg-slate-50 transition">
                                <div class="font-semibold text-slate-900">Watch Videos</div>
                                <div class="text-slate-500">Earn by watching</div>
                            </a>
                            <a href="{{ route('team') }}"
                                class="group rounded-xl bg-white p-3 text-sm ring-1 ring-slate-200 hover:bg-slate-50 transition">
                                <div class="font-semibold text-slate-900">Friends</div>
                                <div class="text-slate-500">Manage invites</div>
                            </a>
                            <a href="{{ route('sponsored-referrals') }}"
                                class="group rounded-xl bg-white p-3 text-sm ring-1 ring-cyan-200 hover:bg-cyan-50 transition">
                                <div class="font-semibold text-slate-900">Hire Marketer</div>
                                <div class="text-slate-500">Get referrals</div>
                            </a>
                            <a href="{{ route('withdraw') }}"
                                class="group rounded-xl bg-white p-3 text-sm ring-1 ring-slate-200 hover:bg-slate-50 transition">
                                <div class="font-semibold text-slate-900">Withdraw</div>
                                <div class="text-slate-500">Payouts</div>
                            </a>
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

        {{-- Main Grid --}}
        <div class="mx-auto mt-8 max-w-7xl px-4 sm:px-6 lg:px-8 grid grid-cols-1 gap-6 lg:grid-cols-3">
            {{-- Column: Main content --}}
            <div class="space-y-6 lg:col-span-2">
                {{-- KPI Cards --}}
                <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Profit Value</p>
                        <p class="mt-2 text-2xl font-semibold text-slate-900">${{ number_format($balance, 2) }}</p>
                        <p class="text-xs text-slate-500">{{ number_format($balanceLocal, 2) }} {{ $currency }}</p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Watch Time</p>
                        <p class="mt-2 text-2xl font-semibold text-slate-900">{{ number_format($watchMinutes) }}<span
                                class="text-sm font-medium text-slate-500"> mins</span></p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Total Invites</p>
                        <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $invites }}</p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Referral Earnings</p>
                        <p class="mt-2 text-2xl font-semibold text-slate-900">$
                            {{ number_format($data['totalReferralEarnings'] ?? 0, 2) }}</p>
                    </div>
                </section>

                {{-- Eligibility Progress --}}
                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <h2 class="text-base font-semibold text-slate-900">First Withdrawal Requirements</h2>
                        @if ($eligible)
                            <span class="text-xs font-medium text-emerald-600">All requirements met</span>
                        @else
                            <span class="text-xs text-slate-500">Complete the steps below</span>
                        @endif
                    </div>

                    <div class="mt-4 space-y-4">
                        {{-- Watch minutes --}}
                        <div>
                            <div class="mb-1 flex items-center justify-between text-sm">
                                <span class="font-medium text-slate-700">Watch Videos</span>
                                <span class="text-slate-500">{{ $watchMinutes }} / {{ $targets['watch'] }} mins</span>
                            </div>
                            <div class="h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full bg-emerald-500" style="width: {{ $pWatch }}%">
                                </div>
                            </div>
                        </div>
                        {{-- Invites --}}
                        <div>
                            <div class="mb-1 flex items-center justify-between text-sm">
                                <span class="font-medium text-slate-700">Invite Friends</span>
                                <span class="text-slate-500">{{ $invites }} / {{ $targets['invites'] }}</span>
                            </div>
                            <div class="h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full bg-cyan-500" style="width: {{ $pInvites }}%"></div>
                            </div>
                        </div>
                        {{-- Team watch --}}
                        <div>
                            <div class="mb-1 flex items-center justify-between text-sm">
                                <span class="font-medium text-slate-700">Team Watch Time</span>
                                <span class="text-slate-500">{{ $teamWatchMinutes }} / {{ $targets['team'] }}
                                    mins</span>
                            </div>
                            <div class="h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full bg-indigo-500" style="width: {{ $pTeam }}%">
                                </div>
                            </div>
                        </div>
                    </div>

                    @if (!$eligible)
                        <div class="mt-4 flex flex-wrap gap-2">
                            <a href="{{ route('home') }}"
                                class="inline-flex items-center rounded-lg bg-emerald-600 px-3 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Watch
                                paid videos</a>
                            <a href="{{ route('team') }}"
                                class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Invite
                                friends</a>
                            <a href="{{ route('sponsored-referrals') }}"
                                class="inline-flex items-center rounded-lg border border-cyan-500/40 bg-cyan-50 px-3 py-2 text-sm font-semibold text-cyan-700 hover:bg-cyan-100">Hire
                                marketer</a>
                        </div>
                    @endif
                </section>

                {{-- Earnings Pace --}}
                <section class="grid gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Estimated Monthly</p>
                        <p class="mt-1 text-2xl font-semibold text-slate-900">$ {{ number_format($monthly, 2) }}</p>
                        <p class="text-xs text-slate-500">Based on your average so far.</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Estimated Daily</p>
                        <p class="mt-1 text-2xl font-semibold text-slate-900">$ {{ number_format($daily, 2) }}</p>
                        <p class="text-xs text-slate-500">Lasting average since join date.</p>
                    </div>
                </section>

                {{-- Recent Transactions --}}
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
                                            <td class="px-4 py-3 text-sm">{{ $transaction->status_text }}</td>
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
                                            <p class="text-xs text-slate-500">{{ $transaction->status_text }}</p>
                                            <p class="text-xs text-slate-500">{{ $transaction->date }}</p>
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
                                    class="inline-flex items-center rounded-lg bg-emerald-600 px-3 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Watch
                                    videos</a>
                                <a href="{{ route('team') }}"
                                    class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Invite
                                    friends</a>
                            </div>
                        </div>
                    @endif
                </section>
            </div>

            {{-- Column: Sidebar --}}
            <aside class="space-y-6">
                {{-- Referral / Quick share --}}
                <div x-data="{
                    link: @js(optional(auth()->user()->referral)->link),
                    copied: false,
                    async copy() {
                        try {
                            if (navigator.clipboard?.writeText) {
                                await navigator.clipboard.writeText(this.link);
                            } else {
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
                                class="rounded-lg bg-slate-900 px-3 py-2 text-sm font-semibold text-white hover:bg-black"
                                x-text="copied ? 'Copied' : 'Copy'"></button>
                        </div>
                    </div>

                    <div class="mt-3 flex flex-wrap gap-2">
                        <a href="{{ route('team') }}"
                            class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">Manage
                            referrals</a>
                        <a href="{{ route('sponsored-referrals') }}"
                            class="inline-flex items-center rounded-lg border border-cyan-500/40 bg-cyan-50 px-3 py-2 text-xs font-semibold text-cyan-700 hover:bg-cyan-100">Hire
                            marketer</a>
                    </div>
                </div>

                {{-- Quick Actions --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h3 class="text-base font-semibold text-slate-900">Quick Actions</h3>
                    <ul class="mt-3 space-y-2 text-sm">
                        <li><a class="group flex justify-between rounded-lg border border-slate-200 px-3 py-2 hover:bg-slate-50"
                                href="{{ route('home') }}"><span>Watch paid videos</span><span
                                    class="text-slate-400 group-hover:text-slate-600">→</span></a></li>
                        <li><a class="group flex justify-between rounded-lg border border-slate-200 px-3 py-2 hover:bg-slate-50"
                                href="{{ route('withdraw') }}"><span>Withdraw earnings</span><span
                                    class="text-slate-400 group-hover:text-slate-600">→</span></a></li>
                        <li><a class="group flex justify-between rounded-lg border border-slate-200 px-3 py-2 hover:bg-slate-50"
                                href="{{ route('credit-card-withdrawal') }}"><span>Credit card withdraw</span><span
                                    class="text-slate-400 group-hover:text-slate-600">→</span></a></li>
                        <li><a class="group flex justify-between rounded-lg border border-slate-200 px-3 py-2 hover:bg-slate-50"
                                href="{{ config('app.telegram-channel') }}"><span>Join Telegram updates</span><span
                                    class="text-slate-400 group-hover:text-slate-600">→</span></a></li>
                    </ul>
                </div>

                {{-- Live Withdrawals --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h3 class="text-base font-semibold text-slate-900">Live Withdrawals</h3>
                    <div class="mt-3 space-y-3">
                        @forelse ($recentTransactions as $transaction)
                            <div class="rounded-xl border border-emerald-500/30 bg-emerald-50 p-3">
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
