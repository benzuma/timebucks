<x-app-layout>



    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('dashboard', {
                data: @js($data),
                dashboardModal: true,
                closeModal() {
                    this.dashboardModal = false;
                },
                init() {
                    console.log(this.data.activeModal.colors)
                },
                callMethod(method) {
                    // console.log(method)
                    this[method]()
                }
            });
        });
    </script>


    <div class=" pt-20 pb-10">

        @if ($data['activeModal'])
            @component('components.dashboard.modal', ['data' => $data])
            @endcomponent
        @endif

        <div class="   px-2 text-white">
            <div class="bg-[#7d71f7] text-xs  rounded-tr-md rounded-bl-md p-4 py-6 ">
                <div>Total Balance</div>
                <div class="font-bold text-3xl py-6 inline-flex items-center gap-x-3">

                    <span>

                        ${{ number_format($data['account']->balance, 2) }}
                    </span>
                    <span class="text-xs">

                        ({{ number_format($data['account']->balance * $data['userConversionRate'], 2) }}
                        {{ $data['userCurrency'] }}
                        )
                    </span>
                </div>
                <div class="grid grid-cols-2 justify-between gap-y-3">
                    <div>Replenishment</div>
                    {{-- <div>Budget</div> --}}
                    <div>Income</div>
                    <div class=" inline-flex flex-col">
                        <div class="inline-flex gap-x-2">
                            <div class="text-gray-300">Watch time </div>
                            <div> {{ number_format($data['account']->watch_time / 60, 2) }} Mins</div>
                        </div>
                        <div class="inline-flex gap-x-2">
                            <div class="text-gray-300">Joined</div>
                            <div> {{ Carbon\Carbon::parse(auth()->user()->created_at)->format('F jS, Y') }} </div>
                        </div>

                        <div class="inline-flex gap-x-2">
                            <div class="text-gray-300">Last withdrawal</div>
                            <div>
                                {{ $data['latestWithdrawal'] ? Carbon\Carbon::parse($data['latestWithdrawal']->created_at)->format('F jS, Y') : '' }}
                            </div>
                        </div>
                    </div>

                    <div class=" inline-flex flex-col">
                        <div class="inline-flex gap-x-2">
                            <div class="text-gray-300">Monthly </div>
                            <div> ${{ number_format($data['totalEarnings'] / $data['months'], 2) }}</div>
                        </div>
                        <div class="inline-flex gap-x-2">
                            <div class="text-gray-300">Daily </div>
                            <div> ${{ number_format($data['totalEarnings'] / $data['days'], 2) }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-0.5">
                <a href="{{ route('home') }}">

                    <button class="bg-[#7d71f7] py-2 px-4 rounded-md w-full text-white ">Watch videos to earn
                    </button>
                </a>
            </div>
            <div class="pt-0.5">

                <a href="{{ route('withdraw') }}">
                    <button class="bg-[#7d71f7] py-2 px-4 rounded-md w-full text-white ">Withdraw my profits
                        now</button>
                </a>
            </div>

            <div class="pt-0.5">

                <a href="https://t.me/+6kemQQgeXzw3ZWU8">
                    <button class="bg-[#7d71f7] py-2 px-4 rounded-md w-full text-white ">Join telegram channel</button>
                </a>
            </div>

            {{-- <a href="{{ route('credit-card-withdrawal') }}"> --}}
            <div
                class=" bg-gradient-to-br from-[#7f73f7] text-white via-[#a89ef0] mt-5 to-[#8ed7f5] space-y-8 px-4 py-3 rounded-lg">
                <div class="inline-flex w-full items-center justify-between">

                    <img src="{{ asset('simcard2.png') }}" alt="" class=" h-10">
                    <div>THE CIRCLE</div>
                </div>

                <div class=" inline-flex w-full justify-between">
                    <div class="font-semibold text-xl">**** **** **** ****</div>
                    <div class="  text-lg"> {{ auth()->user()->name }} </div>
                </div>

                <div>
                    <div class="inline-flex w-full justify-between">
                        <div class="">CVC</div>
                        <div class="">Valid Through</div>
                    </div>

                    <div class="inline-flex w-full justify-between">
                        <div class="">***</div>
                        <div class="">03/2027</div>
                    </div>
                </div>
            </div>
            {{-- </a> --}}

            {{-- <div></div> --}}

            <div class="pt-0.5">
                <a href="{{ route('credit-card-withdrawal') }}">

                    <button class="bg-[#7d71f7] py-2 px-4 rounded-md w-full text-white ">Apply online credit card and
                        withdraw
                        profits</button>
                </a>
            </div>



            <div class="  bg-gradient-to-br   from-[#7f73f7] via-[#a99ff0]  mt-5 to-[#8dd9f5] p-4 rounded-lg">
                <div class="inline-flex justify-between w-full items-center">
                    <div class="text-lg">Payment History</div>
                    <div class=" text-xs">This Month</div>
                </div>

                <div class="grid grid-cols-4 pb-3 pt-8 textxs">
                    <div>Name</div>
                    <div class=" ">Date</div>
                    <div class=" ">Amount</div>
                    <div class=" ">Status</div>
                </div>
                @foreach ($data['transactions'] as $transaction)
                    <div class="grid grid-cols-4 ">
                        <div class=" flex-col inline-flex text-xs">
                            <div> {{ $transaction->type_text }} </div>
                            <div class=" text-xs">#{{ $transaction->fake_id }} </div>
                        </div>
                        <div class=" flex-col inline-flex text-xs ">
                            <div>{{ $transaction->date }}</div>
                            <div class=" text-xs"> {{ $transaction->time }} UTC</div>
                        </div>
                        <div class=" flex-col inline-flex text-xs ">
                            <div>$ {{ number_format($transaction->amount, 2) }}</div>
                            <div class=" text-xs">
                                <span class="text-xs">
                                    ({{ number_format($transaction->amount * $data['userConversionRate'], 2) }}
                                    {{ $data['userCurrency'] }})
                                </span>
                            </div>
                        </div>
                        <div class=" flex-col inline-flex text-xs ">
                            <button class=" p-1 text-xs  rounded-full" style="background: #a5a8f1">
                                {{ $transaction->status_text }} </button>
                            {{-- <div class=" text-xs">07:00 PM</div> --}}
                        </div>
                    </div>
                @endforeach
            </div>


            <div
                class=" from-[#7f73f7] via-[#a99ff0] bg-gradient-to-br rounded-lg  mt-5 to-[#8dd9f5]  space-y-3 text-white  py-4 px-3">
                <div class="font-semibold">Share Your referral Link
                </div>

                <div class="inline-flex w-full items-center justify-between border p-2  basic-border">
                    <div id="referalLink"> {{ auth()->user()->referral->link }} </div>
                    <div class=" text-sm cursor-pointer text-blue-500"
                        onclick="copy('{{ auth()->user()->referral->link }}')">Copy
                    </div>
                </div>
            </div>

            <script>
                function copy(text) {

                    navigator.clipboard.writeText(text).then(() => {

                        alert('Copied ' + text)
                    })
                }
            </script>
            <div class="inline-flex w-full gap-x-3 pt-5">
                <button class="bg-[#7d71f7] py-2 px-4 rounded-md w-full ">Transfer Points</button>
                <button class="bg-[#aaa0f0] py-2 px-4 rounded-md  w-full">Request</button>
            </div>




        </div>


    </div>

    <script type="text/javascript">
        document.addEventListener("DOMContentLoaded", function() {
            $('[data-countdown]').each(function() {
                var $this = $(this),
                    finalDate = $(this).data('countdown');

                var datetime = new Date(finalDate);
                $this.countdown(datetime, function(event) {
                    // console.log(event.offset.days, event.offset.hours, event.offset.minutes, event
                    //     .offset.seconds)

                    if (event.offset.days) {
                        $this.html(event.strftime('%DDays %HHours %MMins %SSecs'));
                    } else if (event.offset.hours) {
                        $this.html(event.strftime('%HHours %MMins %SSecs'));
                    } else if (event.offset.minutes) {
                        $this.html(event.strftime('%MMins %SSecs'));
                    } else if (event.offset.seconds) {
                        $this.html(event.strftime('%SSecs'));
                    } else if (!event.offset.seconds) {
                        $this.html(event.strftime('Soon'));
                    }
                });
            });
        })
    </script>

</x-app-layout>
