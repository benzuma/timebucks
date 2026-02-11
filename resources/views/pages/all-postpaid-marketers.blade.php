@component('layouts.app')
    @php
        $plans = collect($data['plans'] ?? []);
    @endphp

    <section class="mx-auto max-w-7xl px-3 sm:px-6 lg:px-8 pt-20 pb-10">
        <!-- Header -->
        <div class="text-center max-w-3xl mx-auto">
            <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-gray-900">Hire a Marketer</h1>
            <p
                class="mt-2 inline-flex items-center gap-2 rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-200">
                <span class="h-1.5 w-1.5 rounded-full bg-indigo-600"></span> Postpaid service — pay after results
            </p>
            <p class="mt-4 text-sm sm:text-base leading-6 text-gray-600">
                Struggling to meet referral requirements for withdrawal? Choose a marketer below and let them handle it.
                Work is completed within <span class="font-semibold text-gray-900">48 hours</span>. You only pay
                <span class="font-semibold text-gray-900">after</span> you’ve benefited from the results.
            </p>
        </div>

        <!-- Plans Grid -->
        <div class="mt-10 grid gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
            @forelse ($plans as $plan)
                @php
                    $img = $plan->image ? asset('/storage/' . $plan->image) : asset('placeholder-avatar.png');
                    $specs = array_filter(array_map('trim', explode(',', (string) $plan->specs)));
                @endphp

                <article
                    class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <!-- Badge -->
                    <div class="absolute right-3 top-3">
                        <span
                            class="rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700 ring-1 ring-emerald-200">
                            48h Delivery
                        </span>
                    </div>

                    <!-- Avatar / Logo -->
                    <div
                        class="mx-auto mb-4 h-20 w-20 overflow-hidden rounded-full ring-2 ring-yellow-300 ring-offset-2 ring-offset-white">
                        <img src="{{ $img }}" alt="{{ $plan->name }} logo" class="h-full w-full object-cover">
                    </div>

                    <!-- Title -->
                    <h2 class="text-lg font-semibold text-gray-900 text-center">{{ $plan->name }}</h2>

                    <!-- Price (postpaid) -->
                    <div class="mt-2 text-center">
                        <span class="text-xs uppercase tracking-wide text-gray-500">Pay later</span>
                        <div class="text-xl font-bold text-gray-900">
                            ${{ number_format($plan->postpaid_amount, 2) }} <span
                                class="text-sm font-medium text-gray-500">USD</span>
                        </div>
                    </div>

                    <!-- CTA -->
                    <div class="mt-4">
                        <a href="{{ route('postpaid-marketer', ['id' => $plan->id]) }}"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-gray-900 px-3 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-gray-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-900">
                            Hire {{ $plan->name }}
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 4l1.41 1.41L8.83 10H20v2H8.83l4.58 4.59L12 18l-8-8 8-8z" />
                            </svg>
                        </a>
                    </div>



                    {{-- <div class="mt-3 text-center">
                        <a href="{{ config('app.telegram-referral-support') }}"
                            class="inline-flex w-full items-center justify-center rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-400/70">
                            Contact telegram Support
                        </a>
                    </div> --}}

                    <!-- Divider -->
                    <div class="my-5 h-px w-full bg-gray-100"></div>

                    <!-- Features -->
                    @if (!empty($specs))
                        <ul class="space-y-2 text-sm text-gray-700">
                            @foreach ($specs as $item)
                                <li class="flex items-start gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-4 w-4 text-emerald-600"
                                        viewBox="0 0 24 24" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M2.25 12a9.75 9.75 0 1119.5 0 9.75 9.75 0 01-19.5 0zm14.03-2.78a.75.75 0 10-1.06-1.06L10 13.38l-1.72-1.72a.75.75 0 10-1.06 1.06l2.25 2.25a.75.75 0 001.06 0l5.25-5.25z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <div class=" text-center text-sm pt-4">
                        <a href="{{ config('app.telegram-referral-support') }}">Contact marketing agent</a>
                    </div>

                </article>
            @empty
                <div class="sm:col-span-2 md:col-span-3 lg:col-span-4">
                    <div class="rounded-2xl border border-gray-200 bg-white p-8 text-center text-sm text-gray-600">
                        No plans available at the moment.
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Guidance -->
        <div class="mt-10 rounded-2xl border border-gray-200 bg-white p-5">
            <h3 class="text-sm font-semibold text-gray-900">Recommendation</h3>
            <p class="mt-2 text-sm text-gray-600">
                For best results, pick a marketer within your region/continent to reach your target audience more
                efficiently
                and encourage relevant views. This is optional but recommended.
            </p>
        </div>
    </section>
@endcomponent
