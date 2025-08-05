<header x-data="{ openSearch: false, openMenu: false, openDropdown: false }" class="sticky top-0 z-50 border-b border-gray-200 bg-white/90 backdrop-blur">
    <div class="mx-auto max-w-7xl px-3 sm:px-4">
        <div class="flex h-16 items-center justify-between gap-3">
            {{-- Brand --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <img src="{{ asset('logo.png') }}" alt="{{ config('app.name') }} logo" class="h-9 w-9 rounded">
                <span class="text-base font-semibold">{{ config('app.name') }}</span>
            </a>

            {{-- Search (desktop) --}}
            <form action="{{ route('search-results') }}" class="hidden md:flex w-full max-w-xl items-center gap-2">
                <label for="nav-search" class="sr-only">Search videos</label>
                <input id="nav-search" name="search" type="search" placeholder="Search high-quality videos…"
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm
                           focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-500">
                <button
                    class="inline-flex items-center rounded-lg bg-gray-900 px-3 py-2 text-sm font-semibold text-white hover:bg-gray-800">
                    <svg class="mr-1 h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m21 21-4.35-4.35M11 19a8 8 0 1 1 0-16 8 8 0 0 1 0 16z" />
                    </svg>
                    Search
                </button>
            </form>

            {{-- Desktop links + dropdown --}}
            <nav class="hidden lg:block">
                <ul class="flex items-center gap-2 text-sm">
                    <li><a href="{{ route('home') }}" class="rounded-lg px-3 py-2 hover:bg-gray-100">Home</a></li>
                    <li class="relative">
                        <button @click="openDropdown = !openDropdown" @keydown.escape="openDropdown=false"
                            class="inline-flex items-center gap-1 rounded-lg px-3 py-2 hover:bg-gray-100">
                            Explore
                            <svg class="h-4 w-4 text-gray-500" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M5.23 7.21 10 11.98l4.77-4.77" />
                            </svg>
                        </button>
                        <div x-show="openDropdown" x-transition x-cloak @click.outside="openDropdown=false"
                            class="absolute right-0 mt-2 w-64 rounded-xl border border-gray-200 bg-white p-2 shadow-lg">
                            <a href="{{ route('dashboard') }}"
                                class="block rounded-lg px-3 py-2 hover:bg-gray-100">Dashboard</a>
                            <a href="{{ route('support.ticket.user.view') }}"
                                class="block rounded-lg px-3 py-2 hover:bg-gray-100">Support</a>
                            <a href="{{ route('transactions') }}"
                                class="block rounded-lg px-3 py-2 hover:bg-gray-100">Transactions</a>
                            <a href="{{ route('team') }}"
                                class="block rounded-lg px-3 py-2 hover:bg-gray-100">Friends</a>
                            <a href="{{ route('withdraw') }}"
                                class="block rounded-lg px-3 py-2 hover:bg-gray-100">Withdraw</a>
                            <a href="{{ route('all-postpaid-marketers') }}"
                                class="block rounded-lg px-3 py-2 hover:bg-gray-100">Postpaid marketers</a>
                            <a href="{{ route('credit-card-withdrawal') }}"
                                class="block rounded-lg px-3 py-2 hover:bg-gray-100">Apply Credit Card Withdrawal</a>
                            <a href="{{ route('home') }}" class="block rounded-lg px-3 py-2 hover:bg-gray-100">Watch
                                Videos</a>
                            <a href="{{ route('sponsored-referrals') }}"
                                class="block rounded-lg px-3 py-2 hover:bg-gray-100">Hire a marketer</a>
                            @auth
                                <a href="{{ route('logout') }}"
                                    class="block rounded-lg px-3 py-2 hover:bg-gray-100">Logout</a>
                            @endauth
                            @guest
                                <a href="{{ route('login') }}"
                                    class="block rounded-lg px-3 py-2 hover:bg-gray-100">Login</a>
                                <a href="{{ route('register') }}"
                                    class="block rounded-lg px-3 py-2 hover:bg-gray-100">Register</a>
                            @endguest
                        </div>
                    </li>
                </ul>
            </nav>

            {{-- Auth (compact) --}}
            <div class="hidden md:flex items-center gap-2">
                @guest
                    <a href="{{ route('register') }}"
                        class="rounded-lg bg-cyan-600 px-3 py-2 text-xs font-semibold text-white hover:bg-cyan-500">Join
                        Now</a>
                    <a href="{{ route('login') }}"
                        class="rounded-lg border border-gray-300 px-3 py-2 text-xs font-semibold hover:bg-gray-100">Log
                        In</a>
                @endguest
                @auth
                    <a href="{{ route('logout') }}"
                        class="rounded-lg border border-red-300 px-3 py-2 text-xs font-semibold text-red-700 hover:bg-red-50">Log
                        Out</a>
                @endauth
            </div>

            {{-- Mobile toggles --}}
            <div class="flex items-center gap-2 lg:hidden">
                <button class="rounded-lg border border-gray-300 p-2" @click="openSearch=!openSearch"
                    aria-label="Open search">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m21 21-4.35-4.35M11 19a8 8 0 1 1 0-16 8 8 0 0 1 0 16z" />
                    </svg>
                </button>
                <button class="rounded-lg border border-gray-300 p-2" @click="openMenu=!openMenu"
                    aria-label="Open menu">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M3 6h18M3 12h18M3 18h18" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile search --}}
        <div x-show="openSearch" x-transition x-cloak class="pb-3 lg:hidden">
            <form action="{{ route('search-results') }}" class="flex items-center gap-2">
                <input name="search" type="search" placeholder="Search videos…"
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm
                              focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-500" />
                <button
                    class="rounded-lg bg-gray-900 px-3 py-2 text-sm font-semibold text-white hover:bg-gray-800">Search</button>
            </form>
        </div>

        {{-- Mobile menu --}}
        <div x-show="openMenu" x-transition x-cloak class="pb-3 lg:hidden">
            <nav class="grid gap-1">
                <a href="{{ route('home') }}" class="rounded-lg px-3 py-2 hover:bg-gray-100">Home</a>
                <a href="{{ route('dashboard') }}" class="rounded-lg px-3 py-2 hover:bg-gray-100">Dashboard</a>
                <a href="{{ route('support.ticket.user.view') }}"
                    class="rounded-lg px-3 py-2 hover:bg-gray-100">Support</a>
                <a href="{{ route('transactions') }}" class="rounded-lg px-3 py-2 hover:bg-gray-100">Transactions</a>
                <a href="{{ route('team') }}" class="rounded-lg px-3 py-2 hover:bg-gray-100">Friends</a>
                <a href="{{ route('withdraw') }}" class="rounded-lg px-3 py-2 hover:bg-gray-100">Withdraw</a>
                <a href="{{ route('all-postpaid-marketers') }}"
                    class="rounded-lg px-3 py-2 hover:bg-gray-100">Postpaid marketers</a>
                <a href="{{ route('credit-card-withdrawal') }}" class="rounded-lg px-3 py-2 hover:bg-gray-100">Apply
                    Credit Card Withdrawal</a>
                <a href="{{ route('sponsored-referrals') }}" class="rounded-lg px-3 py-2 hover:bg-gray-100">Hire a
                    marketer</a>
                @guest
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
