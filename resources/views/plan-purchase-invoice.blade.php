<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    @vite(['resources/js/app.js', 'resources/css/app.css'])
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script&display=swap" rel="stylesheet">

    <style>
        .signature {
            font-family: 'Dancing Script', cursive;
        }
    </style>
</head>

<body class=" bg-[#dfdbc6]">


    <script>
        const copy = (wallet) => {
            navigator.clipboard.writeText(wallet).then(() => {

                alert('Wallet address copied.')
            })
        }
    </script>

    <div class="bg-[#dfdbc6] p-8 rounded-lg   w-full inline-flex justify-between">
        <div>
            <h1 class="text-5xl font-bold text-blue-900">INVOICE</h1>
            <p class="mt-2 text-lg text-gray-700">Due {{ $data['account']->wallet_due }} </p>
        </div>
        <div class=" text-right">
            <p class="text-gray-900 text-lg">Invoice to</p>
            <p class="text-blue-900 font-bold text-lg">{{ $data['user']->name }}</p>
            <p class="text-gray-700"> {{ $data['user']->country->name ?? '' }} </p>
            <p class="text-gray-700">{{ request()->ip() }} </p>
        </div>
    </div>


    <div class=" py-6 bg-[#8b899d]"></div>

    <hr class=" mt-4  border-gray-800">

    <div class=" mt-6 px-4">
        <div class=" font-semibold">You can make payments to any of the following cryptocurrency
            addresses. Click the "Copy" button to safely copy the wallet address.
        </div>

        <div class="inline-flex  px-4 w-full flex-col gap-y-8 py-7">
            <div class="inline-flex w-full items-center justify-between">
                <div>
                    <span>USDT TRC20</span>
                    <span class=" text-xs">(Pay
                        {{ number_format(convertCurrency($data['amount'] + 2.6, 'USD', 'USDT')->amount, 2) }}
                        USDT)</span>

                    <div class=" text-xs text-gray-700">{{ $data['account']['payment_wallets']['USDTTRC20'] }}</div>
                </div>
                <div onclick="copy('{{ $data['account']['payment_wallets']['USDTTRC20'] }}')"> COPY </div>
            </div>

            <div class="inline-flex w-full items-center justify-between">
                <div>

                    <span>BTC</span>
                    <span class=" text-xs">(Pay
                        {{ number_format(convertCurrency($data['amount'] + 2.6, 'USD', 'BTC')->amount, 8) }} BTC)</span>

                    <div class=" text-xs text-gray-700">{{ $data['account']['payment_wallets']['BTC'] }}</div>
                </div>
                <div onclick="copy('{{ $data['account']['payment_wallets']['BTC'] }}')">COPY</div>
            </div>

            <div class="inline-flex w-full items-center justify-between">
                <div>
                    <span>ETHERIUM</span>
                    <span class=" text-xs">(Pay
                        {{ number_format(convertCurrency($data['amount'] + 2.6, 'USD', 'ETH')->amount, 7) }}
                        ETH)</span>

                    <div class=" text-xs text-gray-700">{{ $data['account']['payment_wallets']['ETH'] }}</div>
                </div>
                <div onclick="copy('{{ $data['account']['payment_wallets']['ETH'] }}')">COPY</div>
            </div>
        </div>

        <hr class="   border-gray-800">

        <div class=" grid grid-cols-2 w-full gap-x-4 justify-between pt-8">
            <div>
                <div class="font-bold">Amount to pay:</div>
                <div>Network deduction and
                    automatic approval cost</div>

            </div>
            <div>
                <div class="inline-flex justify-between w-full">
                    <div class="font-bold">
                        Subtotal
                    </div>
                    <div>${{ number_format($data['amount'], 2) }}</div>
                </div>

                <div class="inline-flex justify-between w-full">
                    <div class="font-bold">

                        Subtotal
                    </div>
                    <div> ${{ number_format(2.6, 2) }}</div>
                </div>

                <hr class=" border-gray-800 border-1">
                <div class="inline-flex justify-between w-full">
                    <div class="font-bold">
                        Total
                    </div>
                    <div class=" text-end">

                        <div> ${{ number_format($data['amount'] + 2.6, 2) }}</div>
                        <div>or</div>
                        <span> {{ number_format(convertCurrency($data['amount'] + 2.6, 'USD', 'USDT')->amount, 2) }}
                            USDT </span>
                        <div>or</div>
                        <div> {{ number_format(convertCurrency($data['amount'] + 2.6, 'USD', 'BTC')->amount, 8) }} BTC
                        </div>
                        <div>or</div>
                        <div> {{ number_format(convertCurrency($data['amount'] + 2.6, 'USD', 'ETH')->amount, 8) }} ETH
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
    <div class="py-6">

        <hr class="   border-gray-800">
    </div>

    <div class=" px-5">
        {{-- <span> {{ number_format(convertCurrency($data['amount'] + 2.6, 'USD', 'USDT')->amount, 2) }} USDT </span>
        <div> {{ number_format(convertCurrency($data['amount'] + 2.6, 'USD', 'BTC')->amount, 8) }} BTC </div>
        <div> {{ number_format(convertCurrency($data['amount'] + 2.6, 'USD', 'ETH')->amount, 8) }} ETH</div> --}}
        <div>

            The following invoice was issued on {{ $data['account']->wallet_gen }} and will expire on
            {{ $data['account']->wallet_due }}. If you wish to make your payment at a later date,
            a new invoice will be issued. Payments made using the cryptocurrency wallets shown above will be
            automatically approved. By proceeding with your payment, you accept and agree to the terms of the
            plan purchase and the automatic approval of the payment.
        </div>

        <div class="inline-flex w-full justify-between pt-6">
            <div class=" signature text-3xl underline underline-offset-[20px]
            ">Richard Malooh</div>
            <div class=" px-4 ">
                <img src="{{ asset('logo.png') }}" class=" h-12" alt="">
            </div>
        </div>
    </div>
</body>

</html>
