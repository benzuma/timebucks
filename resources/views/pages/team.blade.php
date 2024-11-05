@component('layouts.app')
    <div class="pt-20 pb-10 px-2 bg-[#f5f5f5] text-black w-full h-screen space-y-6">

        <div>

            <div class="font-bold uppercase text-2xl">
                Refer & earn
            </div>
            <div>Refer new customers! They’ll get 20% off their first order and you’ll take home 20% of their first purchase
                too.
                Learn More
            </div>

        </div>

        <div class="bg-white space-y-3 py-4 px-3">
            <div class="font-semibold">Share Your Unique Link
            </div>

            <div class="inline-flex w-full items-center justify-between border p-2  basic-border">
                <div> {{ auth()->user()->referral->link }} </div>
                <div class=" cursor-pointer" onclick="copy('{{ auth()->user()->referral->link }}')"
                    class=" text-sm text-blue-500">Copy</div>
            </div>
        </div>




        @foreach ($data['referrees'] as $item)
            <div class=" space-y-3 text-gray-800">
                <div class=" inline-flex  flex-col w-full">
                    <div class="inline-flex w-full  justify-between font-semibold">
                        <div>Type</div>
                        <div class=" capitalize "> {{ $item->user->name }} </div>
                    </div>
                    <div class="inline-flex w-full  justify-between  text-gray-600 text-xs">
                        <div>Country</div>
                        <div>{{ $item->user->country->name ?? '' }} </div>
                    </div>
                </div>
                {{-- <div class="inline-flex w-full  justify-between ">
                    <div>account</div>
                    <div>00775555</div>
                </div> --}}
                <div class="inline-flex w-full  justify-between ">
                    <div>Watch time</div>
                    <div>{{ number_format($item->user->account->watch_time / 60) }} Minutes</div>
                </div>
                {{-- <div class=" inline-flex  flex-col w-full">
                    <div class="inline-flex w-full  justify-between font-semibold">
                        <div>Dates</div>
                        <div> {{ $transaction->date }} </div>
                    </div>
                    <div class="inline-flex w-full  justify-between  text-gray-600 text-xs">
                        <div>Method</div>
                        <div> {{ $transaction->method }} </div>
                    </div>
                </div>
                <div class="inline-flex w-full  justify-between ">
                    <div>Status</div>
                    <div>{{ $transaction->status_text }}</div>
                </div> --}}

                <div class="">

                    <hr>
                </div>
            </div>
        @endforeach


        <script>
            function copy($text) {
                navigator.clipboard.writeText($text);
            }
        </script>

        {{-- <div class="bg-white space-y-3 py-4 px-3">
            <div class="font-semibold">Generate A Custom Link

            </div>
            <div>Visit any {{config('app.name')}}page, copy the URL in your browser bar, and paste it in the box below to create a
                personalized referral link. Get ideas for <a href="">

                    where to share.
                </a>

            </div>

            <div class="inline-flex w-full items-center justify-between border p-2  basic-border">
                <div> {{ auth()->user()->referral->link }} </div>
                <div class=" text-sm text-blue-500">Copy</div>
            </div>

            <div class="inline-flex w-full">
                <input type="text" placeholder=" Enter any {{config('app.name')}}URL here" class=" w-full">
                <button class=" bg-black text-white px-5">Submit</button>
            </div>
        </div> --}}

        <hr>
        <div class=" space-y-4  pb-10">
            <div class="space-y-2 basic-border text-center py-2 bg-white  border-gray-200">
                <div class=" font-semibold text-gray-500">TOTAL REFERRALS JOINED</div>
                <div class="font-bold"> {{ $data['referrees']->count() }} </div>
            </div>

            {{-- <div class="space-y-2 basic-border text-center py-2 bg-white  border-gray-200">
                <div class=" font-semibold text-gray-500">TOTAL REFERRAL TRANSACTIONS

                </div>
                <div class="font-bold">0</div>
            </div> --}}
            <div class="space-y-2 basic-border text-center py-2 bg-white  border-gray-200">
                <div class=" font-semibold text-gray-500">TOTAL REFERRAL EARNINGS

                </div>
                <div class="font-bold">
                    ${{ number_format(($data['referrees']->sum('user.account.watch_time') / 60) * 0.75 * 0.3, 2) }}
                </div>
            </div>

            <div class="space-y-2 basic-border text-center py-2 bg-white  border-gray-200">
                <div class=" font-semibold text-gray-500">TOTAL REFERRAL WATCH TIME

                </div>
                <div class="font-bold">
                    {{ number_format($data['referrees']->sum('user.account.watch_time') / 60, 2) }} Minutes
                </div>
            </div>
        </div>
    </div>
@endcomponent
