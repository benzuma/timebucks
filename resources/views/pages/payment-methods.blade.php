@component('layouts.app')
    <div class="pt-20 pb-16">
        <section class="mx-auto max-w-5xl px-4 text-gray-900">
            {{-- Header --}}
            <header class="text-center">
                <h1 class="text-2xl font-bold tracking-tight">Select Your Preferred Payment Method</h1>
                <p class="mx-auto mt-2 max-w-2xl text-sm leading-6 text-gray-600">
                    Choose the option that’s most accessible for you. All methods are vetted for reliable, secure
                    settlement.
                </p>

                {{-- Context / Amount --}}
                @isset($data['amount'])
                    <div
                        class="mt-4 inline-flex items-center gap-2 rounded-full bg-gray-50 px-3 py-1 text-sm ring-1 ring-gray-200">
                        <span class="font-medium text-gray-700">Amount</span>
                        <span class="font-semibold text-gray-900">${{ number_format($data['amount'], 2) }}</span>
                    </div>
                @endisset
            </header>

            {{-- Options --}}
            <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                {{-- Crypto --}}
                <a href="{{ route('crypto-payments', ['amount' => $data['amount'], 'type' => $data['type']]) }}"
                    class="group flex flex-col rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-200 transition hover:-translate-y-0.5 hover:shadow-md hover:ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-400/70"
                    aria-label="Pay with cryptocurrency (USDT, ETH, BTC)">
                    <div class="flex items-start gap-3">
                        <div class="rounded-xl bg-fuchsia-50 p-2.5 ring-1 ring-inset ring-fuchsia-100">
                            {{-- crypto icon --}}
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-fuchsia-600" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="12" r="9" />
                                <path d="M12 7v10M8 9h6.5a2.5 2.5 0 0 1 0 5H9" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-semibold text-gray-900">Cryptocurrency</h2>
                            <p class="mt-1 text-sm leading-6 text-gray-600">
                                Settle using popular digital assets via wallets such as Binance, OKX, and Trust Wallet.
                            </p>
                        </div>
                    </div>
                    <ul class="mt-4 space-y-1 text-sm text-gray-700">
                        <li class="flex items-start gap-2">
                            <span class="mt-1.5 h-1.5 w-1.5 rounded-full bg-fuchsia-500"></span>
                            <span>Supported coins: <span class="font-medium">USDT, ETH, BTC</span></span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="mt-1.5 h-1.5 w-1.5 rounded-full bg-fuchsia-500"></span>
                            <span>Fast, global settlement with on-chain transparency</span>
                        </li>
                    </ul>
                    <div class="mt-5 inline-flex items-center gap-1 text-sm font-semibold text-fuchsia-700">
                        Continue with Crypto
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition group-hover:translate-x-0.5"
                            viewBox="0 0 24 24" fill="currentColor">
                            <path d="M13.5 4.5 21 12l-7.5 7.5-1.06-1.06L18.88 12l-6.44-6.44 1.06-1.06Z" />
                        </svg>
                    </div>
                </a>

                {{-- Fiat --}}
                <a href="{{ route('fiat-payment-methods', ['amount' => $data['amount'], 'type' => $data['type']]) }}"
                    class="group flex flex-col rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-200 transition hover:-translate-y-0.5 hover:shadow-md hover:ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-400/70"
                    aria-label="Pay with fiat currency (cards, Apple Pay, Google Pay)">
                    <div class="flex items-start gap-3">
                        <div class="rounded-xl bg-amber-50 p-2.5 ring-1 ring-inset ring-amber-100">
                            {{-- card icon --}}
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-amber-600" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.8">
                                <rect x="3" y="5" width="18" height="14" rx="2" />
                                <path d="M3 10h18" stroke-linecap="round" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-semibold text-gray-900">Fiat Currency</h2>
                            <p class="mt-1 text-sm leading-6 text-gray-600">
                                Pay in your local currency (e.g., USD, EUR,
                                {{ auth()->user()->country->currency ?? 'GBP' }}) using trusted rails.
                            </p>
                        </div>
                    </div>
                    <ul class="mt-4 space-y-1 text-sm text-gray-700">
                        <li class="flex items-start gap-2">
                            <span class="mt-1.5 h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                            <span>Accepted methods: <span class="font-medium">Credit/Debit Cards, Apple&nbsp;Pay,
                                    Google&nbsp;Pay</span></span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="mt-1.5 h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                            <span>Convenient checkout with bank-grade security</span>
                        </li>
                    </ul>
                    <div class="mt-5 inline-flex items-center gap-1 text-sm font-semibold text-amber-700">
                        Continue with Fiat
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition group-hover:translate-x-0.5"
                            viewBox="0 0 24 24" fill="currentColor">
                            <path d="M13.5 4.5 21 12l-7.5 7.5-1.06-1.06L18.88 12l-6.44-6.44 1.06-1.06Z" />
                        </svg>
                    </div>
                </a>

                {{-- Capitec --}}

                @if (auth()->user()->country->name === 'South Africa')
                    <a href="{{ route('capitec-payment', ['amount' => $data['amount'], 'type' => $data['type']]) }}"
                        class="group flex flex-col rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-200 transition hover:-translate-y-0.5 hover:shadow-md hover:ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-400/70"
                        aria-label="Pay with Capitec Send Cash">
                        <div class="flex items-start gap-3">
                            <div class="rounded-xl bg-red-50 p-2.5 ring-1 ring-inset ring-red-100">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-600" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M3 10 12 4l9 6" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M5 10v9h14v-9M9 14h6" stroke-linecap="round" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-base font-semibold text-gray-900">Capitec Send Cash</h2>
                                <p class="mt-1 text-sm leading-6 text-gray-600">
                                    Pay securely from your Capitec app, Internet Banking, or mobile banking.
                                </p>
                            </div>
                        </div>
                        <ul class="mt-4 space-y-1 text-sm text-gray-700">
                            <li class="flex items-start gap-2">
                                <span class="mt-1.5 h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                <span>Use Capitec Send Cash to make your payment</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="mt-1.5 h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                <span>Funds are credited within 1 to 2 hours</span>
                            </li>
                        </ul>
                        <div class="mt-5 inline-flex items-center gap-1 text-sm font-semibold text-red-700">
                            Continue with Capitec
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition group-hover:translate-x-0.5"
                                viewBox="0 0 24 24" fill="currentColor">
                                <path d="M13.5 4.5 21 12l-7.5 7.5-1.06-1.06L18.88 12l-6.44-6.44 1.06-1.06Z" />
                            </svg>
                        </div>
                    </a>
                @endif





                {{-- Payment Agent --}}
                <a href="{{ config('app.telegram-care') }}"
                    class="group flex flex-col rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-200 transition hover:-translate-y-0.5 hover:shadow-md hover:ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-400/70"
                    aria-label="Pay via local payment agent or merchant" target="_blank" rel="noopener noreferrer">
                    <div class="flex items-start gap-3">
                        <div class="rounded-xl bg-sky-50 p-2.5 ring-1 ring-inset ring-sky-100">
                            {{-- bank icon --}}
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-sky-600" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M3 10L12 4l9 6" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M5 10v10h14V10" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-semibold text-gray-900">Telegram Payment Agent</h2>
                            <p class="mt-1 text-sm leading-6 text-gray-600">
                                Work with a verified merchant who supports popular local methods, including bank transfers.
                            </p>
                        </div>
                    </div>
                    <ul class="mt-4 space-y-1 text-sm text-gray-700">
                        <li class="flex items-start gap-2">
                            <span class="mt-1.5 h-1.5 w-1.5 rounded-full bg-sky-500"></span>
                            <span>Localized options for greater convenience</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="mt-1.5 h-1.5 w-1.5 rounded-full bg-sky-500"></span>
                            <span>One-to-one assistance over secure chat</span>
                        </li>
                    </ul>
                    <div class="mt-5 inline-flex items-center gap-1 text-sm font-semibold text-sky-700">
                        Contact a Payment Agent
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition group-hover:translate-x-0.5"
                            viewBox="0 0 24 24" fill="currentColor">
                            <path d="M13.5 4.5 21 12l-7.5 7.5-1.06-1.06L18.88 12l-6.44-6.44 1.06-1.06Z" />
                        </svg>
                    </div>
                </a>


                {{-- <a href="{{ config('app.facebook-messenger-care') }}"
                class="group flex flex-col rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-200 transition hover:-translate-y-0.5 hover:shadow-md hover:ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-400/70"
                aria-label="Pay via local payment agent or merchant" target="_blank" rel="noopener noreferrer">
                <div class="flex items-start gap-3">
                    <div class="rounded-xl bg-sky-50 p-2.5 ring-1 ring-inset ring-sky-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-sky-600" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M3 10L12 4l9 6" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M5 10v10h14V10" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-semibold text-gray-900">Facebook Payment Agent</h2>
                        <p class="mt-1 text-sm leading-6 text-gray-600">
                            Work with a verified merchant who supports popular local methods, including bank transfers.
                        </p>
                    </div>
                </div>
                <ul class="mt-4 space-y-1 text-sm text-gray-700">
                    <li class="flex items-start gap-2">
                        <span class="mt-1.5 h-1.5 w-1.5 rounded-full bg-sky-500"></span>
                        <span>Localized options for greater convenience</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="mt-1.5 h-1.5 w-1.5 rounded-full bg-sky-500"></span>
                        <span>One-to-one assistance over secure chat</span>
                    </li>
                </ul>
                <div class="mt-5 inline-flex items-center gap-1 text-sm font-semibold text-sky-700">
                    Contact a Payment Agent
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition group-hover:translate-x-0.5"
                        viewBox="0 0 24 24" fill="currentColor">
                        <path d="M13.5 4.5 21 12l-7.5 7.5-1.06-1.06L18.88 12l-6.44-6.44 1.06-1.06Z" />
                    </svg>
                </div>
            </a> --}}
            </div>

            {{-- Help / Footnote --}}
            <footer class="mx-auto mt-10 max-w-4xl">
                <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 text-sm text-gray-700">
                    When choosing a payment method on <span class="font-semibold">{{ config('app.name') }}</span>,
                    select the option that is most accessible for you. By proceeding, you agree to the terms of the selected
                    provider.
                    If you run into any issues, our support team is available via live chat to assist you.
                </div>
            </footer>
        </section>
    </div>
@endcomponent
