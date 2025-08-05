<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ session('data.details.subject') ?? 'Message' }} — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css'])

    <style>
        /* Print tweaks */
        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: #fff !important;
            }

            .sheet {
                box-shadow: none !important;
                border: 0 !important;
            }
        }
    </style>
</head>

@php
    $s = session('data') ?? [];
    $d = $s['details'] ?? [];
@endphp

<body class="bg-gray-100 text-gray-900">
    <!-- Toolbar (screen only) -->
    <div class="no-print sticky top-0 z-40 bg-white/80 backdrop-blur border-b border-gray-200">
        <div class="mx-auto max-w-4xl px-4 py-2 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <img src="{{ asset('logo.png') }}" alt="{{ config('app.name') }} logo" class="h-8 w-8 rounded">
                <span class="font-semibold text-sm">{{ config('app.name') }}</span>
            </div>
            <button onclick="window.print()"
                class="inline-flex items-center rounded-md bg-gray-900 px-3 py-1.5 text-sm font-semibold text-white hover:bg-gray-800">
                Print
            </button>
        </div>
    </div>

    <!-- Letter sheet -->
    <main class="mx-auto max-w-4xl px-4 py-8">
        <section class="sheet bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <!-- Header -->
            <header class="flex items-stretch">
                <div class="bg-black px-4 py-3 flex items-center">
                    <img src="{{ asset('logo.png') }}" alt="{{ config('app.name') }} logo" class="h-10 w-auto">
                </div>
                <div class="flex-1 bg-green-900 text-white">
                    <div class="h-full w-full flex items-end justify-end p-4 text-right text-sm leading-5">
                        <div>
                            <div>7036 Mulholland Dr</div>
                            <div>Los Angeles, CA 90068</div>
                            <div>Mulholland Drive</div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Subject bar -->
            <div class="bg-gray-900 text-white text-sm font-semibold px-4 py-2">
                {{ $d['subject'] ?? 'Subject' }}
            </div>

            <!-- Content -->
            <div class="px-5 sm:px-6 py-8 space-y-8">
                <!-- Meta: recipient + refs -->
                <div class="grid gap-2 text-sm">
                    <div class="text-gray-500">To</div>
                    <div class="font-semibold text-green-900 capitalize">
                        {{ $d['firstname'] ?? '' }} {{ $d['lastname'] ?? '' }}
                    </div>
                    <div class="text-gray-800">
                        {{ $d['address'] ?? '' }}
                    </div>

                    <div class="mt-3 grid gap-1 sm:grid-cols-2">
                        <div class="text-xs text-gray-500">
                            Transaction ID:
                            <span class="ml-1 font-medium text-gray-900">{{ $d['orderNumber'] ?? '—' }}</span>
                        </div>
                        <div class="text-xs text-gray-500 sm:text-right">
                            Date:
                            <span class="ml-1 font-medium text-gray-900">{{ now()->format('F j, Y g:i A') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Greeting -->
                @if (!empty($d['recipient_title']) || !empty($d['recipient_name']))
                    <div class="font-semibold">
                        {{ trim(($d['recipient_title'] ?? '') . ' ' . ($d['recipient_name'] ?? '')) }}
                    </div>
                @else
                    <div class="font-semibold">Dear {{ $d['firstname'] ?? 'Customer' }},</div>
                @endif

                <!-- Body -->
                <div class="text-sm leading-relaxed text-gray-900">
                    <pre class="whitespace-pre-wrap break-words font-sans text-sm bg-transparent text-gray-900">
{{ $d['content'] ?? '' }}</pre>
                </div>

                <!-- Closing -->
                <div class="space-y-1">
                    <div class="font-semibold pt-4">Sincerely,</div>
                    <div class="font-semibold">{{ config('app.name', 'The Circle') }}</div>
                </div>
            </div>
        </section>
    </main>
</body>

</html>
