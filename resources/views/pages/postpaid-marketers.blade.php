<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=\, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class=" text-sm px-2 py-5">
    <div class="font-semibold text-base pb-4">Borrow marketing services with Amelia and withdraw your earnings.</div>

    <div class=" pb-3">
        <div>Need help promoting your referral link <a
                href="{{ auth()->user()->referral->link }}">{{ auth()->user()->referral->link }}</a> but short on
            funds? Hire Amelia now and pay later after your invites are successfully
            added to your account.</div>

        <div>The entire job will be completed within 48 hours. To verify your invites,
            simply visit the Friends page. Once the invites start engaging with content,
            you'll meet the requirements for withdrawal.</div>

        <div>By proceeding with this service, you agree to pay 140 USD after receiving
            your invites and withdrawing successfully. It's a quick and effective way to
            grow your account and unlock more opportunities!</div>
    </div>


    <div class="space-y-3 inline-flex flex-col">

        <div class="inline-flex items-center gap-x-2">
            <div
                class="bg-pink-400 h-10  rounded-full text-white font-semibold text-center inline-flex items-center justify-center w-10">
                1</div>

            <div>Accepts cryptocurrency and creditcard</div>
        </div>

        <div class="inline-flex items-center gap-x-2">
            <div
                class="bg-pink-400 h-10  rounded-full text-white font-semibold text-center inline-flex items-center justify-center w-10">
                2</div>

            <div>Allowed to market in any
                continent</div>
        </div>

        <div class="inline-flex items-center gap-x-2">
            <div
                class="bg-pink-400 h-10  rounded-full text-white font-semibold text-center inline-flex items-center justify-center w-10">
                3</div>

            <div>Able to market to 15 to 35
                persons per order</div>
        </div>

        <div class="inline-flex items-center gap-x-2">
            <div
                class="bg-pink-400 h-10  rounded-full text-white font-semibold text-center inline-flex items-center justify-center w-10">
                4</div>

            <div>Job takes 1 to 2 days
                maximum</div>
        </div>


        <div class="inline-flex items-center gap-x-2">
            <div
                class="bg-pink-400 h-10  rounded-full text-white font-semibold text-center inline-flex items-center justify-center w-10">
                5</div>

            <div>Able to give 2000 to 5000
                minutes view-time</div>
        </div>

        <div class=" text-pink-400">VERIFIED</div>

        <button class="bg-pink-500 font-seemibold   text-white px-2 py-1 rounded-md">CLICK TO HIRE
            {{ strtoupper($data['plan']->name) }}
            AND PAY 140USD LATER</button>
    </div>
</body>

</html>
