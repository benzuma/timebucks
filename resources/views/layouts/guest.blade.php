<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('Log in')) — {{ config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] {
            display: none !important;
        }

        .bg-grid {
            background-image:
                linear-gradient(to right, rgba(0, 0, 0, 0.04) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(0, 0, 0, 0.04) 1px, transparent 1px);
            background-size: 24px 24px;
        }
    </style>
</head>

<body class="h-full antialiased text-gray-900" x-data="{ audience: 'viewer' }">
    <div class="relative grid min-h-full grid-cols-1 lg:grid-cols-2">
        {{-- Brand / Left Column --}}
        <aside class="relative hidden lg:block">
            <div class="absolute inset-0">
                <div class="h-full w-full bg-gradient-to-br from-cyan-600 via-indigo-600 to-fuchsia-600"></div>
                <div class="bg-grid absolute inset-0 mix-blend-overlay opacity-60"></div>
                <div class="absolute inset-0 bg-gradient-to-br from-white/5 via-transparent to-black/20"></div>
                <div class="pointer-events-none absolute -top-16 -left-16 h-72 w-72 rounded-full bg-white/10 blur-3xl">
                </div>
                <div
                    class="pointer-events-none absolute bottom-10 right-10 h-80 w-80 rounded-full bg-black/20 blur-3xl">
                </div>
            </div>

            <div class="relative flex h-full items-center">
                <div class="mx-auto w-full max-w-xl px-10 py-16 text-white">
                    <div class="mb-8 flex items-center gap-3">
                        <img src="{{ asset('logo.png') }}" alt="{{ config('app.name') }}" class="h-10 w-10 rounded">
                        <span class="text-xl font-semibold">{{ config('app.name') }}</span>
                    </div>

                    <div class="mb-6 inline-flex rounded-lg bg-white/10 p-1 ring-1 ring-white/20">
                        <button class="w-1/2 rounded-md px-4 py-2 text-sm font-medium transition"
                            :class="audience === 'viewer' ? 'bg-white/20' : 'text-white/70'"
                            @click="audience = 'viewer'">
                            Viewers
                        </button>
                        <button class="w-1/2 rounded-md px-4 py-2 text-sm font-medium transition"
                            :class="audience === 'creator' ? 'bg-white/20' : 'text-white/70'"
                            @click="audience = 'creator'">
                            Creators
                        </button>
                    </div>

                    {{-- Viewer Copy --}}
                    <template x-if="audience === 'viewer'">
                        <div>
                            <h1 class="text-4xl font-semibold leading-tight">Earn while you watch</h1>
                            <p class="mt-4 text-white/90">
                                Get paid <b>$0.75 USD per minute</b> for watching curated YouTube videos on
                                {{ config('app.name') }}.
                                Withdraw securely and track your progress in real time.
                            </p>
                            <ul class="mt-8 space-y-4 text-white/95">
                                <li class="flex items-start gap-3">
                                    <x-icon-check class="mt-1 h-5 w-5 text-white" />
                                    <div>
                                        <div class="font-medium">Simple earnings</div>
                                        <div class="text-white/80 text-sm">$0.75/min with transparent balances and
                                            history.</div>
                                    </div>
                                </li>
                                <li class="flex items-start gap-3">
                                    <x-icon-check class="mt-1 h-5 w-5 text-white" />
                                    <div>
                                        <div class="font-medium">Curated, safe sessions</div>
                                        <div class="text-white/80 text-sm">No installs. Start and pause anytime.</div>
                                    </div>
                                </li>
                                <li class="flex items-start gap-3">
                                    <x-icon-check class="mt-1 h-5 w-5 text-white" />
                                    <div>
                                        <div class="font-medium">Fast withdrawals</div>
                                        <div class="text-white/80 text-sm">Multiple payout options as you reach
                                            thresholds.</div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </template>

                    {{-- Creator Copy --}}
                    <template x-if="audience === 'creator'">
                        <div>
                            <h1 class="text-4xl font-semibold leading-tight">Boost your YouTube views</h1>
                            <p class="mt-4 text-white/90">
                                Launch targeted viewing sessions from a vetted audience. Build watch time, improve
                                retention,
                                and grow discoverability.
                            </p>
                            <ul class="mt-8 space-y-4 text-white/95">
                                <li class="flex items-start gap-3">
                                    <x-icon-check class="mt-1 h-5 w-5 text-white" />
                                    <div>
                                        <div class="font-medium">Real viewers</div>
                                        <div class="text-white/80 text-sm">Human sessions, device diversity, natural
                                            pacing.</div>
                                    </div>
                                </li>
                                <li class="flex items-start gap-3">
                                    <x-icon-check class="mt-1 h-5 w-5 text-white" />
                                    <div>
                                        <div class="font-medium">Playlist-based campaigns</div>
                                        <div class="text-white/80 text-sm">Session length & targeting controls you
                                            configure.</div>
                                    </div>
                                </li>
                                <li class="flex items-start gap-3">
                                    <x-icon-check class="mt-1 h-5 w-5 text-white" />
                                    <div>
                                        <div class="font-medium">Clear reporting</div>
                                        <div class="text-white/80 text-sm">Live dashboards, spend caps, and safety
                                            filters.</div>
                                    </div>
                                </li>
                            </ul>

                            <div class="mt-10 text-white/85 text-sm">
                                <a href="{{ route('sponsored-referrals') }}"
                                    class="inline-flex items-center gap-2 rounded-lg bg-white/15 px-3 py-2 ring-1 ring-white/25 hover:bg-white/20">
                                    Set up a campaign
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                                            d="M13 7l5 5-5 5M6 12h12" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </template>

                    <div class="mt-10 text-white/80 text-sm">
                        New here?
                        <a href="{{ route('register') }}" class="font-semibold text-white hover:underline">
                            Create an account
                        </a>
                    </div>
                </div>
            </div>
        </aside>

        {{-- Form / Right Column --}}
        <main class="relative flex items-center">
            <div class="absolute inset-0 bg-gradient-to-b from-white to-gray-50 lg:bg-none"></div>

            <div class="relative mx-auto w-full max-w-md px-6 py-12">
                @if (session('status'))
                    <div
                        class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                        {{ __('Please fix the errors below and try again.') }}
                    </div>
                @endif

                <div class="rounded-2xl bg-white/80 backdrop-blur ring-1 ring-gray-200/80 shadow-lg">
                    <div class="px-6 py-7 sm:px-8 sm:py-9">
                        {{ $slot }}
                    </div>
                </div>

                <p class="mt-8 text-center text-[11px] leading-relaxed text-gray-500">
                    By continuing, you agree to our Terms and acknowledge our Privacy Policy. Earnings for viewers are
                    calculated at <strong>$0.75 USD per minute</strong> of active watch time within eligible sessions.
                    Campaign features for creators are subject to platform policies.
                </p>
                <p class="mt-3 text-center text-xs text-gray-400">&copy; {{ now()->year }} {{ config('app.name') }}.
                </p>
            </div>
        </main>
    </div>
</body>

</html>
