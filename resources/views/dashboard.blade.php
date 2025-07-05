<x-app-layout>


    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('dashboard', {
                data: @js($data),
                dashboardModal: true,
                webPushModal: false,
                closeModal() {
                    this.dashboardModal = false;
                },

                openWebPushModal() {
                    this.webPushModal = true;
                },
                init() {
                    console.log(this.data.activeModal.colors)
                    setTimeout(() => {
                        this.openWebPushModal()
                    }, 4000)
                },
                callMethod(method) {
                    this[method]()
                }
            });
        });
    </script>


    <div class="text-gray-300 pt-20">
    </div>
    @if ($data['activeModal'])
        @component('components.dashboard.modal', ['data' => $data])
        @endcomponent
    @endif
    <div class="px-2  text-gray-300">
        <div class="inline-flex w-full justify-between">
            <div class="  ">
                <div class="text-xs">Profit Value</div>
                <div class=" font-bold text-xl"> {{ number_format($data['user']->account->balance, 2) }} </div>
                <div class="text-xs">
                    {{ number_format($data['user']->account->balance * userConversionRate(), 2) . ' ' . userCurrency() }}
                </div>
            </div>
            <div>
                <div class="text-xs">Watch Time</div>
                <span class=" font-bold text-xl"> {{ number_format($data['user']->account->watch_time / 60, 2) }}
                </span> <span class=" text-xs">Mins</span>
            </div>
            <div>
                <div class="text-xs">Total Invites</div>
                <div class=" font-bold text-xl"> {{ $data['user']->referrees->count() }} </div>
            </div>
        </div>

        <div class=" text-gray-300 inline-flex w-full font-semibold  gap-4 flex-col sm:flex-row justify-between pt-4 ">
            <div class="inline-flex  w-full   gap-x-4  ">
                <div>
                    <a href="{{ route('team') }}"
                        class="    basic-border border-cyan-600  text-cyan-500 rounded-md px-3 py-2 shadow-inner shadow-cyan-500">Friends</a>
                </div>
                <div>
                    <a href="{{ route('sponsored-referrals') }}"
                        class="basic-border border-cyan-600  text-cyan-500 rounded-md px-3 py-2 shadow-inner shadow-cyan-500">Hire
                        Marketer</a>
                </div>
            </div>
            <div class=" w-full ">
                <a href="{{ route('home') }}"
                    class="basic-border border-cyan-600  text-cyan-500 rounded-md px-3 py-2  shadow-inner shadow-cyan-500">Watch
                    paid
                    videos</a>
            </div>
        </div>
        <div class=" pt-4 space-y-2">
            <div class="">
                <div class="bg-slate-900 rounded-md text-gray-300 p-2">
                    <div class="inline-flex  justify-between w-full">
                        <div>
                            <div class="text-xl"> {{ $data['user']->date }} </div>
                            <div class="text-xs">Joined at</div>
                        </div>
                        <div class="p-2 bg-gray-600 w-fit h-fit rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                            </svg>

                        </div>
                    </div>
                </div>
            </div>
            @isset($data['transactions']->first()->date)
                <div class="">
                    <div class="bg-slate-900 rounded-md text-gray-300 p-2">
                        <div class="inline-flex  justify-between w-full">
                            <div>
                                <div class=" text-xl"> {{ $data['transactions']->first()->date ?? '' }}</div>
                                <div class="text-xs">Date withdrawn last</div>
                            </div>
                            <div class="p-2 bg-gray-600 w-fit h-fit rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M6.75 2.994v2.25m10.5-2.25v2.25m-14.252 13.5V7.491a2.25 2.25 0 0 1 2.25-2.25h13.5a2.25 2.25 0 0 1 2.25 2.25v11.251m-18 0a2.25 2.25 0 0 0 2.25 2.25h13.5a2.25 2.25 0 0 0 2.25-2.25m-18 0v-7.5a2.25 2.25 0 0 1 2.25-2.25h13.5a2.25 2.25 0 0 1 2.25 2.25v7.5m-6.75-6h2.25m-9 2.25h4.5m.002-2.25h.005v.006H12v-.006Zm-.001 4.5h.006v.006h-.006v-.005Zm-2.25.001h.005v.006H9.75v-.006Zm-2.25 0h.005v.005h-.006v-.005Zm6.75-2.247h.005v.005h-.005v-.005Zm0 2.247h.006v.006h-.006v-.006Zm2.25-2.248h.006V15H16.5v-.005Z" />
                                </svg>

                            </div>
                        </div>
                    </div>
                </div>
            @endisset

            <div class="">
                <div class="bg-slate-900 rounded-md text-gray-300 p-2">
                    <div class="inline-flex  justify-between w-full">
                        <div>
                            <div class="text-xl"> $ {{ number_format($data['totalReferralEarnings'], 2) }} </div>
                            <div class="text-xs">Referral Earnings</div>
                        </div>
                        <div class="p-2 bg-gray-600 w-fit h-fit rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0 1 18 16.5h-2.25m-7.5 0h7.5m-7.5 0-1 3m8.5-3 1 3m0 0 .5 1.5m-.5-1.5h-9.5m0 0-.5 1.5m.75-9 3-3 2.148 2.148A12.061 12.061 0 0 1 16.5 7.605" />
                            </svg>

                        </div>
                    </div>
                </div>
            </div>

            <div class="">
                <div class="bg-slate-900 rounded-md text-gray-300 p-2">
                    <div class="inline-flex  justify-between w-full">
                        <div>
                            <div class="text-xl"> $ {{ number_format($data['totalWithdrawals'], 2) }} </div>
                            <div class="text-xs">Total withdrawn</div>
                        </div>
                        <div class="p-2 bg-gray-600 w-fit h-fit rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                            </svg>

                        </div>
                    </div>
                </div>
            </div>

            <div class="">
                <div class="bg-slate-900 rounded-md text-gray-300 p-2">
                    <div class="inline-flex  justify-between w-full">
                        <div>
                            <div class="text-xl"> $
                                {{ number_format(($data['totalWithdrawals'] + $data['account']->balance) / ($data['daysAfterRegister'] / 30), 2) }}
                            </div>
                            <div class="text-xs">Monthly Earnings</div>
                        </div>
                        <div class="p-2 bg-gray-600 w-fit h-fit rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                            </svg>

                        </div>
                    </div>
                </div>
            </div>

            <div class="">
                <div class="bg-slate-900 rounded-md text-gray-300 p-2">
                    <div class="inline-flex  justify-between w-full">
                        <div>

                            <div class="text-xl">
                                $
                                {{ number_format(($data['totalWithdrawals'] + $data['account']->balance) / $data['daysAfterRegister'], 2) }}

                            </div>
                            <div class="text-xs">Daily Earnings</div>
                        </div>
                        <div class="p-2 bg-gray-600 w-fit h-fit rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                            </svg>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class=" pt-4">
            <div class=" text-lg">My Recent Transactions</div>
            <div class="  space-y-2 ">
                @foreach ($data['transactions'] as $transaction)
                    <div class="bg-slate-900 rounded-md text-gray-300 p-2">
                        <div class="inline-flex  justify-between w-full items-center">
                            <div class=" inline-flex gap-x-3 items-center">
                                <div class="p-2 bg-gray-600 w-fit h-fit rounded-full">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-lg font-semibold">$ {{ number_format($transaction->amount, 2) }}
                                    </div>
                                    <div class="text-xs"> {{ $transaction->type_text }}</div>
                                </div>
                            </div>
                            <div>
                                <div class="text-xs text-end">{{ $transaction->status_text }}</div>
                                <div class="text-xs">{{ $transaction->date }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class=" grid sm:grid-cols-2 gap-4 lg:grid-cols-4  flex-wrap pt-6 ">

            <div class="bg-slate-800  space-y-4 text-gray-300 rounded-md p-2 text-center">
                <div
                    class=" bg-slate-900 rounded-lg inline-flex w-full  h-64 aspect-square items-center justify-center">

                    <img src="{{ asset('telegram.png') }}" class="   w-40" alt="">
                </div>
                <div>
                    <div>Telegram Channel</div>
                    <div>Live Updated on Telegram channel</div>
                    <hr class=" w-10 mx-auto my-3">
                    <a href="{{ config('app.telegram-channel') }}">
                        <button
                            class=" rounded-md basic-border   border-cyan-600 text-cyan-600 font-semibold shadow-inner shadow-cyan-600  py-1 px-4 ">JOIN
                            NOW</button>
                    </a>
                </div>
            </div>
            <div class="bg-slate-800  space-y-4 text-gray-300 rounded-md p-2 text-center">
                <div
                    class=" bg-slate-900 rounded-lg inline-flex w-full  h-64 aspect-square items-center justify-center">

                    <img src="{{ asset('watch-videos.png') }}" class="   w-40   " alt="">
                </div>
                <div>
                    <div>Paid videos</div>
                    <div class=" px-4">Watch paid videos</div>
                    <hr class=" w-10 mx-auto my-3">

                    <a href="{{ route('home') }}">

                        <button
                            class="  rounded-md basic-border   border-cyan-600 text-cyan-600 font-semibold shadow-inner shadow-cyan-600  py-1 px-4">VIEW
                            NOW</button>
                    </a>
                </div>
            </div>


            <div class="bg-slate-800  space-y-4 text-gray-300 rounded-md p-2 text-center">
                <div
                    class=" bg-slate-900 rounded-lg inline-flex w-full  h-64 aspect-square items-center justify-center">

                    <img src="{{ asset('withdraw.png') }}" class="   w-40   " alt="">
                </div>
                <div>
                    <div>Withdraw</div>
                    <div class=" px-4">Withdraw your earnings</div>
                    <hr class=" w-10 mx-auto my-3">

                    <a href="{{ route('withdraw') }}">

                        <button
                            class="  rounded-md basic-border   border-cyan-600 text-cyan-600 font-semibold shadow-inner shadow-cyan-600  py-1 px-4 ">VIEW
                            NOW</button>
                    </a>
                </div>
            </div>

            <div class=" bg-slate-800 space-y-4 text-gray-300 rounded-md p-2 text-center">
                <div
                    class=" bg-slate-900 rounded-lg inline-flex w-full  h-64 aspect-square items-center justify-center">

                    <img src="{{ asset('creditcard.png') }}" class="   w-40   " alt="">
                </div>
                <div>
                    <div>Credit Card withdraw</div>
                    <div class=" px-4">Withdraw your earnings</div>
                    <hr class=" w-10 mx-auto my-3">

                    <a href="{{ route('credit-card-withdrawal') }}">

                        <button
                            class="  rounded-md basic-border   border-cyan-600 text-cyan-600 font-semibold shadow-inner shadow-cyan-600  py-1 px-4 ">VIEW
                            NOW</button>
                    </a>
                </div>
            </div>
        </div>




        <div class=" pt-4">
            <div class=" text-lg">Live withdrawals</div>
            <div class="  space-y-2 ">
                @foreach ($data['recentTransactions'] as $transaction)
                    <div class=" basic-border  border-cyan-600    shadow-inner shadow-cyan-600   rounded-md  p-2">
                        <div class="inline-flex  justify-between w-full items-center">
                            <div class=" inline-flex gap-x-3 items-center">
                                <div class="p-2 bg-blue-900 w-fit h-fit rounded-full">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-lg font-semibold">
                                        {{ $transaction->data['amount'] }}
                                    </div>
                                    <div class="text-xs capitalize"> {{ $transaction->data['name'] }}</div>
                                </div>
                            </div>
                            <div>
                                <div class="text-xs text-end">{{ $transaction->data['country'] }}</div>
                                <div class="text-xs text-end">{{ $transaction->date }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>





    </div>


    <div class="py-6">

    </div>


</x-app-layout>
