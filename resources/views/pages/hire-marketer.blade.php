@component('layouts.app')
    <div class="pt-12 pb-16 px-4 md:px-[5%] bg-white">
        {{-- Page Header --}}
        <header class="mx-auto max-w-6xl text-center">
            <h1 class="text-3xl font-bold tracking-tight text-gray-900">Hire a Marketer</h1>
            <p class="mx-auto mt-3 max-w-3xl text-sm leading-6 text-gray-600">
                Need help inviting friends to meet your withdrawal requirements? Choose a verified marketer plan below.
                Our team will complete your invite campaign within <span class="font-semibold text-gray-900">48 hours</span>.
            </p>
        </header>

        {{-- Plans Grid --}}
        <section class="mx-auto mt-10 max-w-6xl">
            <div class="grid gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
                @foreach ($data['prepaidPlans'] as $plan)
                    <article
                        class="group relative flex flex-col rounded-2xl bg-white/80 p-5 shadow-sm ring-1 ring-gray-200 transition-all hover:-translate-y-0.5 hover:shadow-md hover:ring-gray-300">
                        {{-- Status / Badge --}}
                        <div class="absolute right-4 top-4 flex items-center gap-1">
                            <span
                                class="rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold tracking-wide text-emerald-700 ring-1 ring-inset ring-emerald-200">
                                Verified
                            </span>
                            <span
                                class="rounded-full bg-amber-50 px-2 py-0.5 text-[10px] font-semibold tracking-wide text-amber-700 ring-1 ring-inset ring-amber-200">
                                Prepaid
                            </span>
                        </div>

                        {{-- Avatar / Brand --}}
                        <div class="mx-auto mb-4 h-24 w-24 overflow-hidden rounded-full ring-1 ring-gray-200">
                            <img src="{{ asset('/storage/' . $plan->image) }}" alt="{{ $plan->name }} marketer avatar"
                                class="h-full w-full object-cover" loading="lazy">
                        </div>

                        {{-- Title --}}
                        <h2 class="text-center text-lg font-semibold text-gray-900">
                            {{ $plan->name }}
                        </h2>

                        {{-- Price --}}
                        <div class="mt-1 text-center">
                            <div class="text-xs uppercase tracking-wide text-gray-500">Fixed Price</div>
                            <div class="text-2xl font-bold text-gray-900">
                                ${{ number_format($plan->amount, 2) }} <span
                                    class="text-sm font-medium text-gray-500">USD</span>
                            </div>
                        </div>

                        {{-- CTA --}}
                        <div class="mt-3 text-center">
                            <a href="{{ route('payment-methods', ['amount' => $plan->amount, 'type' => \App\Models\Transaction::REFERRAL_PLANS]) }}"
                                class="inline-flex w-full items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-400/70"
                                aria-label="Hire marketer for {{ number_format($plan->amount, 2) }} US dollars">
                                Hire Now
                            </a>
                        </div>


                        <div class="mt-3 text-center">
                            <a href="{{ config('app.telegram-care') }}"
                                class="inline-flex w-full items-center justify-center rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-400/70"
                                aria-label="Hire marketer for {{ number_format($plan->amount, 2) }} US dollars">
                                Contact telegram Support
                            </a>
                        </div>




                        {{-- Divider --}}
                        <div class="my-5 h-px w-full bg-gray-100"></div>

                        {{-- Specs --}}
                        <ul class="space-y-2.5 text-sm text-gray-700">
                            @foreach (explode(',', $plan->specs) as $item)
                                <li class="flex items-start gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="mt-0.5 h-4 w-4 flex-none text-emerald-600" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                                    </svg>
                                    <span>{{ trim($item) }}</span>
                                </li>
                            @endforeach
                        </ul>

                        {{-- Service Note --}}
                        <div
                            class="mt-5 rounded-lg bg-gray-50 p-3 text-center text-xs text-gray-600 ring-1 ring-inset ring-gray-100">
                            Delivery within <span class="font-medium text-gray-900">48 hours</span>. Progress visible in
                            your
                            <span class="font-medium text-gray-900">Friends</span> section.
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- Advisory --}}
        <section class="mx-auto mt-10 max-w-6xl">
            <div class="rounded-2xl border border-blue-100 bg-blue-50 p-4">
                <p class="text-sm leading-6 text-blue-900">
                    <span class="font-semibold">Pro tip:</span> For higher relevance and better conversion, consider hiring
                    a marketer from your region.
                    This is optional, but often improves campaign performance.
                </p>
            </div>
        </section>
    </div>
@endcomponent
