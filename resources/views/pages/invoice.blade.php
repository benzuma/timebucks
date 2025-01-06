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

    <div class=" px-2 py-2 bg-[#013064] inline-flex justify-between items-center w-full text-white">

        <div class=" bg-[#a21973] py-2  w-fit rounded-lg px-2">
            <img src="{{ asset('logo.png') }}" class=" h-20" alt="">
        </div>

        <div class=" text-end font ">
            <div class=" font-bold text-xl">
                INVOICE
            </div>
            <div>
                Invoice No : {{ $data['invoiceNo'] }}
            </div>
        </div>
    </div>
    <div class="inline-flex justify-between px-2 w-full py-4">
        <div>
            <div class="pb-3">
                <div>Invoice To</div>
                <div class=" font-bold text-3xl capitalize text-[#a21973]"> {{ auth()->user()->name }} </div>
            </div>

            <div class="space-y-4">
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
                <div class="flex items-center space-x-4">
                    <div class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center text-white">
                        <i class="fas fa-map-marker-alt"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                fill="currentColor" class="size-6">
                                <path fill-rule="evenodd"
                                    d="m11.54 22.351.07.04.028.016a.76.76 0 0 0 .723 0l.028-.015.071-.041a16.975 16.975 0 0 0 1.144-.742 19.58 19.58 0 0 0 2.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 0 0-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 0 0 2.682 2.282 16.975 16.975 0 0 0 1.145.742ZM12 13.5a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"
                                    clip-rule="evenodd" />
                            </svg>
                        </i>
                    </div>
                    <span>{{ auth()->user()->name }} </span>
                </div>
                {{-- <div class="flex items-center space-x-4">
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
        </div>

        <div class=" text-end inline-flex flex-col justify-between">
            <div>
                <div>Total Paid:</div>
                <div class=" font-bold text-3xl capitalize text-[#a21973]">
                    ${{ number_format($data['totalPaid'], 2) }} </div>
            </div>

            <div>Invoice Date : {{ now()->format('M d, Y') }} </div>

        </div>
    </div>
    <div class=" bg-[#013064] px-2 py-2 w-full text-white inline-flex justify-between font-semibold my-3">
        <div class=" basis-3/6">Description</div>
        {{-- <div class=" basis-1/6">Account</div> --}}
        <div class=" basis-1/6">Amount</div>
        <div class=" basis-1/6"> Date</div>
        <div class=" basis-1/6">Trx ID</div>
    </div>



    @foreach ($data['withdrawals'] as $item)
        <div class="inline-flex py-2 px-2 border-b border-gray-800 text-xs sm:text-sm justify-between w-full">
            <div class=" basis-3/6  capitalize"> {{ strtolower($item['type_text']) }} </div>
            {{-- <div class=" basis-1/6">$100</div> --}}
            <div class=" basis-1/6"> ${{ number_format($item['amount'], 2) }} </div>
            <div class=" basis-1/6"> {{ $item['date'] }} </div>
            <div class=" basis-1/6">{{ $item['code'] }}</div>
        </div>
    @endforeach


    <div class="inline-flex   pt-3  w-full px-2">

        <div class=" basis-2/6">Total disbursement</div>
        <div class=" invisible basis-1/6"></div>
        <div class=" basis-1/6 "> ${{ number_format($data['withdrawals']->sum('amount'), 2) }} </div>
    </div>



    <div class="inline-flex   py-3  w-full px-2">

        <div class=" basis-2/6">Tax</div>
        <div class=" invisible basis-1/6"></div>
        <div class=" basis-1/6 "> ${{ number_format($data['withdrawals']->sum('amount') * 0.04, 2) }}</div>
    </div>


    <div class=" flex   justify-end w-full">
        <a href="{{ route('payment-methods', ['amount' => $data['taxToBePaid'], 'type' => $data['transactionType']]) }}"
            class="  w-fit gap-x-10 text-white inline-flex  font-semibold px-2 py-2  rounded-l-lg  bg-[#013064]">
            <div>Click to pay total tax due:</div>
            <div> ${{ number_format($data['taxToBePaid'], 2) }} </div>
        </a>
    </div>


    <div class=" px-2 pt-4">
        <div class="font-semibold">Term and Conditions</div>
        <div class="inline-flex w-full flex-col sm:flex-row justify-between  gap-x-14">
            <div class="  text-sm">
                Tax Invoice Notification
                A total amount of ${{ number_format($data['withdrawals']->sum('amount'), 2) }}
                has been successfully disbursed to your
                withdrawal account(s). As per the business
                taxation policy of {{ auth()->user()->country->name ?? '' }}, you are
                required to pay 3.5% of the total disbursed
                amount as tax within 14 days of this invoice
                issuance.
                Please note that the withdrawal amount will be
                fully released upon completion of the tax
                clearance. Thank you for your cooperation and
                prompt action
            </div>

            <div>

                <div class="inline-flex text-center w-full gap-y-3 text-end justify-between flex-col pt-6">
                    <div class=" signature text-3xl underline underline-offset-[10px]
                    ">BARTHOLOMEW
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


    <div class="  py-2 bg-[#013064] inline-flex px-2 mt-10 justify-between items-center w-full text-white">
        <div class="  bg-[#a21973] py-2  w-[20%] rounded-lg px-2">
            {{-- <img src="{{ asset('logo.png') }}" class=" h-20" alt=""> --}}
        </div>

    </div>




</body>

</html>
