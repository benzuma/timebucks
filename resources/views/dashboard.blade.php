<x-app-layout>

    <div class="text-gray-300 pt-20">
    </div>
    <div class="px-2  text-gray-300">
        <div class="inline-flex w-full justify-between">
            <div>
                <div class="text-xs">Profit Value</div>
                <div class=" font-bold text-xl"> {{ number_format($data['user']->account->balance / 60, 2) }} </div>
                <div class="text-xs">
                    {{ number_format(($data['user']->account->balance * userConversionRate()) / 60, 2) . ' ' . userCurrency() }}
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

        <div class=" text-gray-300 inline-flex w-full justify-between pt-4">
            <div class="inline-flex w-fit  gap-x-4  ">

                <a href="{{ route('team') }}" class=" bg-slate-950 rounded-md px-3 py-2 text-gray-300 ">Friends</a>
                <a href="{{ route('sponsored-referrals') }}"
                    class="bg-slate-950 rounded-md px-3 py-2 text-gray-300">Hire Marketer</a>
            </div>
            <a href="{{ route('home') }}" class="bg-slate-950 rounded-md px-3 py-2 text-gray-300">Watch paid videos</a>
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
                                    d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
            <div class="">
                <div class="bg-slate-900 rounded-md text-gray-300 p-2">
                    <div class="inline-flex  justify-between w-full">
                        <div>
                            <div class=" text-xl"> {{ $data['transactions']->first()->date }}</div>
                            <div class="text-xs">Date withdrawn last</div>
                        </div>
                        <div class="p-2 bg-gray-600 w-fit h-fit rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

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
                                    d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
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
                                    d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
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
                                    d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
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
                                    d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>







        <div class=" pt-4">
            <div class=" text-lg">Recent Transactions</div>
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



        <div class="inline-flex gap-4 pt-6 ">

            <div class="bg-gray-700 space-y-4 text-gray-300 rounded-md p-2 text-center">
                <div
                    class="bg-slate-900 rounded-lg inline-flex w-full  h-max aspect-square items-center justify-center">

                    <img src="{{ asset('telegram.png') }}" class="   w-40" alt="">
                </div>
                <div>
                    <div>Telegram Channel</div>
                    <div>Live Updated on Telegram channel</div>
                    <hr class=" w-10 mx-auto my-3">
                    <button class=" rounded-md basic-border  border-red-300  py-1 px-4 ">JOIN NOW</button>
                </div>
            </div>

            <div class="bg-gray-700 space-y-4 text-gray-300 rounded-md p-2 text-center">
                <div
                    class=" bg-slate-900 rounded-lg inline-flex w-full  h-max aspect-square items-center justify-center">

                    <img src="{{ asset('watch-videos.png') }}" class="   w-40   " alt="">
                </div>
                <div>
                    <div>Telegram Channel</div>
                    <div>Live Updated on Telegram channel</div>
                    <hr class=" w-10 mx-auto my-3">
                    <button class=" rounded-md basic-border  border-red-300  py-1 px-4 ">JOIN NOW</button>
                </div>
            </div>
        </div>





    </div>



</x-app-layout>
