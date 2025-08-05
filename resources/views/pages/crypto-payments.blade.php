@component('layouts.app')
    <div class="pt-20 pb-16">
        <section class="mx-auto w-full max-w-4xl px-4">
            {{-- Header --}}
            <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="flex items-start justify-between gap-4 border-b border-gray-200 p-6">
                    <div>
                        <h1 class="text-3xl font-bold tracking-tight text-gray-900">INVOICE</h1>
                        <p class="mt-1 text-sm text-gray-600">
                            Issued: <span class="font-medium text-gray-800">{{ $data['account']->wallet_gen }}</span>
                            <span class="mx-2 text-gray-300">•</span>
                            Due: <span class="font-medium text-gray-800">{{ $data['account']->wallet_due }}</span>
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Invoice To</p>
                        <p class="mt-1 text-base font-semibold text-gray-900">{{ $data['user']->name }}</p>
                        <p class="text-sm text-gray-600">{{ $data['user']->country->name ?? '' }}</p>
                        <p class="text-sm text-gray-600">IP: {{ request()->ip() }}</p>
                    </div>
                </div>

                {{-- Summary strip --}}
                <div class="flex items-center justify-between gap-4 bg-gray-50 px-6 py-4">
                    <p class="text-sm font-medium text-gray-700">Amount due (USD)</p>
                    <p class="text-xl font-semibold text-gray-900">${{ number_format($data['amount'] + 2.6, 2) }}</p>
                </div>

                {{-- Wallet instructions --}}
                <div class="px-6 pb-6 pt-4">
                    <p class="text-sm leading-6 text-gray-700">
                        You can pay to <span class="font-medium">any</span> of the cryptocurrency addresses below. Select
                        your preferred network
                        and click <span class="font-semibold">Copy</span> to copy the wallet address safely.
                        Payments made to these wallets are <span class="font-semibold">automatically approved</span>.
                    </p>

                    <div class="mt-6 space-y-4">
                        {{-- USDT TRC20 --}}
                        <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span
                                            class="inline-flex items-center rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-100">
                                            USDT • TRC20
                                        </span>
                                        <span class="text-xs text-gray-500">
                                            Pay
                                            <span class="font-medium text-gray-700">
                                                {{ number_format(convertCurrency($data['amount'] + 2.6, 'USD', 'USDT')->amount, 2) }}
                                                USDT
                                            </span>
                                        </span>
                                    </div>
                                    <div class="mt-2 truncate font-mono text-[13px] text-gray-800">
                                        {{ $data['account']['payment_wallets']['USDTTRC20'] }}
                                    </div>
                                </div>
                                <button type="button"
                                    onclick="copyToClipboard('{{ $data['account']['payment_wallets']['USDTTRC20'] }}')"
                                    class="inline-flex items-center gap-2 rounded-lg bg-gray-900 px-3 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-400/70">
                                    Copy
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24"
                                        fill="currentColor">
                                        <path
                                            d="M9 7a2 2 0 0 1 2-2h7a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H14l-5 5v-5H11a2 2 0 0 1-2-2V7Z" />
                                        <path d="M3 5a2 2 0 0 1 2-2h7v2H5v9H3V5Z" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        {{-- BTC --}}
                        <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span
                                            class="inline-flex items-center rounded-full bg-amber-50 px-2 py-0.5 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-100">
                                            BTC • Bitcoin
                                        </span>
                                        <span class="text-xs text-gray-500">
                                            Pay
                                            <span class="font-medium text-gray-700">
                                                {{ number_format(convertCurrency($data['amount'] + 2.6, 'USD', 'BTC')->amount, 8) }}
                                                BTC
                                            </span>
                                        </span>
                                    </div>
                                    <div class="mt-2 truncate font-mono text-[13px] text-gray-800">
                                        {{ $data['account']['payment_wallets']['BTC'] }}
                                    </div>
                                </div>
                                <button type="button"
                                    onclick="copyToClipboard('{{ $data['account']['payment_wallets']['BTC'] }}')"
                                    class="inline-flex items-center gap-2 rounded-lg bg-gray-900 px-3 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-400/70">
                                    Copy
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24"
                                        fill="currentColor">
                                        <path
                                            d="M9 7a2 2 0 0 1 2-2h7a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H14l-5 5v-5H11a2 2 0 0 1-2-2V7Z" />
                                        <path d="M3 5a2 2 0 0 1 2-2h7v2H5v9H3V5Z" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        {{-- ETH --}}
                        <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span
                                            class="inline-flex items-center rounded-full bg-indigo-50 px-2 py-0.5 text-xs font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-100">
                                            ETH • Ethereum
                                        </span>
                                        <span class="text-xs text-gray-500">
                                            Pay
                                            <span class="font-medium text-gray-700">
                                                {{ number_format(convertCurrency($data['amount'] + 2.6, 'USD', 'ETH')->amount, 7) }}
                                                ETH
                                            </span>
                                        </span>
                                    </div>
                                    <div class="mt-2 truncate font-mono text-[13px] text-gray-800">
                                        {{ $data['account']['payment_wallets']['ETH'] }}
                                    </div>
                                </div>
                                <button type="button"
                                    onclick="copyToClipboard('{{ $data['account']['payment_wallets']['ETH'] }}')"
                                    class="inline-flex items-center gap-2 rounded-lg bg-gray-900 px-3 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-400/70">
                                    Copy
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24"
                                        fill="currentColor">
                                        <path
                                            d="M9 7a2 2 0 0 1 2-2h7a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H14l-5 5v-5H11a2 2 0 0 1-2-2V7Z" />
                                        <path d="M3 5a2 2 0 0 1 2-2h7v2H5v9H3V5Z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Totals --}}
                    <div class="mt-8 grid gap-6 md:grid-cols-2">
                        <div>
                            <p class="text-sm font-semibold text-gray-900">Amount to Pay</p>
                            <p class="mt-1 text-sm text-gray-600">
                                Includes network fee and automatic-approval processing.
                            </p>
                        </div>
                        <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                            <dl class="space-y-2 text-sm">
                                <div class="flex items-center justify-between">
                                    <dt class="text-gray-600">Subtotal</dt>
                                    <dd class="font-medium text-gray-900">${{ number_format($data['amount'], 2) }}</dd>
                                </div>
                                <div class="flex items-center justify-between">
                                    <dt class="text-gray-600">Network & Processing</dt>
                                    <dd class="font-medium text-gray-900">${{ number_format(2.6, 2) }}</dd>
                                </div>
                                <div class="my-2 border-t border-dashed border-gray-200"></div>
                                <div class="flex items-start justify-between">
                                    <dt class="font-semibold text-gray-900">Total</dt>
                                    <dd class="text-right">
                                        <div class="font-semibold text-gray-900">
                                            ${{ number_format($data['amount'] + 2.6, 2) }}
                                        </div>
                                        <div class="mt-1 text-xs text-gray-600">or</div>
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ number_format(convertCurrency($data['amount'] + 2.6, 'USD', 'USDT')->amount, 2) }}
                                            USDT
                                        </div>
                                        <div class="mt-1 text-xs text-gray-600">or</div>
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ number_format(convertCurrency($data['amount'] + 2.6, 'USD', 'BTC')->amount, 8) }}
                                            BTC
                                        </div>
                                        <div class="mt-1 text-xs text-gray-600">or</div>
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ number_format(convertCurrency($data['amount'] + 2.6, 'USD', 'ETH')->amount, 8) }}
                                            ETH
                                        </div>
                                    </dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    {{-- Note + Signature --}}
                    <div class="mt-10 space-y-6">
                        <p class="text-sm leading-6 text-gray-700">
                            This invoice was issued on <span
                                class="font-medium text-gray-900">{{ $data['account']->wallet_gen }}</span> and
                            will expire on <span
                                class="font-medium text-gray-900">{{ $data['account']->wallet_due }}</span>.
                            If you prefer to pay later, a new invoice will be generated. By proceeding with your payment,
                            you agree to the payment terms and automatic approval policy described above.
                        </p>

                        <div class="flex items-center justify-between">
                            <div class="signature text-3xl font-medium text-gray-900 underline underline-offset-8">
                                Richard
                            </div>
                            <img src="{{ asset('logo.png') }}" alt="{{ config('app.name') }} logo" class="h-10 w-auto">
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- Copy-to-clipboard helper --}}
    <script>
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                // Minimal, unobtrusive feedback:
                const el = document.createElement('div');
                el.className =
                    'fixed bottom-4 left-1/2 z-[60] -translate-x-1/2 rounded-lg bg-gray-900 px-3 py-2 text-sm font-medium text-white shadow';
                el.textContent = 'Wallet address copied';
                document.body.appendChild(el);
                setTimeout(() => {
                    el.remove();
                }, 1300);
            }).catch(() => {
                alert('Copy failed. Please copy manually.');
            });
        }
    </script>

    {{-- Optional: signature font (only if your layout allows pushing extra assets) --}}
    @once
        @push('styles')
            <link href="https://fonts.googleapis.com/css2?family=Dancing+Script&display=swap" rel="stylesheet">
            <style>
                .signature {
                    font-family: 'Dancing Script', cursive;
                }
            </style>
        @endpush
    @endonce
@endcomponent
