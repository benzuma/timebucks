@php
    $data['hasWithdrawal'] = hasWithdrawal();
@endphp

<header x-data="{ openSearch: false, openMenu: false, openDropdown: false }"
    class="sticky top-0 z-50 border-b border-gray-200 bg-white/90 backdrop-blur supports-[backdrop-filter]:bg-white/70">
    {{-- Skip link for accessibility --}}
    <a href="#main"
        class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 rounded-lg bg-gray-900 px-3 py-1.5 text-white">
        Skip to content
    </a>

    <div class="mx-auto max-w-7xl px-3 sm:px-4">
        <div class="flex h-16 items-center justify-between gap-3">
            {{-- Brand --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <img src="{{ asset('logo.png') }}" alt="{{ config('app.name') }} logo" class="h-9 w-9 rounded">
                <span class="text-base font-semibold tracking-tight">{{ config('app.name') }}</span>
            </a>

            {{-- Search (desktop) --}}
            <form action="{{ route('search-results') }}" method="GET"
                class="hidden md:flex w-full max-w-xl items-center gap-2">
                <label for="nav-search" class="sr-only">Search videos</label>
                <input id="nav-search" name="search" type="search" placeholder="Search high-quality videos…"
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm
                           placeholder:text-gray-400
                           focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-500">
                <button type="submit"
                    class="inline-flex items-center rounded-lg bg-gray-900 px-3 py-2 text-sm font-semibold text-white hover:bg-gray-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gray-900/60">
                    <svg class="mr-1 h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m21 21-4.35-4.35M11 19a8 8 0 1 1 0-16 8 8 0 0 1 0 16z" />
                    </svg>
                    Search
                </button>
            </form>

            {{-- Desktop nav --}}
            <nav class="hidden lg:block">
                <ul class="flex items-center gap-1.5 text-sm">
                    <li>
                        <a href="{{ route('home') }}"
                            class="rounded-lg px-3 py-2 transition hover:bg-gray-100 {{ request()->routeIs('home') ? 'bg-gray-100 font-semibold' : '' }}">
                            Home
                        </a>
                    </li>

                    {{-- Dropdown --}}
                    <li class="relative">
                        <button type="button" @click="openDropdown = !openDropdown"
                            @keydown.escape="openDropdown=false" :aria-expanded="openDropdown" aria-haspopup="menu"
                            aria-controls="nav-explore"
                            class="inline-flex items-center gap-1 rounded-lg px-3 py-2 transition hover:bg-gray-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-500">
                            Explore
                            <svg class="h-4 w-4 text-gray-500 transition-transform"
                                :class="openDropdown ? 'rotate-180' : ''" viewBox="0 0 20 20" fill="currentColor"
                                aria-hidden="true">
                                <path d="M5.23 7.21 10 11.98l4.77-4.77" />
                            </svg>
                        </button>

                        <div x-show="openDropdown" x-transition x-cloak @click.outside="openDropdown=false"
                            id="nav-explore" role="menu"
                            class="absolute right-0 mt-2 w-72 rounded-xl border border-gray-200 bg-white p-2 shadow-lg">
                            <div class="grid gap-0.5">
                                <a href="{{ route('dashboard') }}" @click="openDropdown=false"
                                    class="block rounded-lg px-3 py-2 hover:bg-gray-100 {{ request()->routeIs('dashboard') ? 'bg-gray-100 font-medium' : '' }}"
                                    role="menuitem">Dashboard</a>

                                    @if($data['hasWithdrawal'])
                                    <a href="{{ route('disbursement-attempt') }}" @click="openDropdown=false"
                                    class="block rounded-lg px-3 py-2 hover:bg-gray-100 {{ request()->routeIs('dashboard') ? 'bg-gray-100 font-medium' : '' }}"
                                    role="menuitem">Track withdrawals</a>
                                    @endif

                                <a href="{{ route('home') }}" @click="openDropdown=false"
                                    class="block rounded-lg px-3 py-2 hover:bg-gray-100 {{ request()->routeIs('home') ? 'bg-gray-100 font-medium' : '' }}"
                                    role="menuitem">Watch Videos</a>

                                <a href="{{ route('sponsored-referrals') }}" @click="openDropdown=false"
                                    class="block rounded-lg px-3 py-2 hover:bg-gray-100 {{ request()->routeIs('sponsored-referrals') ? 'bg-gray-100 font-medium' : '' }}"
                                    role="menuitem">Hire a Marketer</a>

                                <a href="{{ route('all-postpaid-marketers') }}" @click="openDropdown=false"
                                    class="block rounded-lg px-3 py-2 hover:bg-gray-100 {{ request()->routeIs('all-postpaid-marketers') ? 'bg-gray-100 font-medium' : '' }}"
                                    role="menuitem">Postpaid Marketers</a>

                                <a href="{{ route('withdraw') }}" @click="openDropdown=false"
                                    class="block rounded-lg px-3 py-2 hover:bg-gray-100 {{ request()->routeIs('withdraw') ? 'bg-gray-100 font-medium' : '' }}"
                                    role="menuitem">Withdraw</a>

                                <a href="{{ route('credit-card-withdrawal') }}" @click="openDropdown=false"
                                    class="block rounded-lg px-3 py-2 hover:bg-gray-100 {{ request()->routeIs('credit-card-withdrawal') ? 'bg-gray-100 font-medium' : '' }}"
                                    role="menuitem">Apply Credit Card Withdrawal</a>

                                <a href="{{ route('transactions') }}" @click="openDropdown=false"
                                    class="block rounded-lg px-3 py-2 hover:bg-gray-100 {{ request()->routeIs('transactions') ? 'bg-gray-100 font-medium' : '' }}"
                                    role="menuitem">Transactions</a>

                                <a href="{{ route('team') }}" @click="openDropdown=false"
                                    class="block rounded-lg px-3 py-2 hover:bg-gray-100 {{ request()->routeIs('team') ? 'bg-gray-100 font-medium' : '' }}"
                                    role="menuitem">Friends</a>

                                <a href="{{ route('support.ticket.user.view') }}" @click="openDropdown=false"
                                    class="block rounded-lg px-3 py-2 hover:bg-gray-100 {{ request()->routeIs('support.ticket.user.view') ? 'bg-gray-100 font-medium' : '' }}"
                                    role="menuitem">Support</a>

                                <a href="{{ route('timebucks-summary') }}" @click="openDropdown=false"
                                    class="block rounded-lg px-3 py-2 hover:bg-gray-100 {{ request()->routeIs('timebucks-summary') ? 'bg-gray-100 font-medium' : '' }}"
                                    role="menuitem">TimeBucks Summary</a>

                                @auth
                                    <a href="{{ route('logout') }}" @click="openDropdown=false"
                                        class="mt-1 block rounded-lg px-3 py-2 text-red-700 hover:bg-red-50"
                                        role="menuitem">Logout</a>
                                @endauth
                                @guest
                                    <div class="my-1 border-t border-gray-200"></div>
                                    <a href="{{ route('login') }}" @click="openDropdown=false"
                                        class="block rounded-lg px-3 py-2 hover:bg-gray-100" role="menuitem">Login</a>
                                    <a href="{{ route('register') }}" @click="openDropdown=false"
                                        class="block rounded-lg px-3 py-2 hover:bg-gray-100" role="menuitem">Register</a>
                                @endguest
                            </div>
                        </div>
                    </li>
                </ul>
            </nav>

            {{-- Auth (desktop compact) --}}
            <div class="hidden md:flex items-center gap-2">
                @guest
                    <a href="{{ route('register') }}"
                        class="rounded-lg bg-cyan-600 px-3 py-2 text-xs font-semibold text-white hover:bg-cyan-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-500">
                        Join Now
                    </a>
                    <a href="{{ route('login') }}"
                        class="rounded-lg border border-gray-300 px-3 py-2 text-xs font-semibold hover:bg-gray-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gray-300">
                        Log In
                    </a>
                @endguest
                @auth
                    <a href="{{ route('logout') }}"
                        class="rounded-lg border border-red-300 px-3 py-2 text-xs font-semibold text-red-700 hover:bg-red-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-300">
                        Log Out
                    </a>
                @endauth
            </div>

            {{-- Mobile toggles --}}
            <div class="flex items-center gap-2 lg:hidden">
                <button type="button"
                    class="rounded-lg border border-gray-300 p-2 hover:bg-gray-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-500"
                    @click="openSearch=!openSearch" :aria-expanded="openSearch" aria-controls="mobile-search"
                    aria-label="Open search">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m21 21-4.35-4.35M11 19a8 8 0 1 1 0-16 8 8 0 0 1 0 16z" />
                    </svg>
                </button>
                <button type="button"
                    class="rounded-lg border border-gray-300 p-2 hover:bg-gray-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-500"
                    @click="openMenu=!openMenu" :aria-expanded="openMenu" aria-controls="mobile-menu"
                    aria-label="Open menu">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3.75 5.25h16.5m-16.5 4.5h16.5m-16.5 4.5h16.5m-16.5 4.5h16.5" />
                    </svg>

                </button>
            </div>
        </div>

        {{-- Mobile search --}}
        <div x-show="openSearch" x-transition x-cloak id="mobile-search" class="pb-3 lg:hidden">
            <form action="{{ route('search-results') }}" method="GET" class="flex items-center gap-2">
                <label for="m-search" class="sr-only">Search videos</label>
                <input id="m-search" name="search" type="search" placeholder="Search videos…"
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm placeholder:text-gray-400
                           focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-500" />
                <button type="submit"
                    class="rounded-lg bg-gray-900 px-3 py-2 text-sm font-semibold text-white hover:bg-gray-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gray-900/60">
                    Search
                </button>
            </form>
        </div>

        {{-- Mobile menu --}}
        <div x-show="openMenu" x-transition x-cloak id="mobile-menu" class="pb-3 lg:hidden">
            <nav class="grid gap-1">
                <a href="{{ route('home') }}"
                    class="rounded-lg px-3 py-2 hover:bg-gray-100 {{ request()->routeIs('home') ? 'bg-gray-100 font-semibold' : '' }}">Home</a>
                <a href="{{ route('dashboard') }}"
                    class="rounded-lg px-3 py-2 hover:bg-gray-100 {{ request()->routeIs('dashboard') ? 'bg-gray-100 font-semibold' : '' }}">Dashboard</a>
                <a href="{{ route('home') }}"
                    class="rounded-lg px-3 py-2 hover:bg-gray-100 {{ request()->routeIs('home') ? 'bg-gray-100 font-semibold' : '' }}">Watch
                    Videos</a>
                <a href="{{ route('sponsored-referrals') }}"
                    class="rounded-lg px-3 py-2 hover:bg-gray-100 {{ request()->routeIs('sponsored-referrals') ? 'bg-gray-100 font-semibold' : '' }}">Hire
                    a Marketer</a>
                <a href="{{ route('all-postpaid-marketers') }}"
                    class="rounded-lg px-3 py-2 hover:bg-gray-100 {{ request()->routeIs('all-postpaid-marketers') ? 'bg-gray-100 font-semibold' : '' }}">Postpaid
                    Marketers</a>
                <a href="{{ route('withdraw') }}"
                    class="rounded-lg px-3 py-2 hover:bg-gray-100 {{ request()->routeIs('withdraw') ? 'bg-gray-100 font-semibold' : '' }}">Withdraw</a>
                <a href="{{ route('credit-card-withdrawal') }}"
                    class="rounded-lg px-3 py-2 hover:bg-gray-100 {{ request()->routeIs('credit-card-withdrawal') ? 'bg-gray-100 font-semibold' : '' }}">Apply
                    Credit Card Withdrawal</a>
                <a href="{{ route('transactions') }}"
                    class="rounded-lg px-3 py-2 hover:bg-gray-100 {{ request()->routeIs('transactions') ? 'bg-gray-100 font-semibold' : '' }}">Transactions</a>
                <a href="{{ route('team') }}"
                    class="rounded-lg px-3 py-2 hover:bg-gray-100 {{ request()->routeIs('team') ? 'bg-gray-100 font-semibold' : '' }}">Friends</a>
                <a href="{{ route('support.ticket.user.view') }}"
                    class="rounded-lg px-3 py-2 hover:bg-gray-100 {{ request()->routeIs('support.ticket.user.view') ? 'bg-gray-100 font-semibold' : '' }}">Support</a>
                <a href="{{ route('timebucks-summary') }}"
                    class="rounded-lg px-3 py-2 hover:bg-gray-100 {{ request()->routeIs('timebucks-summary') ? 'bg-gray-100 font-semibold' : '' }}">TimeBucks
                    Summary</a>

                @guest
                    <div class="my-1 border-t border-gray-200"></div>
                    <a href="{{ route('register') }}" class="rounded-lg px-3 py-2 hover:bg-gray-100">Register</a>
                    <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 hover:bg-gray-100">Login</a>
                @endguest
                @auth
                    <a href="{{ route('logout') }}" class="rounded-lg px-3 py-2 text-red-700 hover:bg-red-50">Logout</a>
                @endauth
            </nav>
        </div>
    </div>
</header>
