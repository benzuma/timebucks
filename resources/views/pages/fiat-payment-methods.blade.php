@component('layouts.app')
    <div class="pt-20 pb-16">
        <section class="mx-auto w-full max-w-5xl px-4">
            {{-- Page intro --}}
            <header class="text-center">
                <h1 class="text-2xl font-bold tracking-tight text-gray-900 md:text-3xl">
                    Pay with Credit Card, Google Pay, Apple Pay, and Other Local/International Methods
                </h1>
                <p class="mt-3 text-sm text-gray-600">
                    Account setup and wallet linking instructions.
                </p>
            </header>

            {{-- Your unique wallet address --}}
            <div class="mt-8 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-cyan-700">Where to pay</p>
                        <p class="mt-1 max-w-2xl text-sm text-gray-700">
                            Copy your unique <span class="font-medium">USDT (TRC20)</span> wallet address below. It is
                            linked to your account for seamless, automatic verification.
                        </p>
                    </div>
                    <span
                        class="inline-flex items-center rounded-full bg-cyan-50 px-2 py-0.5 text-[11px] font-semibold text-cyan-700 ring-1 ring-inset ring-cyan-100">
                        Linked Wallet
                    </span>
                </div>

                <div class="mt-4 flex items-center gap-3 rounded-xl border border-gray-200 bg-gray-50 p-3">
                    <div class="flex-1 truncate font-mono text-[13px] text-gray-900">
                        {{ $data['account']['payment_wallets']['USDTTRC20'] }}
                    </div>
                    <button type="button"
                        onclick="copyToClipboard('{{ $data['account']['payment_wallets']['USDTTRC20'] }}')"
                        class="inline-flex items-center gap-2 rounded-lg bg-gray-900 px-3 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-cyan-400/70">
                        Copy
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M9 7a2 2 0 0 1 2-2h7a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H14l-5 5v-5H11a2 2 0 0 1-2-2V7Z" />
                            <path d="M3 5a2 2 0 0 1 2-2h7v2H5v9H3V5Z" />
                        </svg>
                    </button>
                </div>
            </div>

            {{-- How to pay via card/Apple/Google through merchant --}}
            <div class="mt-10 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-900">How to pay through a merchant</h2>
                <ol class="mt-4 space-y-4">
                    <li class="flex gap-3">
                        <div
                            class="mt-0.5 h-5 w-5 shrink-0 rounded-full bg-cyan-600 text-white grid place-content-center text-[11px]">
                            1</div>
                        <div>
                            <h3 class="font-medium text-gray-900">Select a bank merchant</h3>
                            <p class="text-sm text-gray-700">
                                Choose a merchant below. Availability can vary by country; if one is unavailable for you,
                                try another.
                            </p>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <div
                            class="mt-0.5 h-5 w-5 shrink-0 rounded-full bg-cyan-600 text-white grid place-content-center text-[11px]">
                            2</div>
                        <div>
                            <h3 class="font-medium text-gray-900">Change currency (if outside the USA)</h3>
                            <p class="text-sm text-gray-700">
                                Use the merchant’s “Local currency” option to convert your payment from your currency to
                                USD.
                            </p>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <div
                            class="mt-0.5 h-5 w-5 shrink-0 rounded-full bg-cyan-600 text-white grid place-content-center text-[11px]">
                            3</div>
                        <div>
                            <h3 class="font-medium text-gray-900">Use USDT (Tron) as the asset</h3>
                            <p class="text-sm text-gray-700">
                                If a default asset appears, switch it to <span class="font-medium">USDT (TRC20)</span>. Your
                                wallet above is USDT (Tron).
                            </p>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <div
                            class="mt-0.5 h-5 w-5 shrink-0 rounded-full bg-cyan-600 text-white grid place-content-center text-[11px]">
                            4</div>
                        <div>
                            <h3 class="font-medium text-gray-900">Enter the amount</h3>
                            <p class="text-sm text-gray-700">
                                Some merchants show a default (e.g., $300). Edit it to the amount you want to pay.
                            </p>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <div
                            class="mt-0.5 h-5 w-5 shrink-0 rounded-full bg-cyan-600 text-white grid place-content-center text-[11px]">
                            5</div>
                        <div>
                            <h3 class="font-medium text-gray-900">Paste the USDT address</h3>
                            <p class="text-sm text-gray-700">
                                In the merchant’s wallet field, paste the USDT address you copied from this page.
                            </p>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <div
                            class="mt-0.5 h-5 w-5 shrink-0 rounded-full bg-cyan-600 text-white grid place-content-center text-[11px]">
                            6</div>
                        <div>
                            <h3 class="font-medium text-gray-900">Provide your email</h3>
                            <p class="text-sm text-gray-700">
                                Use a valid email—most merchants send a verification code to confirm it.
                            </p>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <div
                            class="mt-0.5 h-5 w-5 shrink-0 rounded-full bg-cyan-600 text-white grid place-content-center text-[11px]">
                            7</div>
                        <div>
                            <h3 class="font-medium text-gray-900">Select your verification document</h3>
                            <p class="text-sm text-gray-700">
                                Choose an ID you can verify with (national ID, driver’s license, or passport).
                            </p>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <div
                            class="mt-0.5 h-5 w-5 shrink-0 rounded-full bg-cyan-600 text-white grid place-content-center text-[11px]">
                            8</div>
                        <div>
                            <h3 class="font-medium text-gray-900">Complete selfie (liveness) check</h3>
                            <p class="text-sm text-gray-700">
                                Take a live selfie in a well-lit space to confirm your identity.
                            </p>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <div
                            class="mt-0.5 h-5 w-5 shrink-0 rounded-full bg-cyan-600 text-white grid place-content-center text-[11px]">
                            9</div>
                        <div>
                            <h3 class="font-medium text-gray-900">Wait for verification</h3>
                            <p class="text-sm text-gray-700">
                                Most verifications complete within ~3 minutes.
                            </p>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <div
                            class="mt-0.5 h-5 w-5 shrink-0 rounded-full bg-cyan-600 text-white grid place-content-center text-[11px]">
                            10</div>
                        <div>
                            <h3 class="font-medium text-gray-900">Enter your payment details</h3>
                            <p class="text-sm text-gray-700">
                                For card payments, provide your name, card number, expiry, and CVV securely in the merchant
                                flow.
                            </p>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <div
                            class="mt-0.5 h-5 w-5 shrink-0 rounded-full bg-cyan-600 text-white grid place-content-center text-[11px]">
                            11</div>
                        <div>
                            <h3 class="font-medium text-gray-900">Confirm with OTP</h3>
                            <p class="text-sm text-gray-700">
                                Your bank may send an OTP via SMS, email, or app—enter it to confirm ownership.
                            </p>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <div
                            class="mt-0.5 h-5 w-5 shrink-0 rounded-full bg-cyan-600 text-white grid place-content-center text-[11px]">
                            12</div>
                        <div>
                            <h3 class="font-medium text-gray-900">Watch for merchant confirmation</h3>
                            <p class="text-sm text-gray-700">
                                You’ll receive an email from the merchant. Once confirmed, your service will show as
                                delivered or verified on our side.
                            </p>
                        </div>
                    </li>
                </ol>
            </div>

            {{-- Merchant list --}}
            <div class="mt-14 text-center">
                <h2 class="text-xl font-bold text-gray-900">Select a Merchant to Proceed</h2>
                <p class="mt-1 text-xs text-gray-600">Pg 004: choose your preferred merchant</p>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
                {{-- Alchemy Pay --}}
                <a href="https://alchemypay.org/"
                    class="group rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <div class="flex flex-col items-center text-center">
                        <img src="{{ asset('alchemy.png') }}" alt="Alchemy Pay" class="h-16 w-auto" />
                        <h3 class="mt-3 text-base font-semibold text-gray-900">Alchemy Pay</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            Accepts fiat and crypto payments for a smooth checkout experience.
                        </p>
                        <span class="mt-3 inline-flex items-center text-sm font-semibold text-cyan-700">
                            Open merchant
                            <svg class="ml-1 h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path
                                    d="M12.293 2.293a1 1 0 011.414 0L18 6.586a1 1 0 010 1.414l-7.5 7.5a1 1 0 01-1.414-1.414L14.586 8H7a1 1 0 110-2h9a1 1 0 011 1v9a1 1 0 11-2 0V7.414l-5.293 5.293a3 3 0 104.243 4.243l7.5-7.5a3 3 0 000-4.243l-4.293-4.293a3 3 0 00-4.243 0l-7.5 7.5a1 1 0 101.414 1.414l7.5-7.5z" />
                            </svg>
                        </span>
                    </div>
                </a>

                {{-- Transak --}}
                <a href="https://global.transak.com/"
                    class="group rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <div class="flex flex-col items-center text-center">
                        <img src="{{ asset('transak.png') }}" alt="Transak" class="h-16 w-auto" />
                        <h3 class="mt-3 text-base font-semibold text-gray-900">Transak</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            Buy crypto using cards, bank transfers, and more payment methods.
                        </p>
                        <span class="mt-3 inline-flex items-center text-sm font-semibold text-cyan-700">
                            Open merchant
                            <svg class="ml-1 h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path
                                    d="M12.293 2.293a1 1 0 011.414 0L18 6.586a1 1 0 010 1.414l-7.5 7.5a1 1 0 01-1.414-1.414L14.586 8H7a1 1 0 110-2h9a1 1 0 011 1v9a1 1 0 11-2 0V7.414l-5.293 5.293a3 3 0 104.243 4.243l7.5-7.5a3 3 0 000-4.243l-4.293-4.293a3 3 0 00-4.243 0l-7.5 7.5a1 1 0 101.414 1.414l7.5-7.5z" />
                            </svg>
                        </span>
                    </div>
                </a>

                {{-- MoonPay --}}
                <a href="https://www.moonpay.com/buy/usdt"
                    class="group rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <div class="flex flex-col items-center text-center">
                        <img src="{{ asset('moonpay.png') }}" alt="MoonPay" class="h-16 w-auto" />
                        <h3 class="mt-3 text-base font-semibold text-gray-900">MoonPay</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            Purchase crypto with cards and bank transfers in supported regions.
                        </p>
                        <span class="mt-3 inline-flex items-center text-sm font-semibold text-cyan-700">
                            Open merchant
                            <svg class="ml-1 h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path
                                    d="M12.293 2.293a1 1 0 011.414 0L18 6.586a1 1 0 010 1.414l-7.5 7.5a1 1 0 01-1.414-1.414L14.586 8H7a1 1 0 110-2h9a1 1 0 011 1v9a1 1 0 11-2 0V7.414l-5.293 5.293a3 3 0 104.243 4.243l7.5-7.5a3 3 0 000-4.243l-4.293-4.293a3 3 0 00-4.243 0l-7.5 7.5a1 1 0 101.414 1.414l7.5-7.5z" />
                            </svg>
                        </span>
                    </div>
                </a>

                {{-- Ramp --}}
                <a href="https://ramp.network/buy"
                    class="group rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <div class="flex flex-col items-center text-center">
                        <img src="{{ asset('ramp.png') }}" alt="Ramp" class="h-16 w-auto" />
                        <h3 class="mt-3 text-base font-semibold text-gray-900">Ramp</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            Simple card and bank purchases for supported crypto assets.
                        </p>
                        <span class="mt-3 inline-flex items-center text-sm font-semibold text-cyan-700">
                            Open merchant
                            <svg class="ml-1 h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path
                                    d="M12.293 2.293a1 1 0 011.414 0L18 6.586a1 1 0 010 1.414l-7.5 7.5a1 1 0 01-1.414-1.414L14.586 8H7a1 1 0 110-2h9a1 1 0 011 1v9a1 1 0 11-2 0V7.414l-5.293 5.293a3 3 0 104.243 4.243l7.5-7.5a3 3 0 000-4.243l-4.293-4.293a3 3 0 00-4.243 0l-7.5 7.5a1 1 0 101.414 1.414l7.5-7.5z" />
                            </svg>
                        </span>
                    </div>
                </a>

                {{-- Mercuryo (no link provided originally) --}}
                <div class="group rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="flex flex-col items-center text-center">
                        <img src="{{ asset('mercuryo-logo.png') }}" alt="Mercuryo" class="h-16 w-auto" />
                        <h3 class="mt-3 text-base font-semibold text-gray-900">Mercuryo</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            Buy & sell crypto using a variety of local and international methods.
                        </p>
                        <span
                            class="mt-3 inline-flex items-center rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-600">
                            Use if available in your region
                        </span>
                    </div>
                </div>

                {{-- Banxa (link provided points to Mercuryo in your code; leaving link off here) --}}
                <div class="group rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="flex flex-col items-center text-center">
                        <img src="{{ asset('banxa.webp') }}" alt="Banxa" class="h-16 w-auto" />
                        <h3 class="mt-3 text-base font-semibold text-gray-900">Banxa</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            Fiat-to-crypto on-ramps with regulatory compliance in supported locations.
                        </p>
                        <span
                            class="mt-3 inline-flex items-center rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-600">
                            Use if available in your region
                        </span>
                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- Copy helper --}}
    <script>
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                const el = document.createElement('div');
                el.className =
                    'fixed bottom-4 left-1/2 z-[60] -translate-x-1/2 rounded-lg bg-gray-900 px-3 py-2 text-sm font-medium text-white shadow';
                el.textContent = 'Wallet address copied';
                document.body.appendChild(el);
                setTimeout(() => {
                    el.remove();
                }, 1300);
            }).catch(() => alert('Copy failed. Please copy manually.'));
        }
    </script>
@endcomponent
