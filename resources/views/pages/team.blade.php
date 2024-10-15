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
                <div class=" text-sm text-blue-500">Copy</div>
            </div>
        </div>
        <script>
            function myFunction() {
                var copyText = document.getElementById("myInput");
                copyText.select();
                document.execCommand("copy");

                alert('Copied ' + copyText.value)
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
        <div class=" space-y-4">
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
                <div class="font-bold">$0</div>
            </div>
        </div>
    </div>
@endcomponent
