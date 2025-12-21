@component('layouts.app')
    <form action="{{ route('post-credit-card-withdrawal') }}" method="post">
        @csrf

        <div class="mx-auto w-full max-w-3xl pt-20 pb-16 px-4">
            {{-- Page header --}}
            <header class="mb-6">
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">Withdraw to Credit / Debit Card</h1>
                <p class="mt-1 text-sm text-gray-600">
                    Complete the form below to request a payout to your card. We’ll review and process your request
                    promptly.
                </p>
            </header>

            {{-- Success flash --}}
            @session('success')
                <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session()->get('success') }}
                </div>
            @endsession




            @if (session()->has('comment_requirement'))
                @php
                    // Recommended: pass from controller
                    $commentedSoFar = (int) ($commentedSoFar ?? (session('commented_so_far') ?? 0));
                    $required = 10;
                @endphp

                <div x-data="{
                    required: {{ $required }},
                    commented: {{ $commentedSoFar }},
                    get remaining() { return Math.max(0, this.required - this.commented) },
                    get done() { return this.commented >= this.required },
                    get progressLabel() { return `${Math.min(this.commented, this.required)}/${this.required}` },
                    dismiss: false,
                }" x-show="!dismiss" x-transition.opacity.duration.180ms role="alert"
                    class="mb-5 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex">
                        <!-- Accent bar (makes it look different from dark theme) -->
                        <div class="w-1.5 bg-gradient-to-b from-indigo-500 via-sky-500 to-fuchsia-500"></div>

                        <div class="flex-1 p-4 sm:p-5">
                            <div class="flex items-start gap-3">
                                <!-- Icon -->
                                <div
                                    class="mt-0.5 flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                        aria-hidden="true">
                                        <path d="M12 8v4" />
                                        <path d="M12 16h.01" />
                                        <path
                                            d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
                                    </svg>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <p class="text-sm font-semibold text-slate-900"
                                                x-text="done ? 'Requirement completed' : 'Action required'">
                                            </p>
                                            <p class="mt-0.5 text-xs text-slate-600"
                                                x-text="done
                                        ? 'Thanks! You can continue using all features normally.'
                                        : `Please comment on ${required} different videos to continue.`">
                                            </p>
                                        </div>

                                        <button type="button"
                                            class="rounded-lg px-2 py-1 text-xs font-semibold text-slate-500 hover:text-slate-800
                                       focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500/50"
                                            @click="dismiss = true">
                                            Dismiss
                                        </button>
                                    </div>

                                    <div class="mt-3 rounded-xl border border-slate-200 bg-slate-50 p-3">
                                        <div class="flex flex-wrap items-center gap-x-6 gap-y-1 text-xs text-slate-700">
                                            <div>
                                                Progress:
                                                <span class="font-semibold text-slate-900" x-text="progressLabel"></span>
                                            </div>

                                            <template x-if="!done">
                                                <div>
                                                    Remaining:
                                                    <span class="font-semibold text-slate-900" x-text="remaining"></span>
                                                </div>
                                            </template>

                                            <template x-if="done">
                                                <div class="inline-flex items-center gap-1 font-semibold text-emerald-700">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                    Completed
                                                </div>
                                            </template>
                                        </div>

                                        <!-- Progress bar -->
                                        <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-white">
                                            <div class="h-full rounded-full bg-gradient-to-r from-indigo-500 via-sky-500 to-fuchsia-500"
                                                :style="`width: ${Math.min(100, (commented / required) * 100)}%`"></div>
                                        </div>
                                    </div>

                                    <div class="mt-3 text-xs leading-5 text-slate-600">
                                        <p class="font-medium text-slate-800">
                                            Dear {{ explode(' ', auth()->user()->name)[0] }},
                                        </p>

                                        <p class="mt-1">
                                            To help maintain a high-quality community on {{ config('app.name') }},
                                            please leave a genuine comment on at least
                                            <span class="font-semibold text-slate-900" x-text="required"></span>
                                            different videos.
                                        </p>

                                        <p class="mt-2">
                                            Each comment must be on a different video and should be relevant to the content.
                                            Repeated, generic, or one-word comments may not be counted.
                                        </p>
                                    </div>

                                    <!-- Optional CTA row (makes it feel more "white UI") -->
                                    <div class="mt-4 flex flex-wrap items-center justify-between gap-2">
                                        <span class="text-[11px] text-slate-500">
                                            Tip: open any video and leave a meaningful comment.
                                        </span>

                                        <a href="{{ route('home') ?? '#' }}"
                                            class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-3 py-2 text-xs font-semibold text-white
                                       shadow-sm hover:bg-slate-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-900/30">
                                            Browse videos
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif


            {{-- Info banner --}}
            <div class="mb-6 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                To withdraw money to your credit card, please provide accurate details below.
            </div>

            {{-- Applicant meta --}}
            <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-xl border border-gray-200 bg-white p-4">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Applicant No.</dt>
                    <dd class="mt-1 font-medium text-gray-900">{{ auth()->user()->fake_id }}</dd>
                </div>
                <div class="rounded-xl border border-gray-200 bg-white p-4">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Date</dt>
                    <dd class="mt-1 font-medium text-gray-900">{{ now()->format('F jS, Y') }}</dd>
                </div>
            </div>

            {{-- Personal details --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-semibold text-gray-900">Personal details</h2>
                <p class="mt-1 text-xs text-gray-500">Only fill the blank spaces.</p>

                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="full_name" class="mb-1 block text-sm font-medium text-gray-700">Full name</label>
                        <input id="full_name" name="full_name" type="text" value="{{ old('full_name') }}"
                            placeholder="e.g., Jane Doe"
                            class="block w-full rounded-lg border-gray-300 bg-white text-gray-900 placeholder:text-gray-400 focus:border-gray-900 focus:ring-gray-900" />
                        <x-input-error :messages="$errors->get('full_name')" class="mt-2" />
                    </div>

                    <div>
                        <label for="email" class="mb-1 block text-sm font-medium text-gray-700">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}"
                            placeholder="name@example.com"
                            class="block w-full rounded-lg border-gray-300 bg-white text-gray-900 placeholder:text-gray-400 focus:border-gray-900 focus:ring-gray-900" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="sm:col-span-2">
                        <label for="address" class="mb-1 block text-sm font-medium text-gray-700">Home address</label>
                        <input id="address" name="address" type="text" value="{{ old('address') }}"
                            placeholder="Street, City, State/Region, ZIP/Postal Code"
                            class="block w-full rounded-lg border-gray-300 bg-white text-gray-900 placeholder:text-gray-400 focus:border-gray-900 focus:ring-gray-900" />
                        <x-input-error :messages="$errors->get('address')" class="mt-2" />
                    </div>

                    <div>
                        <label for="country" class="mb-1 block text-sm font-medium text-gray-700">Country</label>
                        <input id="country" name="country" type="text" value="{{ old('country') }}"
                            placeholder="e.g., United States"
                            class="block w-full rounded-lg border-gray-300 bg-white text-gray-900 placeholder:text-gray-400 focus:border-gray-900 focus:ring-gray-900" />
                        <x-input-error :messages="$errors->get('country')" class="mt-2" />
                    </div>

                    <div>
                        <label for="phone_number" class="mb-1 block text-sm font-medium text-gray-700">Phone
                            number</label>
                        <input id="phone_number" name="phone_number" type="text" value="{{ old('phone_number') }}"
                            placeholder="e.g., +1 555 012 3456"
                            class="block w-full rounded-lg border-gray-300 bg-white text-gray-900 placeholder:text-gray-400 focus:border-gray-900 focus:ring-gray-900" />
                        <x-input-error :messages="$errors->get('phone_number')" class="mt-2" />
                    </div>

                    <div class="sm:col-span-2">
                        <label for="id" class="mb-1 block text-sm font-medium text-gray-700">ID / Passport / License
                            number</label>
                        <input id="id" name="id" type="text" value="{{ old('id') }}"
                            placeholder="Enter your government ID number"
                            class="block w-full rounded-lg border-gray-300 bg-white text-gray-900 placeholder:text-gray-400 focus:border-gray-900 focus:ring-gray-900" />
                        <x-input-error :messages="$errors->get('id')" class="mt-2" />
                    </div>
                </div>

                {{-- Purpose --}}
                <fieldset class="mt-6">
                    <legend class="text-sm font-medium text-gray-900">Purpose of card</legend>
                    <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <label
                            class="flex cursor-pointer items-center gap-3 rounded-lg border border-gray-200 bg-white p-3 hover:border-gray-300">
                            <input type="radio" name="purpose" value="Online Investment"
                                class="h-4 w-4 border-gray-300 text-gray-900 focus:ring-gray-900"
                                {{ old('purpose') === 'Online Investment' ? 'checked' : '' }}>
                            <span class="text-sm text-gray-700">Online investment</span>
                        </label>
                        <label
                            class="flex cursor-pointer items-center gap-3 rounded-lg border border-gray-200 bg-white p-3 hover:border-gray-300">
                            <input type="radio" name="purpose" value="Profit withdrawal"
                                class="h-4 w-4 border-gray-300 text-gray-900 focus:ring-gray-900"
                                {{ old('purpose') === 'Profit withdrawal' ? 'checked' : '' }}>
                            <span class="text-sm text-gray-700">Profit withdrawal</span>
                        </label>
                    </div>
                    <x-input-error :messages="$errors->get('purpose')" class="mt-2" />
                </fieldset>

                {{-- Amount --}}
                <div class="mt-6">
                    <label for="amount" class="mb-1 block text-sm font-medium text-gray-700">Amount (USD)</label>
                    <input id="amount" name="amount" type="number" step="0.01" value="{{ old('amount') }}"
                        placeholder="e.g., 150.00"
                        class="block w-full rounded-lg border-gray-300 bg-white text-gray-900 placeholder:text-gray-400 focus:border-gray-900 focus:ring-gray-900" />
                    <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                </div>
            </div>

            {{-- Notes --}}
            <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="text-base font-semibold text-gray-900">Important notes</h3>
                <ol class="mt-3 list-decimal space-y-2 pl-5 text-sm text-gray-700">
                    <li>
                        Your card number, expiry date, and CVV will be required <span class="font-medium">after</span> your
                        withdrawal is assessed, verified, and approved.
                    </li>
                    <li>
                        Our cards can be used for shopping anywhere. You can also withdraw funds via services like Alchemy
                        Pay, Transak, MoonPay, Binance, etc., by purchasing cryptocurrency.
                    </li>
                    <li>
                        By submitting, you agree that funds will be sent to your specified card and should reflect instantly
                        once processed. Review card details on your dashboard after a successful withdrawal.
                    </li>
                </ol>
            </div>

            {{-- Submit --}}
            <div class="mt-8 flex">
                <button type="submit"
                    class="inline-flex w-full items-center justify-center rounded-lg bg-gray-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-900/70 sm:w-auto">
                    Withdraw now
                </button>
            </div>
        </div>
    </form>
@endcomponent
