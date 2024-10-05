<div x-show="$store.globalState.alternativePushData.paidButNotCompleted" x-transition>
    <div class=" min-h-screen w-full bg-gray-950 opacity-60 z-50 fixed">
    </div>
    <div class=" justify-between items-center    flex text-white  mx-auto p-4 rounded-md fixed h-screen w-full z-50">
        <div class=" tab-content  bg-gray-600 rounded-md  mx-auto w-full p-4 space-y-4 opacity-100  max-w-[500px]">
            <div class=" font-semibold">

            </div>
            <div>
                APS fee not completed. Please pay the balance of
                {{ number_format($alternativePushData['amountToPay'], 2) }}USD to access the Alternative
                Push
                System.
            </div>


            <div class="inline-flex  gap-x-2 justify-end w-full">

                <div class=" bg-gray-600 rounded-sm inline-flex  items-center justify-center px-4 py-2 text-sm "
                    x-on:click="$store.globalState.alternativePushData.modal=false">
                    <button href="#" type="submit" class="text-uppercase  "
                        @click="$store.globalState.alternativePushData.paidButNotCompleted = false">
                        <span class="button-text">CLOSE </span>
                    </button>
                </div>
                <a href="/payment/methods/1/{{ $alternativePushData['amountToPay'] }}/{{ App\Models\Transaction::ALTERNATIVE_PUSH }}?allowedMethods=crypto"
                    <button href="#" type="submit"
                    class="text-uppercase  text-white bg-blue-600 p-2 rounded-md  ">
                    <span class="button-text ">COMPLETE NOW
                        </button>
                </a>
            </div>
        </div>
    </div>
</div>
