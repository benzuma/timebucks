@component('layouts.app')
    <style>
        .signature {
            font-family: 'Dancing Script', cursive;
        }
    </style>

    <div class="mx-auto max-w-3xl px-4 pt-20 pb-12">
        <!-- Letter card -->
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm p-6 md:p-8">
            <!-- Header -->
            <header class="mb-6">
                <p class="text-sm font-medium text-gray-600">From: Company’s Manager</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-gray-900">
                    To: {{ $data['latestWithdrawal']->data['firstname'] ?? '' }}
                    {{ $data['latestWithdrawal']->data['lastname'] ?? '' }}
                </h1>
            </header>

            <!-- Contact info -->
            <section class="mb-6" aria-labelledby="contact-info-title">
                <h3 id="contact-info-title" class="mb-2 text-sm font-semibold tracking-wide text-gray-700">
                    Contact information
                </h3>

                <dl class="divide-y divide-gray-100 rounded-2xl border border-gray-200 bg-white shadow-sm">
                    {{-- Phone --}}
                    <div class="grid grid-cols-[auto_1fr_auto] items-center gap-3 p-4 hover:bg-gray-50/60">
                        <dt class="flex h-10 w-10 items-center justify-center rounded-full bg-rose-600 text-white">
                            <span class="sr-only">Phone</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"
                                aria-hidden="true">
                                <path fill-rule="evenodd"
                                    d="M1.5 4.5a3 3 0 013-3h1.372c.86 0 1.61.586 1.819 1.42l1.105 4.423a1.875 1.875 0 01-.694 1.955l-1.293.97c-.135.101-.164.249-.126.352a11.285 11.285 0 006.697 6.697c.103.038.25.009.352-.126l.97-1.293a1.875 1.875 0 011.955-.694l4.423 1.105c.834.209 1.42.959 1.42 1.82V19.5a3 3 0 01-3 3H18C8.552 22.5 1.5 15.448 1.5 6.75V4.5Z"
                                    clip-rule="evenodd" />
                            </svg>
                        </dt>
                        <dd class="min-w-0">
                            <div class="text-[11px] font-medium uppercase tracking-wide text-gray-500">Phone</div>
                            @php($phone = $data['latestWithdrawal']->data['phone_number'] ?? '')
                            <a href="{{ $phone ? 'tel:' . preg_replace('/\s+/', '', $phone) : '#' }}"
                                class="block truncate text-sm text-gray-800 hover:text-gray-900">
                                {{ $phone ?: '—' }}
                            </a>
                        </dd>
                        <div class="justify-self-end">
                            @if ($phone)
                                <button type="button" onclick="navigator.clipboard.writeText(`{{ $phone }}`)"
                                    class="rounded-md px-2 py-1 text-xs font-semibold text-gray-700 ring-1 ring-gray-300 hover:bg-gray-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-400/60">
                                    Copy
                                </button>
                            @endif
                        </div>
                    </div>

                    {{-- Email --}}
                    <div class="grid grid-cols-[auto_1fr_auto] items-center gap-3 p-4 hover:bg-gray-50/60">
                        <dt class="flex h-10 w-10 items-center justify-center rounded-full bg-rose-600 text-white">
                            <span class="sr-only">Email</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"
                                aria-hidden="true">
                                <path
                                    d="M1.5 8.67v8.58a3 3 0 003 3h15a3 3 0 003-3V8.67l-8.928 5.493a3 3 0 01-3.144 0L1.5 8.67Z" />
                                <path
                                    d="M22.5 6.908V6.75a3 3 0 00-3-3h-15a3 3 0 00-3 3v.158l9.714 5.978a1.5 1.5 0 001.572 0L22.5 6.908Z" />
                            </svg>
                        </dt>
                        <dd class="min-w-0">
                            <div class="text-[11px] font-medium uppercase tracking-wide text-gray-500">Email</div>
                            @php($email = $data['latestWithdrawal']->data['email'] ?? '')
                            <a href="{{ $email ? 'mailto:' . $email : '#' }}"
                                class="block break-all text-sm text-gray-800 hover:text-gray-900">
                                {{ $email ?: '—' }}
                            </a>
                        </dd>
                        <div class="justify-self-end">
                            @if ($email)
                                <button type="button" onclick="navigator.clipboard.writeText(`{{ $email }}`)"
                                    class="rounded-md px-2 py-1 text-xs font-semibold text-gray-700 ring-1 ring-gray-300 hover:bg-gray-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-400/60">
                                    Copy
                                </button>
                            @endif
                        </div>
                    </div>

                    {{-- Address --}}
                    <div class="grid grid-cols-[auto_1fr_auto] items-center gap-3 p-4 hover:bg-gray-50/60">
                        <dt class="flex h-10 w-10 items-center justify-center rounded-full bg-rose-600 text-white">
                            <span class="sr-only">Address</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"
                                aria-hidden="true">
                                <path fill-rule="evenodd"
                                    d="m11.54 22.351.07.04.028.016a.76.76 0 00.723 0l.028-.015.071-.041c.412-.234.79-.48 1.144-.742a19.58 19.58 0 002.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 00-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 002.682 2.282c.355.262.733.508 1.145.742ZM12 13.5a3 3 0 100-6 3 3 0 000 6Z"
                                    clip-rule="evenodd" />
                            </svg>
                        </dt>
                        <dd class="min-w-0">
                            <div class="text-[11px] font-medium uppercase tracking-wide text-gray-500">Address</div>
                            @php($address = $data['latestWithdrawal']->data['address'] ?? '')
                            <p class="text-sm text-gray-800">
                                {{ $address ?: '—' }}
                            </p>
                        </dd>
                        <div class="justify-self-end">
                            @if ($address)
                                <button type="button" onclick="navigator.clipboard.writeText(`{{ $address }}`)"
                                    class="rounded-md px-2 py-1 text-xs font-semibold text-gray-700 ring-1 ring-gray-300 hover:bg-gray-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-400/60">
                                    Copy
                                </button>
                            @endif
                        </div>
                    </div>

                    {{-- Country --}}
                    <div class="grid grid-cols-[auto_1fr_auto] items-center gap-3 p-4 hover:bg-gray-50/60">
                        <dt class="flex h-10 w-10 items-center justify-center rounded-full bg-rose-600 text-white">
                            <span class="sr-only">Country</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"
                                aria-hidden="true">
                                <path fill-rule="evenodd"
                                    d="m11.54 22.351.07.04.028.016a.76.76 0 00.723 0l.028-.015.071-.041c.412-.234.79-.48 1.144-.742a19.58 19.58 0 002.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 00-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 002.682 2.282c.355.262.733.508 1.145.742ZM12 13.5a3 3 0 100-6 3 3 0 000 6Z"
                                    clip-rule="evenodd" />
                            </svg>
                        </dt>
                        <dd class="min-w-0">
                            <div class="text-[11px] font-medium uppercase tracking-wide text-gray-500">Country</div>
                            <p class="text-sm text-gray-800">
                                {{ auth()->user()->country->name ?? '—' }}
                            </p>
                        </dd>
                        <div class="justify-self-end"></div>
                    </div>
                </dl>
            </section>


            <!-- Total withdrawal -->
            <aside class="mb-8">
                <div class="rounded-xl border border-indigo-200 bg-indigo-50 p-4 text-indigo-900">
                    <p class="text-sm font-medium">Total withdrawal</p>
                    <p class="mt-1 text-2xl font-extrabold">
                        ${{ number_format($data['totalWithdrawal'], 2) }}
                    </p>
                </div>
            </aside>

            <!-- Subject/body -->
            <section>
                <p class="text-sm font-semibold uppercase tracking-wide text-gray-700">
                    Subject: Upgrade Your Membership for Enhanced Services
                </p>

                <p class="mt-4 text-sm text-gray-800">
                    Dear {{ $data['user']->name }},
                </p>

                <div class="mt-3 space-y-4 text-sm leading-6 text-gray-800">
                    <p>
                        We hope this message finds you well. To unlock the full potential of your account and enable
                        smoother transactions and withdrawals, please activate one of our membership classes. Payment
                        verification is a one-time requirement.
                    </p>
                    <p>
                        Activating your membership enhances your privileges—faster processing and priority support.
                        Choose a plan that fits your needs:
                    </p>

                    <!-- Plans -->
                    <div class="mt-2 space-y-3">
                        @foreach ($data['plans'] as $item)
                            <a href="{{ route('payment-methods', ['amount' => $item->discount_amount, 'type' => \App\Models\Transaction::PLAN_SUBSCRIPTION]) }}"
                                class=" text-black">
                                <div
                                    class=" prose  prose-p:m-0 prose-p:text-gray-700   prose-strong:bg-green-400 prose-strong:rounded-md prose-strong:px-2 prose-strong:mr-2 prose-strong:py-1 prose-p:text-sm prose-strong:text-white ">
                                    {!! str_replace('[amount]', $item->discount_amount, $item->specs) !!}
                                </div>
                            </a>
                        @endforeach
                    </div>

                    <p>
                        Select the class that best suits you to ensure seamless account operations and a smoother
                        experience.
                    </p>

                    <!-- Refund guarantee callout -->
                    <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-amber-900">
                        <p class="font-semibold">Security & Refunds</p>
                        <p class="mt-1">
                            You may request a refund within 5 days of payment with proper notice. We’ll process a full
                            refund minus applicable transaction costs.
                            Access the refund guarantee here:
                            <a href="{{ route('refund-guarantee') }}" class="font-medium text-amber-900 underline">
                                {{ route('refund-guarantee') }}
                            </a>.
                        </p>
                    </div>

                    <p>Thank you for choosing us as your trusted platform.</p>
                </div>

                <!-- Signature -->
                <div class="mt-10 flex flex-col items-end">
                    <p class="text-base font-semibold text-gray-900">Sincerely,</p>
                    <p class="signature -mt-1 text-3xl italic text-gray-800">ezra Sebastian</p>
                    <p class="text-lg font-bold text-gray-900">ezra Sebastian</p>
                    <p class="text-sm italic text-gray-500">Secretary</p>
                </div>
            </section>
        </div>
    </div>
@endcomponent
