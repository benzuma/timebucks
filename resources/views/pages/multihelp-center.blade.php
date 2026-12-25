<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>MultiHelp Center — Book a Case</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="bg-slate-950 text-slate-100 antialiased">
    <div x-data="{ openFaq: null }">

        {{-- HEADER --}}
        <header class="sticky top-0 z-30 border-b border-white/10 bg-slate-950/80 backdrop-blur">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                <div class="inline-flex items-center gap-3">
                    <img src="{{ asset('logo.png') }}" class="h-10 rounded-md bg-white/95 p-1" alt="">
                    <div class="leading-tight">
                        <div class="text-sm font-bold uppercase tracking-widest text-white">
                            {{ config('app.name') }}</div>
                        <div class="text-[11px] font-medium text-slate-400">Resolution &amp; Payout Support</div>
                    </div>
                </div>

                <a href="https://multihelpcenter.online" target="_blank" rel="noopener"
                    class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-cyan-500 to-indigo-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-cyan-500/20 transition hover:from-cyan-400 hover:to-indigo-400">
                    Register &amp; Book
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4">
                        <path fill-rule="evenodd"
                            d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z"
                            clip-rule="evenodd" />
                    </svg>
                </a>
            </div>
        </header>

        {{-- HERO --}}
        <section class="relative overflow-hidden">
            <div class="pointer-events-none absolute -top-40 left-1/2 h-[32rem] w-[32rem] -translate-x-1/2 rounded-full bg-cyan-500/20 blur-3xl">
            </div>
            <div class="pointer-events-none absolute -bottom-40 right-0 h-[28rem] w-[28rem] rounded-full bg-indigo-500/20 blur-3xl">
            </div>

            <div class="relative mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
                <div class="mx-auto max-w-3xl text-center">
                    <span
                        class="inline-flex items-center gap-2 rounded-full border border-emerald-400/30 bg-emerald-400/10 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-emerald-300">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                        Tax clearance confirmed
                    </span>

                    <h1 class="mt-6 text-4xl font-bold leading-tight tracking-tight text-white sm:text-5xl">
                        The <span class="bg-gradient-to-r from-cyan-400 to-indigo-400 bg-clip-text text-transparent">MultiHelp
                            Center</span>
                    </h1>

                    <p class="mx-auto mt-5 max-w-2xl text-base leading-7 text-slate-300 sm:text-lg">
                        Your tax has been cleared successfully. To finalise the release of your withdrawal, one final
                        step remains: <span class="font-semibold text-white">booking a case with the MultiHelp
                            Center</span> for a live resolution meeting.
                    </p>

                    <div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
                        <a href="https://multihelpcenter.online" target="_blank" rel="noopener"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-cyan-500 to-indigo-500 px-6 py-3 text-base font-semibold text-white shadow-xl shadow-cyan-500/25 transition hover:from-cyan-400 hover:to-indigo-400 sm:w-auto">
                            Register &amp; Book a Live Meeting
                        </a>
                        <a href="#how-to-book"
                            class="inline-flex w-full items-center justify-center rounded-xl border border-white/15 bg-white/5 px-6 py-3 text-base font-semibold text-slate-200 transition hover:bg-white/10 sm:w-auto">
                            How booking works
                        </a>
                    </div>

                    <p class="mt-4 text-xs text-slate-400">
                        Opens the secure MultiHelp Center portal in a new tab · Available 24/7
                    </p>
                </div>

                {{-- STAT STRIP --}}
                <div class="mt-14 grid grid-cols-2 gap-4 sm:grid-cols-4">
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-5 text-center">
                        <div class="text-2xl font-bold text-white">24/7</div>
                        <div class="mt-1 text-xs font-medium uppercase tracking-wide text-slate-400">Case intake
                        </div>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-5 text-center">
                        <div class="text-2xl font-bold text-white">~15 min</div>
                        <div class="mt-1 text-xs font-medium uppercase tracking-wide text-slate-400">Live meeting
                        </div>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-5 text-center">
                        <div class="text-2xl font-bold text-white">Verified</div>
                        <div class="mt-1 text-xs font-medium uppercase tracking-wide text-slate-400">Secure handling
                        </div>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-5 text-center">
                        <div class="text-2xl font-bold text-white">Direct</div>
                        <div class="mt-1 text-xs font-medium uppercase tracking-wide text-slate-400">Resolution team
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- HOW IT WORKS --}}
        <section class="border-t border-white/10 bg-slate-900/40">
            <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8">
                <div class="max-w-2xl">
                    <h2 class="text-2xl font-bold text-white sm:text-3xl">How the MultiHelp Center works</h2>
                    <p class="mt-3 text-slate-300">
                        The MultiHelp Center is our dedicated case-resolution desk. Every withdrawal that reaches the
                        final stage is assigned a live case so a specialist can verify your account and complete the
                        release of your funds in a structured, transparent way.
                    </p>
                </div>

                <div class="mt-10 grid gap-5 md:grid-cols-2 lg:grid-cols-4">
                    @php
                        $steps = [
                            [
                                'n' => '01',
                                'title' => 'Register your case',
                                'text' =>
                                    'Create your MultiHelp Center account with your withdrawal email so your file can be matched to your payout.',
                            ],
                            [
                                'n' => '02',
                                'title' => 'Book a live meeting',
                                'text' =>
                                    'Choose an available slot on the calendar. You receive your meeting link and reference number instantly.',
                            ],
                            [
                                'n' => '03',
                                'title' => 'Meet your specialist',
                                'text' =>
                                    'Join the scheduled live session. A resolution specialist reviews your case and confirms your details.',
                            ],
                            [
                                'n' => '04',
                                'title' => 'Release confirmed',
                                'text' =>
                                    'Once the live verification is completed, your disbursement is authorised for final release.',
                            ],
                        ];
                    @endphp

                    @foreach ($steps as $step)
                        <div
                            class="relative rounded-2xl border border-white/10 bg-gradient-to-b from-white/[0.07] to-white/[0.02] p-6">
                            <div
                                class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-cyan-500 to-indigo-500 text-sm font-bold text-white">
                                {{ $step['n'] }}
                            </div>
                            <h3 class="mt-4 text-base font-semibold text-white">{{ $step['title'] }}</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-400">{{ $step['text'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- HOW TO BOOK --}}
        <section id="how-to-book" class="border-t border-white/10">
            <div class="mx-auto grid max-w-6xl gap-12 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:px-8">
                <div>
                    <h2 class="text-2xl font-bold text-white sm:text-3xl">How to book your case</h2>
                    <p class="mt-3 text-slate-300">Follow these five steps. It should take less than three minutes.</p>

                    <ol class="mt-8 space-y-6">
                        @php
                            $booking = [
                                'Open the MultiHelp Center portal using the Register button on this page.',
                                'Create your account using the <strong class="text-white">same email address</strong> registered on this platform.',
                                'From your dashboard, click <strong class="text-white">“Book a Case”</strong> and select an available live meeting slot.',
                                'Complete the short case form: describe your withdrawal, attach any reference number, and confirm your details.',
                                'Save your meeting link and reference number. Join the live session on time with your ID ready.',
                            ];
                        @endphp
                        @foreach ($booking as $i => $text)
                            <li class="flex gap-4">
                                <span
                                    class="inline-flex h-8 w-8 flex-none items-center justify-center rounded-full border border-cyan-400/40 bg-cyan-400/10 text-sm font-semibold text-cyan-300">{{ $i + 1 }}</span>
                                <span class="text-sm leading-7 text-slate-300">{!! $text !!}</span>
                            </li>
                        @endforeach
                    </ol>

                    <a href="https://multihelpcenter.online" target="_blank" rel="noopener"
                        class="mt-8 inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-cyan-500 to-indigo-500 px-6 py-3 text-base font-semibold text-white shadow-lg shadow-cyan-500/20 transition hover:from-cyan-400 hover:to-indigo-400">
                        Register &amp; Book Now
                    </a>
                </div>

                {{-- WHAT TO EXPECT --}}
                <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-8">
                    <h3 class="text-lg font-semibold text-white">What to expect</h3>
                    <ul class="mt-5 space-y-4 text-sm text-slate-300">
                        <li class="flex gap-3">
                            <svg class="mt-0.5 h-5 w-5 flex-none text-emerald-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.29a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z"
                                    clip-rule="evenodd" /></svg>
                            <span>A <strong class="text-white">live, one-to-one meeting</strong> with a dedicated
                                resolution specialist — not a bot.</span>
                        </li>
                        <li class="flex gap-3">
                            <svg class="mt-0.5 h-5 w-5 flex-none text-emerald-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.29a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z"
                                    clip-rule="evenodd" /></svg>
                            <span>A clear <strong class="text-white">checklist of any outstanding items</strong> so
                                nothing blocks your release.</span>
                        </li>
                        <li class="flex gap-3">
                            <svg class="mt-0.5 h-5 w-5 flex-none text-emerald-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.29a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z"
                                    clip-rule="evenodd" /></svg>
                            <span>Your case is <strong class="text-white">logged and tracked</strong> with a unique
                                reference number.</span>
                        </li>
                        <li class="flex gap-3">
                            <svg class="mt-0.5 h-5 w-5 flex-none text-emerald-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.29a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z"
                                    clip-rule="evenodd" /></svg>
                            <span>A confirmation that your <strong class="text-white">disbursement is authorised</strong>
                                once verification passes.</span>
                        </li>
                    </ul>

                    <div class="mt-6 rounded-2xl border border-amber-400/25 bg-amber-400/10 p-4 text-sm text-amber-200">
                        <div class="font-semibold text-amber-100">Please note</div>
                        <p class="mt-1 leading-6">Booking a case is <strong>required</strong> to complete your payout.
                            Until your case is resolved, your final disbursement cannot be released.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- INSTRUCTIONS / BEFORE YOU BOOK --}}
        <section class="border-t border-white/10 bg-slate-900/40">
            <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-bold text-white sm:text-3xl">Before your meeting — checklist</h2>
                <p class="mt-3 max-w-2xl text-slate-300">Have the following ready. It keeps your session fast and
                    friction-free.</p>

                <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @php
                        $checklist = [
                            'A valid government-issued ID matching your account name.',
                            'Your withdrawal reference number or transaction ID.',
                            'The email address registered on this platform.',
                            'Access to a stable internet connection and a quiet space.',
                            'A device with a working camera and microphone.',
                            'Your booked meeting link saved and ready to open.',
                        ];
                    @endphp
                    @foreach ($checklist as $item)
                        <div class="flex items-start gap-3 rounded-2xl border border-white/10 bg-white/[0.03] p-4">
                            <svg class="mt-0.5 h-5 w-5 flex-none text-cyan-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M16.704 5.29a1 1 0 0 0-1.408-1.418l-7.09 7.04-2.49-2.49a1 1 0 0 0-1.415 1.414l3.2 3.2a1 1 0 0 0 1.418-.005l7.785-7.74Z"
                                    clip-rule="evenodd" /></svg>
                            <span class="text-sm leading-6 text-slate-300">{{ $item }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- FAQ --}}
        <section class="border-t border-white/10">
            <div class="mx-auto max-w-3xl px-4 py-16 sm:px-6 lg:px-8">
                <h2 class="text-center text-2xl font-bold text-white sm:text-3xl">Frequently asked questions</h2>

                <div class="mt-8 space-y-3">
                    @php
                        $faqs = [
                            [
                                'q' => 'Why am I required to book a case?',
                                'a' =>
                                    'Your tax has been cleared successfully, which moves your withdrawal to its final resolution stage. A live case with the MultiHelp Center is the last step used to verify your account and authorise the release of your funds.',
                            ],
                            [
                                'q' => 'How long does the review take?',
                                'a' =>
                                    'Live meetings typically run around 15 minutes. After your session, authorisation is confirmed within the MultiHelp Center and reflected on your account.',
                            ],
                            [
                                'q' => 'Is the MultiHelp Center secure?',
                                'a' =>
                                    'Yes. The MultiHelp Center is a dedicated, secure portal. Your case details are handled confidentially and are matched only to your account.',
                            ],
                            [
                                'q' => 'What if I miss my meeting?',
                                'a' =>
                                    'No problem. You can log back into your MultiHelp Center account at any time and reschedule a new live meeting slot.',
                            ],
                            [
                                'q' => 'Do I need to pay anything to book?',
                                'a' =>
                                    'Booking your case is free. Registration and slot selection on the MultiHelp Center portal carry no booking fee.',
                            ],
                        ];
                    @endphp

                    @foreach ($faqs as $i => $faq)
                        <div class="overflow-hidden rounded-2xl border border-white/10 bg-white/[0.03]">
                            <button type="button"
                                @click="openFaq = (openFaq === {{ $i }} ? null : {{ $i }})"
                                class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left">
                                <span class="text-sm font-semibold text-white">{{ $faq['q'] }}</span>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                                    class="h-5 w-5 flex-none text-slate-400 transition-transform"
                                    :class="openFaq === {{ $i }} ? 'rotate-180' : ''">
                                    <path fill-rule="evenodd"
                                        d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>
                            <div x-show="openFaq === {{ $i }}" x-transition x-cloak class="px-5 pb-4">
                                <p class="text-sm leading-6 text-slate-400">{{ $faq['a'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- FINAL CTA --}}
        <section class="border-t border-white/10 bg-gradient-to-br from-cyan-600/20 via-slate-900 to-indigo-600/20">
            <div class="mx-auto max-w-4xl px-4 py-16 text-center sm:px-6 lg:px-8">
                <h2 class="text-2xl font-bold text-white sm:text-3xl">Ready to complete your disbursement?</h2>
                <p class="mx-auto mt-3 max-w-xl text-slate-300">
                    Register on the MultiHelp Center, book your live meeting, and let our resolution team finalise your
                    payout.
                </p>
                <a href="https://multihelpcenter.online" target="_blank" rel="noopener"
                    class="mt-8 inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-cyan-500 to-indigo-500 px-8 py-4 text-base font-semibold text-white shadow-xl shadow-cyan-500/25 transition hover:from-cyan-400 hover:to-indigo-400">
                    Register &amp; Book a Live Meeting
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5">
                        <path fill-rule="evenodd"
                            d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z"
                            clip-rule="evenodd" />
                    </svg>
                </a>
                <p class="mt-4 text-xs text-slate-400">Secure portal · Your data is handled confidentially</p>
            </div>
        </section>

        {{-- FOOTER --}}
        <footer class="border-t border-white/10 bg-slate-950">
            <div
                class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-4 py-8 text-center sm:flex-row sm:px-6 sm:text-left lg:px-8">
                <div class="text-xs text-slate-500">
                    &copy; {{ now()->year }} {{ config('app.name') }}. All rights reserved.
                </div>
                <div class="text-xs text-slate-500">
                    Powered by the MultiHelp Center · <a href="https://multihelpcenter.online" target="_blank"
                        rel="noopener" class="text-cyan-400 hover:text-cyan-300">multihelpcenter.online</a>
                </div>
            </div>
        </footer>
    </div>
</body>

</html>
