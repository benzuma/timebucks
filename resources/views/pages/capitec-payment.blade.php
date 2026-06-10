@component('layouts.app')
    <div class="pt-20 pb-16">
        <section class="mx-auto w-full max-w-3xl px-4 text-gray-900">
            <header class="text-center">
                <div
                    class="mx-auto grid h-12 w-12 place-content-center rounded-2xl bg-red-50 text-red-600 ring-1 ring-inset ring-red-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8">
                        <path d="M3 10 12 4l9 6" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M5 10v9h14v-9M9 14h6" stroke-linecap="round" />
                    </svg>
                </div>
                <h1 class="mt-4 text-2xl font-bold tracking-tight md:text-3xl">Pay with Capitec Send Cash</h1>
                <p class="mx-auto mt-2 max-w-xl text-sm leading-6 text-gray-600">
                    Follow the instructions below to complete your payment.
                </p>
                <div
                    class="mt-4 inline-flex items-center gap-2 rounded-full bg-gray-50 px-3 py-1 text-sm ring-1 ring-gray-200">
                    <span class="font-medium text-gray-700">Amount</span>
                    <span class="font-semibold text-gray-900">${{ number_format($data['amount'], 2) }}</span>
                </div>
            </header>

            <div class="mt-8 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm md:p-7">
                <ol class="space-y-5">
                    <li class="flex gap-4">
                        <span
                            class="grid h-7 w-7 shrink-0 place-content-center rounded-full bg-red-600 text-xs font-semibold text-white">1</span>
                        <p class="text-sm leading-6 text-gray-700">
                            <span class="font-semibold text-gray-900">Access:</span>
                            Log into your Capitec app, Internet Banking, or dial <span
                                class="font-semibold text-gray-900">*120*3279#</span>.
                        </p>
                    </li>
                    <li class="flex gap-4">
                        <span
                            class="grid h-7 w-7 shrink-0 place-content-center rounded-full bg-red-600 text-xs font-semibold text-white">2</span>
                        <p class="text-sm leading-6 text-gray-700">
                            <span class="font-semibold text-gray-900">Select:</span>
                            Go to <span class="font-medium text-gray-900">'Transact'</span> and choose
                            <span class="font-medium text-gray-900">'Send Cash'</span>.
                        </p>
                    </li>
                    <li class="flex gap-4">
                        <span
                            class="grid h-7 w-7 shrink-0 place-content-center rounded-full bg-red-600 text-xs font-semibold text-white">3</span>
                        <p class="text-sm leading-6 text-gray-700">
                            <span class="font-semibold text-gray-900">Input:</span>
                            Enter the amount and create a 4-digit secret code.
                        </p>
                    </li>
                    <li class="flex gap-4">
                        <span
                            class="grid h-7 w-7 shrink-0 place-content-center rounded-full bg-red-600 text-xs font-semibold text-white">4</span>
                        <p class="text-sm leading-6 text-gray-700">
                            <span class="font-semibold text-gray-900">Confirm:</span>
                            Authorise the transaction.
                        </p>
                    </li>
                    <li class="flex gap-4">
                        <span
                            class="grid h-7 w-7 shrink-0 place-content-center rounded-full bg-red-600 text-xs font-semibold text-white">5</span>
                        <p class="text-sm leading-6 text-gray-700">
                            <span class="font-semibold text-gray-900">Get Codes:</span>
                            You will receive an SMS with a reference number.
                        </p>
                    </li>
                    <li class="flex gap-4">
                        <span
                            class="grid h-7 w-7 shrink-0 place-content-center rounded-full bg-red-600 text-xs font-semibold text-white">6</span>
                        <p class="text-sm leading-6 text-gray-700">
                            <span class="font-semibold text-gray-900">Send payment details:</span>
                            Share the reference number received and the secret code with us.
                        </p>
                    </li>
                    <li class="flex gap-4">
                        <span
                            class="grid h-7 w-7 shrink-0 place-content-center rounded-full bg-red-600 text-xs font-semibold text-white">7</span>
                        <p class="text-sm leading-6 text-gray-700">
                            Your funds will be redeemed and credited successfully to your account within
                            <span class="font-semibold text-gray-900">1 to 2 hours</span>.
                        </p>
                    </li>
                </ol>

                <div class="mt-7 border-t border-gray-200 pt-6">
                    <a href="{{ config('app.telegram-care') }}" target="_blank" rel="noopener noreferrer"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-red-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-400/70">
                        Send Payment Details
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24"
                            fill="currentColor">
                            <path d="M13.5 4.5 21 12l-7.5 7.5-1.06-1.06L18.88 12l-6.44-6.44 1.06-1.06Z" />
                        </svg>
                    </a>
                    <a href="{{ route('payment-methods', ['amount' => $data['amount'], 'type' => $data['type']]) }}"
                        class="mt-3 inline-flex w-full items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                        Choose another payment method
                    </a>
                </div>
            </div>
        </section>
    </div>
@endcomponent
