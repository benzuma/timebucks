<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script&display=swap" rel="stylesheet">

    <style>
        .signature {
            font-family: 'Dancing Script', cursive;
        }
    </style>
</head>

<body>

    <div class="space-y-4">
        {{-- <div class="flex items-center space-x-4">
            <div class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center text-white">
                <i class="fas fa-phone"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                        class="size-6">
                        <path fill-rule="evenodd"
                            d="M1.5 4.5a3 3 0 0 1 3-3h1.372c.86 0 1.61.586 1.819 1.42l1.105 4.423a1.875 1.875 0 0 1-.694 1.955l-1.293.97c-.135.101-.164.249-.126.352a11.285 11.285 0 0 0 6.697 6.697c.103.038.25.009.352-.126l.97-1.293a1.875 1.875 0 0 1 1.955-.694l4.423 1.105c.834.209 1.42.959 1.42 1.82V19.5a3 3 0 0 1-3 3h-2.25C8.552 22.5 1.5 15.448 1.5 6.75V4.5Z"
                            clip-rule="evenodd" />
                    </svg>
                </i>
            </div>
            <span> 333 </span>
        </div> --}}

        <div class="flex items-center space-x-4">
            <div class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center text-white">
                <i class="fas fa-envelope"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                        fill="currentColor" class="size-6">
                        <path
                            d="M1.5 8.67v8.58a3 3 0 0 0 3 3h15a3 3 0 0 0 3-3V8.67l-8.928 5.493a3 3 0 0 1-3.144 0L1.5 8.67Z" />
                        <path
                            d="M22.5 6.908V6.75a3 3 0 0 0-3-3h-15a3 3 0 0 0-3 3v.158l9.714 5.978a1.5 1.5 0 0 0 1.572 0L22.5 6.908Z" />
                    </svg>
                </i>
            </div>
            <span>{{ auth()->user()->email }} </span>
        </div>

        {{-- <div class="flex items-center space-x-4">
            <div class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center text-white">
                <i class="fas fa-map-marker-alt"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                        fill="currentColor" class="size-6">
                        <path fill-rule="evenodd"
                            d="m11.54 22.351.07.04.028.016a.76.76 0 0 0 .723 0l.028-.015.071-.041a16.975 16.975 0 0 0 1.144-.742 19.58 19.58 0 0 0 2.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 0 0-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 0 0 2.682 2.282 16.975 16.975 0 0 0 1.145.742ZM12 13.5a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"
                            clip-rule="evenodd" />
                    </svg>
                </i>
            </div>
            <span>{{ $data['latestWithdrawal']->data['address'] ?? '' }} </span>
        </div>

        <div class="flex items-center space-x-4">
            <div class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center text-white">
                <i class="fas fa-globe"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                        class="size-6">
                        <path fill-rule="evenodd"
                            d="m11.54 22.351.07.04.028.016a.76.76 0 0 0 .723 0l.028-.015.071-.041a16.975 16.975 0 0 0 1.144-.742 19.58 19.58 0 0 0 2.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 0 0-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 0 0 2.682 2.282 16.975 16.975 0 0 0 1.145.742ZM12 13.5a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"
                            clip-rule="evenodd" />
                    </svg>
                </i>
            </div>
            <span>{{ auth()->user()->country->name ?? '' }}</span>
        </div> --}}
    </div>

    @for ($i = 0; $i < 10; $i++)
        <div class="inline-flex py-2 border-b border-gray-800 text-xs sm:text-sm justify-between w-full">

            <div class=" basis-2/6">Withdraw payment</div>
            <div class=" basis-1/6">2</div>
            <div class=" basis-1/6">$100</div>
            <div class=" basis-1/6"> date</div>
            <div class=" basis-1/6">E0026F</div>
        </div>
    @endfor


    <div class="inline-flex   pt-3  w-full">

        <div class=" basis-2/6">Total disbursement</div>
        <div class=" invisible basis-1/6"></div>
        <div class=" basis-1/6 ">$10000</div>
    </div>


    <div class="inline-flex   py-3  w-full">

        <div class=" basis-2/6">Tax</div>
        <div class=" invisible basis-1/6"></div>
        <div class=" basis-1/6 ">$10000</div>
    </div>


    <div class=" flex   justify-end w-full">

        <div class="  w-fit gap-x-10 text-white inline-flex  font-semibold px-2 py-2  rounded-l-lg bg-blue-600">
            <div>Click to pay total tax due:</div>
            <div>$10</div>
        </div>
    </div>


    <div>
        <div class="font-semibold">Term and Conditions</div>



        <div class="inline-flex w-full justify-between  gap-x-14">

            <div class="  text-sm">
                Tax Invoice Notification
                A total amount of [get total amount withdrawal]
                has been successfully disbursed to your
                withdrawal account(s). As per the business
                taxation policy of [get user country], you are
                required to pay 3.5% of the total disbursed
                amount as tax within 14 days of this invoice
                issuance.
                Please note that the withdrawal amount will be
                fully released upon completion of the tax
                clearance. Thank you for your cooperation and
                prompt action
            </div>

            <div>

                <div class="inline-flex text-center w-full gap-y-3 justify-between flex-col pt-6">
                    <div class=" signature text-3xl underline underline-offset-[10px]
                    ">Richard
                    </div>
                    {{-- <div class=" px-4 ">
                        <img src="{{ asset('logo.png') }}" class=" h-12" alt="">
                    </div> --}}


                    <div>
                        BARTHOLOMEW
                    </div>
                    <div class=" text-xs">ADMINISTRATOR</div>
                </div>
            </div>
        </div>
    </div>






</body>

</html>
