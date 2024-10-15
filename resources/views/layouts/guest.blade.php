<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title> {{ config('app.name') }} </title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <style>
        html,
        body {
            /* height: 100%; */
            /* Ensure the body takes up the full height */
            /* margin: 0; */
            /* Remove default margin */
        }

        body {
            margin: 0;
            /* Remove default margin */
            height: 100vh;
            /* Full height */
            background-image:
                linear-gradient(to right, transparent, rgba(0, 0, 101, 0.7)),
                url({{ asset('consulting.jpg') }});
            /* Add the overlay and image */
            background-size: cover;
            /* Cover the entire area */
            background-repeat: no-repeat;
            /* Prevent tiling */
            background-position: center;
            /* Center the image */
        }
    </style>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @component('components.styles')
    @endcomponent
</head>

<body class="font-sans text-gray-900 antialiased  min-h-screen">
    {{-- <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
        <div>
        </div> --}}

    {{-- <div class="overlay"></div> --}}


    <div class="inline-flex min-h-screen w-full justify-end items-center  sm:pr-[10%] px-2">

        {{-- <div class="  "> --}}

        {{-- <a href="/">
                <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
            </a> --}}
        <div class="w-full sm:max-w-md mt-6 px-6 py-4 h-fit bg-white shadow-md overflow-hidden sm:rounded-lg">
            {{ $slot }}
        </div>
        {{-- </div> --}}
    </div>
    {{-- </div> --}}
</body>

@component('components.scripts')
@endcomponent

</html>
