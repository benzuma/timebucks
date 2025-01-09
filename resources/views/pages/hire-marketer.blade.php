@component('layouts.app')
    <div class="   pt-20 pb-10 px-2 md:px-[5%]">

        <div class="bg-white  rounded-lg  text-center">

            <h1 class="text-3xl font-bold mb-4">Hire a Marketer</h1>
            <p class="text-gray-700 mb-4">
                Having trouble in referring friends to help with your account withdrawal requirements? Think no more. Our
                marketers got you covered. All you need to do is to select a suitable marketer from the list below, and you
                will have the work of inviting friends done within sure 48 hours.
            </p>
        </div>

        <div class="space-y-8">
            @if ($data['postpaidPlans']->count())
                <div>
                    <div class="font-semibold pb-2">Postpaid</div>
                    <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach ($data['postpaidPlans'] as $plan)
                            <div class=" grid gap-2">
                                <!-- Card 1 -->
                                <div class="bg-yellow-200 rounded-lg p-6 text-center relative">
                                    <div
                                        class="w-20 h-20 rounded-full border-4 overflow-hidden border-dashed border-yellow-500 mx-auto mb-4">
                                        <img src="{{ asset('/storage/' . $plan->image) }}" class=" h-full w-full"
                                            alt="">
                                    </div>
                                    <h2 class="text-xl font-semibold mb-4">{{ $plan->name }}</h2>
                                    <a href="{{ route('postpaid-marketer', ['id' => $plan->id]) }}">
                                        <button class="bg-blue-200 rounded-lg px-6 py-2 shadow-lg">Click to hire at :
                                            {{ $plan->amount }}
                                            USD</button>
                                    </a>
                                    <div
                                        class="absolute bottom-[-20px] left-1/2 transform -translate-x-1/2 text-2xl text-black">
                                        ↓
                                    </div>
                                    <div class="w-full flex">
                                        <ul class="text-left text-gray-700 mt-8 space-y-2 mx-auto">
                                            @foreach (explode(',', $plan->specs) as $item)
                                                <li>• {{ $item }} </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif


            <div>
                <div class="font-semibold pb-2">Prepaid</div>
                <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    @foreach ($data['prepaidPlans'] as $plan)
                        <div class=" grid gap-2">
                            <!-- Card 1 -->
                            <div class="bg-yellow-200 rounded-lg p-6 text-center relative">
                                <div
                                    class="w-20 h-20 rounded-full border-4 overflow-hidden border-dashed border-yellow-500 mx-auto mb-4">
                                    <img src="{{ asset('/storage/' . $plan->image) }}" class=" h-full w-full"
                                        alt="">
                                </div>
                                <h2 class="text-xl font-semibold mb-4">{{ $plan->name }}</h2>
                                <a
                                    href="{{ route('payment-methods', ['amount' => $plan->amount, 'type' => \App\Models\Transaction::REFERRAL_PLANS]) }}">
                                    <button class="bg-blue-200 rounded-lg px-6 py-2 shadow-lg">Click to hire at :
                                        {{ $plan->amount }}
                                        USD</button>
                                </a>
                                <div
                                    class="absolute bottom-[-20px] left-1/2 transform -translate-x-1/2 text-2xl text-black">
                                    ↓
                                </div>
                                <div class="w-full flex">

                                    <ul class="text-left text-gray-700 mt-8 space-y-2 mx-auto">
                                        @foreach (explode(',', $plan->specs) as $item)
                                            <li>• {{ $item }} </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>



        <div class=" mt-10">
            When selecting your marketer helper, it is advisable to select a
            marketer within your continent so that you may promote views among
            your continent and reach your targeted friends easily. Although, this
            is optional.
        </div>

    </div>

    {{-- </div> --}}
@endcomponent
