@component('layouts.app')
    <div class=" pt- pb-10 px-2 ">

        <div class="uppercase text-lg font-semibold text-gray-800">MY transactions</div>

        <div class=" space-y-3 text-gray-800">
            <div class=" inline-flex  flex-col w-full">
                <div class="inline-flex w-full  justify-between font-semibold">
                    <div>Type</div>
                    <div>Referral purchase</div>
                </div>
                <div class="inline-flex w-full  justify-between  text-gray-600 text-xs">
                    <div>Amount</div>
                    <div>usd 500</div>
                </div>
            </div>
            <div class="inline-flex w-full  justify-between ">
                <div>account</div>
                <div>00775555</div>
            </div>
            <div class="inline-flex w-full  justify-between ">
                <div>ID</div>
                <div>9986666</div>
            </div>
            <div class=" inline-flex  flex-col w-full">
                <div class="inline-flex w-full  justify-between font-semibold">
                    <div>Dates</div>
                    <div>10/4/2024</div>
                </div>
                <div class="inline-flex w-full  justify-between  text-gray-600 text-xs">
                    <div>method</div>
                    <div>Bank Transfer</div>
                </div>
            </div>
            <div class="inline-flex w-full  justify-between ">
                <div>status</div>
                <div>completed</div>
            </div>
            <hr>
        </div>



        <div class=" bg-[#252525] text-white p-4 rounded-md space-y-5 absolute bottom-2 w-full">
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
                    <div class=" text-gray-400">15 May 2024</div>
                </div>
            </div>

            <div class=" text-sm">
                <div class="inline-flex justify-between w-full">
                    <div>Withdraw1</div>
                    <div class=" ">$440.00</div>
                </div>
                <div class="inline-flex justify-between w-full">
                    <div>Withdraw1</div>
                    <div class=" ">$440.00</div>
                </div>
                <div class="inline-flex justify-between w-full">
                    <div>Withdraw1</div>
                    <div class=" ">$440.00</div>
                </div>
                <div class="inline-flex justify-between w-full">
                    <div>Withdraw1</div>
                    <div class=" ">$440.00</div>
                </div>
            </div>

            <div class="inline-flex justify-between font-semibold w-full">
                <div>Total</div>
                <div class=" ">$500.00</div>
            </div>
        </div>


    </div>
@endcomponent
