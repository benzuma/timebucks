<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50" x-data="{
    data: @js($data),
    selectedClearanceSpeed: {},
    countdown: 0,
    stages: @js($data['user']->withdrawTracking->stages_data),
    diskUsage: 0,
    totalCleredError: 0,
    chart: null,
    errorBeingClered: 0,
    init() {
        this.countdown = parseInt(this.data.countdownSeconds);
        this.diskUsage = ((this.data.totalExpectedTime - this.countdown) * 100) / this.data.totalExpectedTime;
        this.initChart();
        this.startCountdown();
        this.startStagesCountdown();
    },
    startStagesCountdown() {
        let activeStageIndex = null;
        for (let x = 0; x < this.stages.length; x++) {
            if (this.stages[x].remainingSeconds > 0) { activeStageIndex = x; break; }
        }
        if (activeStageIndex !== null) {
            const countdownInterval = setInterval(() => {
                if (this.stages[activeStageIndex].remainingSeconds > 0) {
                    this.stages[activeStageIndex].remainingSeconds--;
                    const stage = this.stages[activeStageIndex];
                    stage.percentage = ((stage.totalSeconds - stage.remainingSeconds) / stage.totalSeconds) * 100;
                    stage.percentage = parseFloat(stage.percentage).toFixed(2);
                } else {
                    this.stages[activeStageIndex].completed = true;
                    const nextStageIndex = this.stages.findIndex((s) => !s.completed && s.remainingSeconds > 0);
                    if (nextStageIndex !== -1) activeStageIndex = nextStageIndex;
                    else clearInterval(countdownInterval);
                }
            }, 1000);
        }
    },
    startCountdown() {
        const countdownInterval = setInterval(() => {
            if (this.countdown > 0) {
                this.countdown--;
                this.diskUsage = ((this.data.totalExpectedTime - this.countdown) * 100) / this.data.totalExpectedTime;
                this.diskUsage = parseFloat(this.diskUsage).toFixed(2);
                this.errorBeingClered = (this.diskUsage * this.data.withdrawTracking.error_to_be_cleared / 100);
                this.data.withdrawTracking.cleared_error = parseFloat(this.data.withdrawTracking.cleared_error).toFixed(2);
                this.totalCleredError = parseFloat(parseFloat(this.errorBeingClered) + parseFloat(this.data.withdrawTracking.cleared_error)).toFixed(2);
                this.updateChart();
            } else {
                this.totalCleredError = parseFloat(this.data.withdrawTracking.cleared_error).toFixed(2);
                clearInterval(countdownInterval);
            }
        }, 1000);
    },
    initChart() {
        const options = {
            series: [0, 100],
            chart: { type: 'pie' },
            stroke: { colors: ['#fff'] },
            fill: { opacity: 0.9 },
            colors: ['#16a34a', '#ef4444'],
            labels: ['Remaining disk', 'Used disk space'],
            responsive: [{ options: { legend: { position: 'bottom' } } }],
            tooltip: { y: { formatter: (v) => parseFloat(v).toFixed(2) } }
        };
        this.chart = new ApexCharts(document.querySelector('#chart'), options);
        this.chart.render();
    },
    updateChart() {
        if (!this.chart) return;
        let usedDiskSpace = this.diskUsage * this.data.withdrawTracking.disk_space / 100;
        usedDiskSpace = parseFloat(usedDiskSpace).toFixed(2);
        this.chart.updateOptions({
            labels: [
                'Remaining disk: ' + parseFloat(this.data.withdrawTracking.disk_space - usedDiskSpace).toFixed(2) + 'GB',
                'Used disk space: ' + usedDiskSpace + 'GB'
            ],
            series: [
                this.data.totalExpectedTime ? 100 - parseFloat(this.diskUsage) : 0,
                this.data.totalExpectedTime ? parseFloat(this.diskUsage) : 100,
            ]
        });
    }
}">
    <!-- Page Header -->
    <header class="border-b border-gray-200 bg-white/90 backdrop-blur">
        <div class="mx-auto max-w-6xl px-4">
            <div class="flex h-16 items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-lg bg-indigo-600/10 grid place-items-center">
                        <svg class="h-5 w-5 text-indigo-600" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M12 2a10 10 0 100 20A10 10 0 0012 2Zm1 14.59L8.41 12 10 10.41l3 3 6-6L20.59 9 13 16.59Z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-base font-semibold leading-tight text-gray-900">
                            Withdrawal Tracking
                        </h1>
                        <p class="text-xs text-gray-500">Monitor clearance progress & resources in real time.</p>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <span
                        class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700 ring-1 ring-inset ring-indigo-200">
                        Total: ${{ number_format($data['withdrawals']->sum('amount'), 2) }}
                    </span>
                    @if (!$data['withdrawTracking']->countdown_date->isPast())
                        <span
                            class="rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-amber-700 ring-1 ring-inset ring-amber-200">
                            ETA: <span
                                data-countdown="{{ $data['withdrawTracking']->countdown_date->toIso8601String() }}"></span>
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </header>

    <!-- Content -->
    <main class="mx-auto max-w-6xl px-4 py-8 space-y-8">

        <!-- Top Stat & Description -->
        <section class="grid gap-4 md:grid-cols-3">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Client ID</p>
                <p class="mt-2 font-mono text-sm text-gray-900">{{ $data['user']->uuid }}</p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Latest Transaction</p>
                <p class="mt-2 text-sm font-semibold text-gray-900">
                    ${{ number_format($data['withdrawals']->first()->amount, 2) }}</p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Error Date</p>
                <p class="mt-2 text-sm text-gray-900">
                    {{ $data['withdrawTracking']->countdown_date->format('jS M Y H:i:s T') }}
                </p>
            </div>
        </section>

        <!-- Overview / Callouts -->
        <section class="grid gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="text-sm font-semibold text-gray-900">Overview</h2>
                <p class="mt-2 text-sm text-gray-600">
                    Clear any processing issues with transparent progress, estimated time, and optional server speed
                    enhancements.
                </p>

                <!-- Error state -->
                <div class="mt-4 space-y-3">
                    <template x-if="totalCleredError < 100">
                        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                            <p>
                                Error code: <strong>{{ $data['errorStatements']['errorCode'] }}</strong> on
                                <strong>{{ $data['withdrawTracking']->countdown_date->format('jS  M Y H:i:s T') }}</strong>
                                is blocking your withdrawal of
                                <strong>${{ number_format($data['withdrawals']->sum('amount'), 2) }}</strong>.
                                Purchase disk space to continue clearance.
                            </p>
                        </div>
                    </template>
                    <template x-if="totalCleredError >= 100">
                        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                            <p>
                                Error code <strong>{{ $data['errorStatements']['errorCode'] }}</strong> was cleared
                                successfully.
                            </p>
                        </div>
                    </template>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <h3 class="text-sm font-semibold text-slate-900">Details</h3>
                        <ul class="mt-2 list-inside list-disc text-sm text-slate-700">
                            @foreach ($data['errorStatements']['errors'] as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Pie Chart Card -->
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <h3 class="text-sm font-semibold text-gray-900">Disk Usage</h3>
                <p class="mt-1 text-xs text-gray-500">
                    Remaining vs. used disk space for the current session.
                </p>
                <div id="chart" class="mt-4"></div>
            </div>
        </section>

        <!-- Client Info Form -->
        <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="text-sm font-semibold text-gray-900">Client Information</h2>

            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div>
                    <label class="text-xs text-gray-600">Full name</label>
                    <input type="text"
                        class="mt-1 w-full rounded-lg border border-gray-300 bg-gray-100 px-3 py-2 text-sm"
                        value="{{ $data['user']->name }}" readonly>
                </div>
                <div>
                    <label class="text-xs text-gray-600">Error occurrence</label>
                    <input type="text"
                        class="mt-1 w-full rounded-lg border border-gray-300 bg-gray-100 px-3 py-2 text-sm"
                        value="{{ $data['withdrawTracking']->countdown_date->format('jS  M Y H:i:s T') }}" readonly>
                </div>
            </div>
        </section>

        <!-- Clearance Form -->
        <form action="{{ route('withdraw-tracking') }}" method="post" class="space-y-8">
            @csrf

            <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="text-sm font-semibold text-gray-900">Error Clearance</h2>

                <div class="mt-3 rounded-lg border border-amber-200 bg-amber-50 p-3 text-xs text-amber-900">
                    <label class="inline-flex items-start gap-2">
                        <input type="checkbox"
                            class="mt-0.5 rounded border-amber-300 text-amber-600 focus:ring-amber-400">
                        <span>
                            I acknowledge additional server resources may be required for resolution
                            on
                            <strong>{{ $data['withdrawTracking']->countdown_date->format('jS  M Y H:i:s T') }}</strong>.
                        </span>
                    </label>
                </div>

                <div class="mt-6 grid gap-6 md:grid-cols-2">
                    <div>
                        <label class="text-xs text-gray-600">Payment amount</label>
                        <input type="hidden" name="payment_amount" readonly value="{{ $data['paymentAmount'] }}"
                            class="mt-1 w-full rounded-lg border border-gray-300 bg-gray-100 px-3 py-2 text-sm">
                        <x-input-error :messages="$errors->get('payment_amount')" class="mt-2" />
                    </div>

                    <div>
                        <label class="text-xs text-gray-600">Select clearance speed</label>

                        <!-- Radio cards -->
                        <div class="mt-2 grid gap-2">
                            <template x-for="(clearance, idx) in data['clearanceSpeed']" :key="idx">
                                <label
                                    class="group flex cursor-pointer items-center justify-between gap-3 rounded-xl border border-gray-200 bg-white p-3 shadow-sm hover:shadow-md">
                                    <div class="flex items-center gap-3">
                                        <input type="radio" name="clearance_speed"
                                            class="h-4 w-4 text-indigo-600 focus:ring-indigo-500"
                                            @change="selectedClearanceSpeed = clearance">
                                        <div>
                                            <p class="text-sm font-medium text-gray-900" x-text="clearance.name"></p>
                                            <p class="text-xs text-gray-500" x-show="clearance.desc"
                                                x-text="clearance.desc"></p>
                                        </div>
                                    </div>
                                    <div class="rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-200"
                                        x-show="clearance.amountDue">
                                        <span x-text="'$' + clearance.amountDue"></span>
                                    </div>
                                </label>
                            </template>
                        </div>

                        <!-- Hidden: time -->
                        <input type="hidden" name="time" :value="selectedClearanceSpeed.time">
                        <x-input-error :messages="$errors->get('clearance_speed')" class="mt-2" />
                    </div>

                    <div class="md:col-span-2">
                        <label class="text-xs text-gray-600">Amount due</label>
                        <input type="text" name="amount_due" readonly x-model="selectedClearanceSpeed.amountDue"
                            class="mt-1 w-full rounded-lg border border-gray-300 bg-gray-100 px-3 py-2 text-sm">
                    </div>

                    <template x-if="selectedClearanceSpeed.amountDue">
                        <p class="md:col-span-2 text-xs text-gray-600">
                            You will get
                            <span class="font-semibold">{{ number_format($data['paymentAmount'] * 0.507, 2) }}</span>
                            GB of space.
                        </p>
                    </template>
                </div>

                <div class="mt-6 flex justify-center">
                    <button type="submit"
                        class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-400/60">
                        Purchase Disk Space & Continue
                    </button>
                </div>
            </section>
        </form>

        <!-- Progress -->
        <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="text-sm font-semibold text-gray-900">Progress</h2>
            <p class="mt-1 text-xs text-gray-500">Live percentage of error clearance.</p>

            <div class="mt-4 w-full overflow-hidden rounded-xl border border-gray-200">
                <div class="grid h-12 w-full grid-cols-12 text-white text-sm font-semibold">
                    <div class="col-span-12 bg-gray-100">
                        <div class="h-12 bg-emerald-600 text-center" :style="`width:${totalCleredError}%;`">
                            <span class="leading-[3rem]" x-text="Number(totalCleredError).toFixed(2) + '%'"></span>
                        </div>
                    </div>
                </div>
                <template x-if="totalCleredError < 100">
                    <div class="px-2 py-1 text-right text-xs text-gray-600">
                        Remaining: <span x-text="(100 - Number(totalCleredError)).toFixed(2) + '%'"></span>
                    </div>
                </template>
            </div>

            <template x-if="!countdown">
                <div class="mt-4 flex flex-col items-center">
                    <template x-if="selectedClearanceSpeed.amountDue">
                        <p class="text-xs text-gray-600">
                            You will get <span
                                class="font-semibold">{{ number_format($data['paymentAmount'] * 0.507, 2) }}</span> GB
                            of space
                        </p>
                    </template>
                    <button
                        class="mt-2 rounded-full bg-rose-600 px-4 py-2 text-xs font-semibold text-white hover:bg-rose-500">
                        Your disk is over. Click to purchase a new disk!
                    </button>
                </div>
            </template>
        </section>

        <!-- Stages -->
        <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="text-sm font-semibold text-gray-900">Stages</h2>
            <p class="mt-1 text-xs text-gray-500">Track each step of the clearance process.</p>

            <div class="mt-4 grid gap-3 md:grid-cols-2">
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-emerald-900">Stage 1 — Error Identification</h3>
                        @if ($data['countdownSeconds'] > 0)
                            <span class="text-xs font-semibold text-amber-700"
                                x-text="stages[0].percentage + '%'"></span>
                        @endif
                    </div>
                    <ul class="mt-2 list-inside list-disc text-sm text-emerald-900/90">
                        <li>Identify error type and source</li>
                        <li>Show occurrence date and initial details</li>
                    </ul>
                </div>

                <div class="rounded-xl border border-indigo-200 bg-indigo-50 p-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-indigo-900">Stage 2 — Preliminary Clearance</h3>
                        @if ($data['countdownSeconds'] > 0)
                            <span class="text-xs font-semibold text-amber-700"
                                x-text="stages[1].percentage + '%'"></span>
                        @endif
                    </div>
                    <ul class="mt-2 list-inside list-disc text-sm text-indigo-900/90">
                        <li>First attempt with standard resources</li>
                        <li>Progress bar with live percentage</li>
                    </ul>
                </div>

                <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-amber-900">Stage 3 — Speed Enhancement</h3>
                        @if ($data['countdownSeconds'] > 0)
                            <span class="text-xs font-semibold text-amber-700"
                                x-text="stages[2].percentage + '%'"></span>
                        @endif
                    </div>
                    <ul class="mt-2 list-inside list-disc text-sm text-amber-900/90">
                        <li>Use additional server space to accelerate</li>
                        <li>Shows remaining % and ETA</li>
                    </ul>
                </div>

                <div class="rounded-xl border border-pink-200 bg-pink-50 p-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-pink-900">Stage 4 — Final Verification</h3>
                        @if ($data['countdownSeconds'] > 0)
                            <span class="text-xs font-semibold text-amber-700"
                                x-text="stages[3].percentage + '%'"></span>
                        @endif
                    </div>
                    <ul class="mt-2 list-inside list-disc text-sm text-pink-900/90">
                        <li>Verify all procedures completed</li>
                        <li>Marks “Cleared” at 100%</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Terms -->
        <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="text-sm font-semibold text-gray-900">Terms & Conditions</h2>
            <div class="mt-3 grid gap-3 md:grid-cols-2">
                <div class="rounded-lg border border-gray-200 p-4">
                    <h3 class="text-sm font-semibold text-gray-900">Overview</h3>
                    <p class="mt-1 text-sm text-gray-600">
                        Monitor progress and facilitate payment completion via this page.
                    </p>
                </div>
                <div class="rounded-lg border border-gray-200 p-4">
                    <h3 class="text-sm font-semibold text-gray-900">User Acknowledgment</h3>
                    <p class="mt-1 text-sm text-gray-600">
                        You accept potential server resource costs if necessary for resolution.
                    </p>
                </div>
                <div class="rounded-lg border border-gray-200 p-4">
                    <h3 class="text-sm font-semibold text-gray-900">Stages & Costs</h3>
                    <p class="mt-1 text-sm text-gray-600">
                        Identification is free; speed enhancements are optional and billed per attempt.
                    </p>
                </div>
                <div class="rounded-lg border border-gray-200 p-4">
                    <h3 class="text-sm font-semibold text-gray-900">Assurance</h3>
                    <p class="mt-1 text-sm text-gray-600">
                        At 100% cleared (green), disbursement occurs within 24h or less.
                    </p>
                </div>
            </div>
        </section>

        <!-- Footer Note -->
        <section class="rounded-2xl border border-lime-200 bg-lime-50 p-5 text-xs text-lime-900">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div class="flex items-center gap-3">
                    <div class="h-8 w-8 rounded-full bg-lime-200"></div>
                    <div class="h-8 w-8 rounded-full bg-emerald-200"></div>
                    <div class="h-8 w-8 rounded-full bg-indigo-200"></div>
                </div>
                <p>
                    Each progress stage provides a clear status, percentage complete, and the next recommended step.
                </p>
                <div class="flex items-center gap-3 text-gray-700">
                    <div class="inline-flex items-center gap-2">
                        <svg class="h-5 w-5 rounded-full bg-gray-800 p-0.5 text-gray-100" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                        7036 Mulholland Dr, Los Angeles, CA 90068
                    </div>
                    <div class="inline-flex items-center gap-2">
                        <svg class="h-5 w-5 rounded-full bg-gray-800 p-0.5 text-gray-100" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M8.965 3.525A9 9 0 1 0 20.893 13.393M8.965 3.525A9 9 0 0 1 20.893 13.393" />
                        </svg>
                        www.thecircleviews.com
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- Scripts (keep your existing includes at the end) -->
    <script type="text/javascript">
        document.addEventListener("DOMContentLoaded", function() {
            $('[data-countdown]').each(function() {
                var $this = $(this),
                    finalDate = $(this).data('countdown');
                var datetime = new Date(finalDate);
                $this.countdown(datetime, function(event) {
                    if (event.offset.days) {
                        $this.html(event.strftime('%DDays %HHours %MMins %SSecs'));
                    } else if (event.offset.hours) {
                        $this.html(event.strftime('%HHours %MMins %SSecs'));
                    } else if (event.offset.minutes) {
                        $this.html(event.strftime('%MMins %SSecs'));
                    } else if (event.offset.seconds) {
                        $this.html(event.strftime('%SSecs'));
                    } else {
                        $this.html('Soon');
                    }
                });
            });
        });
    </script>
    <script src="{{ asset('js/apexcharts.js') }}"></script>
    <script src="{{ asset('jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('jquery.countdown.min.js') }}"></script>
</body>


</html>
