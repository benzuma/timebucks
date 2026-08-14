<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name') }}</title>
    <meta name="description"
        content="{{ config('app.name') }} has the world’s largest collection of 4K and HD stock videos. Explore royalty-free footage cleared for use in film, TV, and social media.">
    <meta name="theme-color" content="#ffffff">

    {{-- Open Graph --}}
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Discover authentic, high quality content you can't find anywhere else." />
    <meta property="og:description" content="Explore our paid content, widen our sponsor view capacity and network." />
    <meta property="og:site_name" content="Circle Videos" />
    <meta property="og:url" content="{{ route('home') }}" />
    <meta property="og:image" content="{{ asset('logo.png') }}" />
    <meta property="og:image:type" content="image/png" />
    <meta property="og:image:height" content="200" />
    <meta property="og:image:width" content="200" />
    <meta property="og:image:alt" content="Logo for {{ config('app.name') }} Stock Video Site" />

    <link rel="icon" type="image/png" href="/favicon-32x32.png" sizes="32x32">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-indigo-50/30 text-gray-900 antialiased">

    {{-- Global Navigation --}}
    @include('components.shared.navigation')

    <main class="min-h-[60vh]">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    @if (!request()->routeIs(config('app.exclude-footer-routes')))
        @include('components.shared.footer')
    @endif

    {{-- Floating tickets icon (as-is) --}}
    @include('components.shared.tickets-icon')

    @include('components.shared.ticket-popup')


    @include('components.scripts')

</body>

</html>
