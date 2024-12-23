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



        <div class="inline-flex w-full">

            <div>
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

            </div>
        </div>
    </div>






</body>

</html>
