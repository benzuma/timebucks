@component('layouts.app')
    <div class="relative overflow-hidden pb-20 pt-20">
        <div class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-80 bg-gradient-to-b from-red-50/80 to-transparent">
        </div>

        <section class="mx-auto w-full max-w-6xl px-4 sm:px-6">
            <a href="{{ route('payment-methods', ['amount' => $data['amount'], 'type' => $data['type']]) }}"
                class="inline-flex items-center gap-2 text-sm font-semibold text-gray-600 transition hover:text-gray-900">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2">
                    <path d="m15 18-6-6 6-6" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                Payment methods
            </a>

            <div class="mt-6 overflow-hidden rounded-3xl border border-gray-200 bg-white shadow-xl shadow-gray-200/60">
                <header class="relative overflow-hidden bg-gray-950 px-6 py-8 text-white sm:px-10 sm:py-10">
                    <div
                        class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full bg-red-600/30 blur-3xl">
                    </div>
                    <div
                        class="pointer-events-none absolute -bottom-24 left-1/3 h-56 w-56 rounded-full bg-blue-500/20 blur-3xl">
                    </div>

                    <div class="relative flex flex-col gap-8 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-start gap-4">
                            <div
                                class="grid h-14 w-14 shrink-0 place-content-center rounded-2xl bg-red-600 shadow-lg shadow-red-950/30 ring-1 ring-white/20">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M3 10 12 4l9 6" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M5 10v9h14v-9M9 14h6" stroke-linecap="round" />
                                </svg>
                            </div>
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span
                                        class="rounded-full bg-white/10 px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wider text-red-100 ring-1 ring-inset ring-white/10">
                                        Send Cash
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-gray-300">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                        Available
                                    </span>
                                </div>
                                <h1 class="mt-3 text-2xl font-bold tracking-tight sm:text-3xl">Pay with Capitec</h1>
                                <p class="mt-2 max-w-xl text-sm leading-6 text-gray-300">
                                    Complete a Send Cash transaction, then share the reference number and secret code for
                                    redemption.
                                </p>
                            </div>
                        </div>

                        <div class="rounded-2xl bg-white/10 px-5 py-4 ring-1 ring-inset ring-white/10 backdrop-blur-sm">
                            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Amount due</p>
                            <p class="mt-1 text-3xl font-bold tracking-tight">${{ number_format($data['amount'], 2) }}</p>
                            <p class="mt-1 text-xs text-gray-400">Credited in 1 to 2 hours</p>
                        </div>
                    </div>
                </header>

                <div class="grid lg:grid-cols-[minmax(0,1fr)_340px]">
                    <main class="px-6 py-8 sm:px-10 sm:py-10">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-[0.18em] text-red-600">Step-by-step</p>
                                <h2 class="mt-1 text-xl font-bold text-gray-950">Complete your payment</h2>
                            </div>
                            <span
                                class="hidden rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600 sm:inline-flex">
                                7 simple steps
                            </span>
                        </div>

                        <ol class="relative mt-8 space-y-3 before:absolute before:bottom-7 before:left-5 before:top-7 before:w-px before:bg-gray-200">
                            <li class="relative flex gap-4 rounded-2xl border border-gray-200 bg-white p-4">
                                <span
                                    class="relative z-10 grid h-10 w-10 shrink-0 place-content-center rounded-xl bg-red-600 text-sm font-bold text-white shadow-sm">1</span>
                                <div class="pt-0.5">
                                    <h3 class="font-semibold text-gray-950">Open Capitec</h3>
                                    <p class="mt-1 text-sm leading-6 text-gray-600">
                                        Log into your Capitec app, Internet Banking, or dial
                                        <span
                                            class="inline-flex rounded-md bg-gray-950 px-2 py-0.5 font-mono text-xs font-semibold text-white">*120*3279#</span>.
                                    </p>
                                </div>
                            </li>

                            <li class="relative flex gap-4 rounded-2xl border border-gray-200 bg-white p-4">
                                <span
                                    class="relative z-10 grid h-10 w-10 shrink-0 place-content-center rounded-xl bg-red-600 text-sm font-bold text-white shadow-sm">2</span>
                                <div class="pt-0.5">
                                    <h3 class="font-semibold text-gray-950">Choose Send Cash</h3>
                                    <p class="mt-1 text-sm leading-6 text-gray-600">
                                        Go to <span class="font-semibold text-gray-900">Transact</span>, then select
                                        <span class="font-semibold text-gray-900">Send Cash</span>.
                                    </p>
                                </div>
                            </li>

                            <li class="relative flex gap-4 rounded-2xl border border-gray-200 bg-white p-4">
                                <span
                                    class="relative z-10 grid h-10 w-10 shrink-0 place-content-center rounded-xl bg-red-600 text-sm font-bold text-white shadow-sm">3</span>
                                <div class="pt-0.5">
                                    <h3 class="font-semibold text-gray-950">Enter the payment</h3>
                                    <p class="mt-1 text-sm leading-6 text-gray-600">
                                        Enter the required amount and create a memorable 4-digit secret code.
                                    </p>
                                </div>
                            </li>

                            <li class="relative flex gap-4 rounded-2xl border border-gray-200 bg-white p-4">
                                <span
                                    class="relative z-10 grid h-10 w-10 shrink-0 place-content-center rounded-xl bg-red-600 text-sm font-bold text-white shadow-sm">4</span>
                                <div class="pt-0.5">
                                    <h3 class="font-semibold text-gray-950">Confirm the transaction</h3>
                                    <p class="mt-1 text-sm leading-6 text-gray-600">
                                        Review the details and authorise the transaction in Capitec.
                                    </p>
                                </div>
                            </li>

                            <li class="relative flex gap-4 rounded-2xl border border-gray-200 bg-white p-4">
                                <span
                                    class="relative z-10 grid h-10 w-10 shrink-0 place-content-center rounded-xl bg-gray-950 text-sm font-bold text-white shadow-sm">5</span>
                                <div class="pt-0.5">
                                    <h3 class="font-semibold text-gray-950">Check your SMS</h3>
                                    <p class="mt-1 text-sm leading-6 text-gray-600">
                                        Capitec will send you an SMS containing the cash reference number.
                                    </p>
                                </div>
                            </li>

                            <li class="relative flex gap-4 rounded-2xl border border-red-200 bg-red-50/50 p-4">
                                <span
                                    class="relative z-10 grid h-10 w-10 shrink-0 place-content-center rounded-xl bg-gray-950 text-sm font-bold text-white shadow-sm">6</span>
                                <div class="pt-0.5">
                                    <h3 class="font-semibold text-gray-950">Send us both codes</h3>
                                    <p class="mt-1 text-sm leading-6 text-gray-600">
                                        Share the SMS reference number and your 4-digit secret code with our payment team.
                                    </p>
                                </div>
                            </li>

                            <li class="relative flex gap-4 rounded-2xl border border-emerald-200 bg-emerald-50/60 p-4">
                                <span
                                    class="relative z-10 grid h-10 w-10 shrink-0 place-content-center rounded-xl bg-emerald-600 text-white shadow-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2.2">
                                        <path d="m5 12 4 4L19 6" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </span>
                                <div class="pt-0.5">
                                    <h3 class="font-semibold text-gray-950">Payment credited</h3>
                                    <p class="mt-1 text-sm leading-6 text-gray-600">
                                        Your funds will be redeemed and credited to your account within 1 to 2 hours.
                                    </p>
                                </div>
                            </li>
                        </ol>
                    </main>

                    <aside class="border-t border-gray-200 bg-gray-50/80 px-6 py-8 sm:px-10 lg:border-l lg:border-t-0 lg:px-7">
                        <div class="lg:sticky lg:top-24">
                            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                                <div class="flex items-center gap-3">
                                    <span class="grid h-10 w-10 place-content-center rounded-xl bg-red-50 text-red-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path d="M21 15a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4v8Z"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M8 9h8M8 13h5" stroke-linecap="round" />
                                        </svg>
                                    </span>
                                    <div>
                                        <h2 class="font-bold text-gray-950">Ready to submit?</h2>
                                        <p class="text-xs text-gray-500">Have both codes available</p>
                                    </div>
                                </div>

                                <div class="mt-5 space-y-3 rounded-xl bg-gray-50 p-4">
                                    <div class="flex items-center gap-3 text-sm text-gray-700">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0 text-red-600"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M6 12h12M12 6v12" stroke-linecap="round" />
                                        </svg>
                                        SMS reference number
                                    </div>
                                    <div class="flex items-center gap-3 text-sm text-gray-700">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0 text-red-600"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M6 12h12M12 6v12" stroke-linecap="round" />
                                        </svg>
                                        4-digit secret code
                                    </div>
                                </div>

                                <a href="{{ config('app.telegram-care') }}" target="_blank" rel="noopener noreferrer"
                                    class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-red-600 px-4 py-3.5 text-sm font-bold text-white shadow-lg shadow-red-200 transition hover:-translate-y-0.5 hover:bg-red-700 hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-red-400/70">
                                    Send Payment Details
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="m9 18 6-6-6-6" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </a>

                                <p class="mt-4 text-center text-xs leading-5 text-gray-500">
                                    You will be redirected to our payment support channel.
                                </p>
                            </div>

                            <div class="mt-5 flex gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-5 w-5 shrink-0 text-amber-600"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M12 9v4M12 17h.01" stroke-linecap="round" />
                                    <path d="M10.3 4.3 2.7 18a2 2 0 0 0 1.8 3h15a2 2 0 0 0 1.8-3L13.7 4.3a2 2 0 0 0-3.4 0Z"
                                        stroke-linejoin="round" />
                                </svg>
                                <p class="text-xs leading-5 text-amber-900">
                                    Only share your payment codes through the official support link on this page.
                                </p>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </section>
    </div>
@endcomponent
