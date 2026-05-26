@component('layouts.app')
    @php
        $latestWithdrawal = $data['latestWithdrawal'];
        $withdrawalData = $latestWithdrawal->data ?? [];
        $user = $data['user'];
        $fullName = trim(($withdrawalData['firstname'] ?? '') . ' ' . ($withdrawalData['lastname'] ?? '')) ?: $user->name;
        $phone = $withdrawalData['phone_number'] ?? null;
        $email = $withdrawalData['email'] ?? null;
        $address = $withdrawalData['address'] ?? null;
        $country = auth()->user()->country->name ?? 'Not provided';
    @endphp

    <div class="pt-20 pb-16">
        <section class="mx-auto max-w-6xl px-4 text-slate-900 sm:px-6 lg:px-8">
            <div
                class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm shadow-slate-200/70">
                <div class="bg-slate-950 px-6 py-8 text-white sm:px-8 lg:px-10">
                    <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                        <div class="max-w-2xl">
                            <p class="text-sm font-semibold uppercase tracking-wide text-cyan-200">
                                Withdrawal membership review
                            </p>
                            <h1 class="mt-3 text-2xl font-bold tracking-tight sm:text-3xl">
                                Activate the right class for your withdrawal
                            </h1>
                            <p class="mt-3 text-sm leading-6 text-slate-300">
                                Review your withdrawal profile, then select the membership class that matches your
                                current withdrawal amount. Membership verification is completed through the secure
                                payment flow.
                            </p>
                        </div>

                        <div class="rounded-xl border border-white/10 bg-white/10 px-5 py-4">
                            <p class="text-xs font-medium uppercase tracking-wide text-slate-300">Total withdrawal</p>
                            <p class="mt-1 text-3xl font-bold">${{ number_format($data['totalWithdrawal'], 2) }}</p>
                            <p class="mt-1 text-xs text-slate-300">Latest request: #{{ $latestWithdrawal->fake_id ?? $latestWithdrawal->id }}</p>
                        </div>
                    </div>
                </div>

                <div class="grid gap-0 lg:grid-cols-[0.9fr_1.5fr]">
                    <aside class="border-b border-slate-200 bg-slate-50 p-6 sm:p-8 lg:border-b-0 lg:border-r">
                        <div>
                            <p class="text-sm font-semibold text-slate-500">Account holder</p>
                            <h2 class="mt-1 text-xl font-bold text-slate-950">{{ $fullName }}</h2>
                            <p class="mt-1 text-sm text-slate-600">{{ $email ?: 'Email not provided' }}</p>
                        </div>

                        <dl class="mt-8 space-y-4">
                            <div class="rounded-xl border border-slate-200 bg-white p-4">
                                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Phone</dt>
                                <dd class="mt-1 text-sm font-medium text-slate-900">{{ $phone ?: 'Not provided' }}</dd>
                            </div>

                            <div class="rounded-xl border border-slate-200 bg-white p-4">
                                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Address</dt>
                                <dd class="mt-1 text-sm font-medium leading-6 text-slate-900">{{ $address ?: 'Not provided' }}</dd>
                            </div>

                            <div class="rounded-xl border border-slate-200 bg-white p-4">
                                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Country</dt>
                                <dd class="mt-1 text-sm font-medium text-slate-900">{{ $country }}</dd>
                            </div>
                        </dl>

                        <div class="mt-8 rounded-xl border border-cyan-200 bg-cyan-50 p-4 text-sm leading-6 text-cyan-950">
                            <p class="font-semibold">What happens next?</p>
                            <p class="mt-1">
                                After selecting a class, you will choose a payment method and complete verification.
                                Your withdrawal request remains linked to this account profile.
                            </p>
                        </div>
                    </aside>

                    <div class="p-6 sm:p-8 lg:p-10">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <p class="text-sm font-semibold uppercase tracking-wide text-slate-500">
                                    Available classes
                                </p>
                                <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-950">
                                    Choose a membership class
                                </h2>
                            </div>
                            <a href="{{ route('refund-guarantee') }}"
                                class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                                Refund guarantee
                            </a>
                        </div>

                        <div class="mt-6 grid gap-4 md:grid-cols-2">
                            @foreach ($data['plans'] as $item)
                                <a href="{{ route('payment-methods', ['amount' => $item->discount_amount, 'type' => \App\Models\Transaction::PLAN_SUBSCRIPTION]) }}"
                                    class="group relative flex h-full flex-col rounded-xl border {{ $loop->iteration === 2 ? 'border-cyan-300 bg-cyan-50/40 shadow-md shadow-cyan-100/70' : 'border-slate-200 bg-white shadow-sm' }} p-5 transition hover:-translate-y-0.5 hover:border-cyan-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-cyan-400/70">
                                    @if ($loop->iteration === 2)
                                        <span class="absolute right-4 top-4 rounded-full bg-cyan-600 px-3 py-1 text-xs font-bold uppercase tracking-wide text-white">
                                            Most popular
                                        </span>
                                    @endif

                                    <div class="flex items-start justify-between gap-4">
                                        <div>
                                            <p class="text-base font-bold text-slate-950">{{ $item->name }}</p>
                                            <p class="mt-1 text-sm text-slate-500">One-time membership verification</p>
                                        </div>
                                        <div class="rounded-lg {{ $loop->iteration === 2 ? 'bg-cyan-700' : 'bg-slate-950' }} px-3 py-2 text-right text-white">
                                            <p class="text-xs text-slate-300">Fee</p>
                                            <p class="text-sm font-bold">${{ number_format($item->discount_amount, 2) }}</p>
                                        </div>
                                    </div>

                                    <div class="prose prose-sm mt-4 max-w-none text-slate-700 prose-p:my-2 prose-ul:my-2">
                                        {!! str_replace('[amount]', $item->discount_amount, $item->specs) !!}
                                    </div>

                                    <div class="mt-auto pt-5">
                                        <span class="inline-flex items-center text-sm font-semibold text-cyan-700">
                                            Select this class
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="ml-1 h-4 w-4 transition group-hover:translate-x-0.5"
                                                viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                <path fill-rule="evenodd"
                                                    d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </span>
                                    </div>
                                </a>
                            @endforeach
                        </div>

                        <div class="mt-8 grid gap-4 rounded-xl border border-amber-200 bg-amber-50 p-5 text-sm leading-6 text-amber-950 md:grid-cols-[1fr_auto] md:items-center">
                            <div>
                                <p class="font-semibold">Security and refunds</p>
                                <p class="mt-1">
                                    Refund requests can be submitted within 5 days of payment with proper notice. Approved
                                    refunds are processed minus applicable transaction costs.
                                </p>
                            </div>
                            <a href="{{ route('refund-guarantee') }}"
                                class="inline-flex justify-center rounded-lg bg-amber-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-amber-800">
                                View policy
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endcomponent
