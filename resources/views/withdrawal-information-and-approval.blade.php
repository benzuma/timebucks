<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite(['resources/css/app.css'])
</head>

<body class=" bg-gray-100">
    <div class="flex flex-col">
        <div class="flex w-full">
            <div class=" bg-black px-3">
                <img src="{{ asset('sample-logo.png') }}" alt="">
            </div>
            <div
                class=" bg-green-900  w-full  inline-flex text-white text-sm justify-end items-end text-end pr-3 pb-3 ">
                <div>
                    <div>7036 Mulholland Dr</div>
                    <div>Los Angeles, CA 90068</div>
                    <div>Mulholland Drive</div>
                </div>
            </div>
        </div>
        <div class="bg-black py-2 pr-4 text-white text-end font-bold text-sm">
            {{-- {{ dd(session()->get('data')) }} --}}
            {{ session()->get('data')['details']['subject'] }} </div>
    </div>

    <div class="px-3 mt-16">

        <div>
            <div>To</div>
            <div class="text-green-900 font-semibold capitalize"> {{ session()->get('data')['details']['firstname'] }}
            </div>
            <div>{{ session()->get('data')['details']['address'] ?? '' }}</div>
            <div>Transaction ID: {{ session()->get('data')['details']['orderNumber'] ?? '' }}</div>
            <div> {{ now() }} </div>
        </div>


        <div class="font-semibold  pt-10 pb-4">
            Mrs. Cia Rodriguez
        </div>

        <div class="  text-sm  text-gray-950">
            <pre style="white-space: pre-wrap; word-wrap: break-word;" class="  font-sans bg-transparent text-gray-950">{{ session()->get('data')['details']['content'] }}</pre>
        </div>

        <div class="font-bold pt-6 pb-3">Sincerely,</div>

        <div class="font-bold">The Circle</div>

    </div>
</body>

</html>
