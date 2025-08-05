@component('layouts.app')
    @php
        $joined = $data['referrees']->count();
        $totalWatchSeconds = $data['referrees']->sum('user.account.watch_time'); // seconds
        $ratePerMinute = 0.75; // $/minute
        $referralShare = 0.3; // 30% of watcher earnings
        $totalEarnings = ($totalWatchSeconds / 60) * $ratePerMinute * $referralShare;
    @endphp

    <div x-data="{
        copied: false,
        copy(txt) { navigator.clipboard.writeText(txt).then(() => { this.copied = true;
                setTimeout(() => this.copied = false, 1500) }) }
    }" class="px-3 sm:px-4 pt-0 pb-12 w-full max-w-5xl mx-auto text-gray-900">
        <!-- Header -->
        <header class="space-y-2">
            <h1 class="text-2xl font-bold tracking-tight">Refer &amp; Earn</h1>
            <p class="text-sm text-gray-600">
                Invite new customers to {{ config('app.name') }}. Your friends receive <span class="font-medium">20%
                    off</span> their first order,
                and you earn <span class="font-medium">20% of their first purchase</span> as a reward.
                <a href="{{ route('home') }}" class="text-indigo-600 hover:text-indigo-500 font-medium">Learn more</a>
            </p>
        </header>

        <!-- Share link -->
        <section class="mt-6">
            <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                <h2 class="text-sm font-semibold text-gray-900">Share your unique link</h2>
                <div class="mt-3 flex items-stretch gap-2">
                    <input type="text" readonly value="{{ auth()->user()->referral->link ?? url('/') }}"
                        class="w-full rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500" />
                    <button type="button" @click="copy(`{{ auth()->user()->referral->link ?? url('/') }}`)"
                        class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <span x-show="!copied">Copy</span>
                        <span x-show="copied" class="inline-flex items-center gap-1">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z" />
                            </svg>
                            Copied
                        </span>
                    </button>
                </div>
                <p class="mt-2 text-xs text-gray-500">Share this link anywhere—social, email, or direct message—to get
                    credit for referrals.</p>
            </div>
        </section>

        <!-- Referees list -->
        <section class="mt-8 space-y-4">
            @forelse ($data['referrees'] as $item)
                <article class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <h3 class="text-sm font-semibold text-gray-900 truncate">
                                    {{ optional($item->user)->name ?? 'User' }}
                                </h3>
                                @if (optional(optional($item->user)->country)->name)
                                    <span
                                        class="rounded-full bg-gray-100 px-2 py-0.5 text-[11px] font-medium text-gray-700">
                                        {{ optional(optional($item->user)->country)->name }}
                                    </span>
                                @endif
                            </div>

                            <dl class="mt-2 grid grid-cols-2 gap-x-6 gap-y-1 text-sm">
                                <div class="col-span-1">
                                    <dt class="text-gray-500">Watch time</dt>
                                    <dd class="font-medium text-gray-900">
                                        {{ number_format((optional(optional($item->user)->account)->watch_time ?? 0) / 60) }}
                                        minutes
                                    </dd>
                                </div>
                                <div class="col-span-1">
                                    <dt class="text-gray-500">Referral link used</dt>
                                    <dd class="font-medium text-gray-900 truncate">
                                        {{ str($item->link ?? (auth()->user()->referral->link ?? url('/')))->limit(36) }}
                                    </dd>
                                </div>
                            </dl>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-xl border border-dashed border-gray-300 bg-white p-6 text-center text-sm text-gray-500">
                    No referrals yet — share your link to start earning.
                </div>
            @endforelse
        </section>

        <!-- Summary -->
        <section class="mt-10">
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                    <p class="text-xs font-medium text-gray-500">Total Referrals Joined</p>
                    <p class="mt-1 text-2xl font-bold text-gray-900">{{ $joined }}</p>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                    <p class="text-xs font-medium text-gray-500">Total Referral Earnings</p>
                    <p class="mt-1 text-2xl font-bold text-gray-900">
                        ${{ number_format($totalEarnings, 2) }}
                    </p>
                    <p class="mt-1 text-xs text-gray-500">Calculated at $0.75 per minute × 30% referral share.</p>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                    <p class="text-xs font-medium text-gray-500">Total Referral Watch Time</p>
                    <p class="mt-1 text-2xl font-bold text-gray-900">
                        {{ number_format($totalWatchSeconds / 60) }} minutes
                    </p>
                </div>
            </div>
        </section>
    </div>
@endcomponent
