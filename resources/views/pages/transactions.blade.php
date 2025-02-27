@component('layouts.app')
    <div class=" px-2  pb-5 pt-20">

        <div class="uppercase text-lg font-semibold text-gray-300">MY transactions</div>


        @foreach ($data['transactions'] as $transaction)
            <div class=" space-y-3 text-gray-300">
                <div class=" inline-flex  flex-col w-full">
                    <div class="inline-flex w-full  justify-between font-semibold">
                        <div>Type</div>
                        <div class=" capitalize "> {{ $transaction->type_text }} </div>
                    </div>
                    <div class="inline-flex w-full  justify-between  text-gray-400 text-xs">
                        <div>Amount</div>
                        <div>$ {{ number_format($transaction->amount, 2) }} </div>
                    </div>
                </div>
                {{-- <div class="inline-flex w-full  justify-between ">
                    <div>account</div>
                    <div>00775555</div>
                </div> --}}
                <div class="inline-flex w-full  justify-between ">
                    <div>ID</div>
                    <div>{{ $transaction->fake_id }}</div>
                </div>
                <div class=" inline-flex  flex-col w-full">
                    <div class="inline-flex w-full  justify-between font-semibold">
                        <div>Dates</div>
                        <div> {{ $transaction->date }} </div>
                    </div>
                    <div class="inline-flex w-full  justify-between  text-gray-400 text-xs">
                        <div>Method</div>
                        <div> {{ $transaction->method }} </div>
                    </div>
                </div>
                <div class="inline-flex w-full  justify-between ">
                    <div>Status</div>
                    <div>{{ $transaction->status_text }}</div>
                </div>

                <div class="pb-4">

                    <hr>
                </div>
            </div>
        @endforeach


        <div class="pb-20">

            <div class=" bg-[#252525] text-white p-4 rounded-md space-y-5  mt-20 bottom-2 w-full">
                <div>
                    <div class="inline-flex justify-between w-full items-center">
                        <div class="font-bold">Summary</div>
                        <div><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="white"
                                class="bi bi-three-dots" viewBox="0 0 16 16">
                                <path
                                    d="M3 9.5a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3m5 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3m5 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3" />
                            </svg></div>
                    </div>

                    <div class="inline-flex justify-between w-full text-sm">
                        <div>Showing withdrawals snce</div>
                        <div>Class</div>
                        <div class=" text-gray-400">
                            {{ $data['limitedTransactions']->last() ? $data['limitedTransactions']->last()->date : now()->format('F jS, Y') }}
                        </div>
                    </div>
                </div>

                <div class=" text-sm space-y-2">
                    @foreach ($data['limitedTransactions'] as $transaction)
                        <div class="inline-flex justify-between w-full">
                            <div> {{ $transaction->type_text }} </div>

                            @if (auth()->user()->account->active)
                                <button class="bg-green-600 font-semibold px-2 rounded-md text-xs">CLASSIFIED</button>
                            @else
                                <button class="bg-yellow-600 font-semibold px-2 rounded-md text-xs">UNCLASSIFIED</button>
                            @endif
                            <div class=" ">$ {{ number_format($transaction->amount, 2) }} </div>
                        </div>
                    @endforeach

                </div>

                <div class="inline-flex justify-between font-semibold w-full">
                    <div>Total</div>
                    <div class=" ">$ {{ number_format($data['limitedTransactions']->sum('amount'), 2) }} </div>
                </div>
            </div>
        </div>

    </div>
@endcomponent
