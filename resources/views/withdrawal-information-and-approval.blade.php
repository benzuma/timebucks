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
                    <div>123-456-7890</div>
                    <div>123-456-7890</div>
                    <div>123 Anywhere St., Any City</div>
                </div>
            </div>
        </div>
        <div class="bg-black py-2 pr-4 text-white text-end font-bold">
            WITHDRAWAL INFORMATION AND APPROVAL
        </div>
    </div>

    <div class="px-3 mt-16">

        <div>
            <div>To</div>
            <div class="text-green-900 font-semibold capitalize">James Mon</div>
            <div>Address</div>
            <div>Transaction ID: 33444555</div>
            <div>Current dates and time</div>
        </div>


        <div class="font-semibold  pt-10 pb-4">
            Mrs. Cia Rodriguez
        </div>

        <div class=" text-sm  prose  text-gray-950">

            <p>
                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut
                labore et dolore magna aliqua. Eget nunc lobortis mattis aliquam faucibus purus. Tincidunt
                praesent semper feugiat nibh. Mi proin sed libero enim sed faucibus turpis. Tempor id eu nisl
                nunc mi. Suscipit adipiscing bibendum est ultricies integer. Mattis nunc sed blandit libero
                volutpat sed.
            </p>

            <p>
                Ac ut consequat semper viverra nam. Adipiscing bibendum est ultricies integer quis auctor elit
                sed vulputate. Elit ut aliquam purus sit. Morbi enim nunc faucibus a pellentesque sit amet
                porttitor. Sem fringilla ut morbi tincidunt augue interdum. Ac turpis egestas sed tempus urna et
                pharetra. Ullamcorper dignissim cras tincidunt lobortis feugiat vivamus at augue eget
            </p>

            <p>Tempor commodo ullamcorper a lacus. Et tortor at risus viverra adipiscing. Urna condimentum
                mattis pellentesque id nibh tortor id aliquet. Malesuada fames ac turpis egestas sed tempus
                urna. Gravida quis blandit turpis cursus in hac habitasse platea. Morbi tempus iaculis urna id
                volutpat lacus. Auctor elit sed vulputate mi sit.</p>

        </div>

        <div class="font-bold pt-6 pb-3">Sincerely,</div>

        <div class="font-bold">The Circle</div>

    </div>
</body>

</html>
