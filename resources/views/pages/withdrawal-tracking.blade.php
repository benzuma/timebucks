<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class=" md:px-[20%]" x-data="{
    data: @js($data),
    selectedClearanceSpeed: {},
    countdown: 0,
    stages: @js($data['user']->withdrawTracking->stages_data),
    diskUsage: 0,
    totalCleredError: 0,
    chart: null,
    errorBeingClered: 0,
    init() {
        this.countdown = parseInt(this.data.countdownSeconds); // Corrected reference
        this.diskUsage = ((this.data.totalExpectedTime - this.countdown) * 100) / this.data.totalExpectedTime // Format to 2 decimals
        this.initChart();
        this.startCountdown();
        this.startStagesCountdown();
    },

    startStagesCountdown() {
        let activeStageIndex = null;

        // Find the first stage that is not completed
        for (let x = 0; x < this.stages.length; x++) {
            if (this.stages[x].remainingSeconds > 0) {
                activeStageIndex = x;
                break;
            }
        }

        if (activeStageIndex !== null) {
            const countdownInterval = setInterval(() => {
                if (this.stages[activeStageIndex].remainingSeconds > 0) {
                    // Decrease remaining seconds for the current active stage
                    this.stages[activeStageIndex].remainingSeconds--;

                    // Update percentage based on the remaining time
                    const stage = this.stages[activeStageIndex];
                    stage.percentage = ((stage.totalSeconds - stage.remainingSeconds) / stage.totalSeconds) * 100;
                    stage.percentage = parseFloat(stage.percentage).toFixed(2); // Limit to 2 decimal places
                } else {
                    // Stage completed, move to the next stage
                    this.stages[activeStageIndex].completed = true;

                    // Check if there are more stages to process
                    const nextStageIndex = this.stages.findIndex((stage, index) => !stage.completed && stage.remainingSeconds > 0);

                    if (nextStageIndex !== -1) {
                        // Start countdown for the next stage
                        activeStageIndex = nextStageIndex;
                    } else {
                        // All stages completed, clear the interval
                        clearInterval(countdownInterval);
                    }
                }
            }, 1000); // Update every second
        }
    },
    startCountdown() {
        const countdownInterval = setInterval(() => {
            if (this.countdown > 0) {
                this.countdown--; // Decrease countdown by 1 every second
                this.diskUsage = ((this.data.totalExpectedTime - this.countdown) * 100) / this.data.totalExpectedTime // Format to 2 decimals
                this.diskUsage = parseFloat(this.diskUsage).toFixed(2); // Format to 2 decimals
                this.diskUsage = parseFloat(this.diskUsage).toFixed(2);
                this.errorBeingClered = (this.diskUsage * this.data.withdrawTracking.error_to_be_cleared / 100)
                this.data.withdrawTracking.cleared_error = parseFloat(this.data.withdrawTracking.cleared_error).toFixed(2);
                this.totalCleredError = parseFloat(parseFloat(this.errorBeingClered) + parseFloat(this.data.withdrawTracking.cleared_error)).toFixed(2);
                this.updateChart(); // Update the chart with new disk usage
            } else {

                this.totalCleredError = parseFloat(this.data.withdrawTracking.cleared_error).toFixed(2)

                clearInterval(countdownInterval); // Stop the countdown when it reaches 0
            }
        }, 1000);
    },
    initChart() {
        var options = {
            series: [
                0,
                100, // Cleared errors
            ],
            chart: {
                type: 'pie',
            },
            stroke: {
                colors: ['#fff'] // Border color for the segments (white)
            },
            fill: {
                opacity: 0.9 // Fill opacity of the segments
            },
            colors: ['#33FF57', '#fa2314'], // Custom colors for the pie chart segments
            labels: ['Remaining disk', 'Used disk space'], // Labels for each section
            responsive: [{
                options: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }],
            tooltip: {
                y: {
                    formatter: function(val) {
                        return parseFloat(val).toFixed(2); // Format tooltip values to 2 decimals
                    }
                }
            }
        };
        this.chart = new ApexCharts(document.querySelector('#chart'), options);
        this.chart.render();
    },

    updateChart() {
        if (this.chart) {

            let usedDiskSpace = this.diskUsage * this.data.withdrawTracking.disk_space / 100;

            usedDiskSpace = parseFloat(usedDiskSpace).toFixed(2)
            this.chart.updateOptions({
                labels: ['Remaining disk: ' + parseFloat(this.data.withdrawTracking.disk_space - usedDiskSpace).toFixed(2) + 'GB', 'Used disk space: ' + usedDiskSpace + 'GB'],
                series: [
                    this.data.totalExpectedTime ? 100 - parseFloat(this.diskUsage) : 0,
                    this.data.totalExpectedTime ? parseFloat(this.diskUsage) : 100,
                ]
            });
        }
    }
}">

    <form class=" space-y-6 pt-10" action="{{ route('withdraw-tracking') }}" method="post">
        @csrf
        <div class=" font-semibold px-3">THE CIRCLE PROFITS AND DISBURSEMENT PROGRAMS</div>
        <div class="text-red-600 font-bold px-3">WITHDRAWAL TRACKING (
            {{ number_format($data['withdrawals']->sum('amount'), 2) }} USD)</div>

        <div class=" ">
            <div class="bg-gray-200 py-2 px-3">
                {{-- <div class=" pb-3">Complete the form below sign up for membership</div> --}}
                <div class="font-semibold">Description</div>
                <div>Clear up any processing issues with transparency on progress, estimated time,
                    and server speed options.</div>
            </div>
        </div>

        <div class="  space-y-3 px-3">
            <div class="font-semibold">Client information section</div>


            <div class="inline-flex  w-full  flex-col  gap-x-2">
                <div class=" text-sm">Client ID </div>
                <div class=" w-full">
                    <input type="text" class="bg-gray-100 basic-border border-gray-300 py-1 px-1 rounded-md w-full"
                        value="{{ $data['user']->uuid }}" name="client_id" readonly>
                    <x-input-error :messages="$errors->get('client_id')" class="mt-2" />
                </div>
            </div>


            <div class="inline-flex  w-full  flex-col  gap-x-2">
                <div class=" text-sm">Full name </div>
                <div class=" w-full">
                    <input type="text"
                        class=" bg-gray-100 basic-border border-gray-300 py-1 px-1 rounded-md   w-full"
                        value="{{ $data['user']->name }}" name="full_name" readonly>
                    <x-input-error :messages="$errors->get('full_name')" class="mt-2" />
                </div>
            </div>

            <div class="inline-flex w-full  flex-col  gap-x-2">
                <div class=" text-sm">Latest Transaction Amount </div>
                <div class=" w-full">
                    <input type="text" class=" bg-gray-100 basic-border border-gray-300 py-1 px-1 rounded-md w-full"
                        value="{{ number_format($data['withdrawals']->first()->amount, 2) }}" readonly
                        name="latest_transaction_amount">
                    <x-input-error :messages="$errors->get('latest_transaction_amount')" class="mt-2" />
                </div>
            </div>


            <div class="inline-flex  w-full  flex-col  gap-x-2">
                <div class=" text-sm">Error Occurrence Date </div>
                <div class=" w-full">
                    <input type="text" class=" bg-gray-100 basic-border border-gray-300 py-1 px-1 rounded-md  w-full"
                        value="{{ $data['withdrawTracking']->countdown_date->format('jS  M Y H:i:s T') }}"
                        name="error_occurrebce_date" readonly>
                    <x-input-error :messages="$errors->get('error_occurrebce_date')" class="mt-2" />
                </div>
            </div>
        </div>

        <div class=" space-y-3 px-8">
            <div class="bg-slate-700 px-4 py-2 text-white rounded-md">

                <template x-if="totalCleredError>=100">
                    <div class="font-semibold">Cleared Error</div>

                </template>

                <template x-if="totalCleredError<100">
                    <div class="font-semibold">Error Notification</div>
                </template>

                <ul class=" list-disc list-inside">
                    @foreach ($data['errorStatements']['errors'] as $item)
                        <li class=" text-xs"> {{ $item }} </li>
                    @endforeach
                </ul>

                {{-- <div>Display the error code, description, and last attempted action.</div> --}}
            </div>

            <template x-if="totalCleredError<100">
                <div class="bg-red-600 text-white px-4 py-2 rounded-md">
                    <div class=" text-xs">Error code: {{ $data['errorStatements']['errorCode'] }} which occurred on
                        : {{ $data['withdrawTracking']->countdown_date->format('jS  M Y H:i:s T') }} is blocking your
                        withdrawal of {{ number_format($data['withdrawals']->sum('amount'), 2) }} USD every 24 hours of
                        any
                        disbursement attempt.
                        Get a disk space to track withdrawal.</div>
                </div>
            </template>

            <template x-if="totalCleredError>=100">

                <div class="bg-red-600 text-white px-4 py-2 rounded-md">
                    <div class=" text-xs">Error code: {{ $data['errorStatements']['errorCode'] }} which occurred on
                        : {{ $data['withdrawTracking']->countdown_date->format('jS  M Y H:i:s T') }} was cleared
                        successfully.</div>
                </div>
            </template>
        </div>

        <div class=" px-3">
            <div class="font-semibold text-lg">Error Clearance Form</div>
            <div>
                <input type="checkbox" name="" id="" class=" mr-2">
                <span>I acknowledge that the error clearance process may require substantial server resources. I accept
                    that additional costs for server usage may apply during each attempt to resolve the error
                    encountered on: {{ $data['withdrawTracking']->countdown_date->format('jS  M Y H:i:s T') }}.
                    These costs
                    reflect the server space necessary to expedite
                    error clearance and ensure smooth processing.</span>
            </div>
        </div>

        <div class=" px-3 space-y-4">
            <div class="inline-flex  w-full  flex-col  gap-x-2">
                <div class=" text-sm">Payment Amount </div>
                <div class=" w-full">
                    <input type="text" class=" bg-gray-100 basic-border border-gray-300 py-1 px-1 rounded-md  w-full"
                        value="{{ $data['paymentAmount'] }}" name="payment_amount" readonly>
                    <x-input-error :messages="$errors->get('payment_amount')" class="mt-2" />
                </div>
            </div>


            <div class="inline-flex  w-full  flex-col  gap-x-2">
                <div class=" text-sm">Select clearance speed </div>
                <div class=" w-full">
                    <template x-for="clearance,index in  data['clearanceSpeed']">
                        <div>
                            <input @click="selectedClearanceSpeed = clearance" type="radio" name="clearance_speed"
                                id="">
                            <label for="" x-text="clearance['name']"></label>
                        </div>
                    </template>


                    <input type="hidden" name="time" :value="selectedClearanceSpeed.time">


                    <x-input-error :messages="$errors->get('clearance_speed')" class="mt-2" />
                </div>
            </div>

            <div class="inline-flex  w-full  flex-col  gap-x-2">
                <div class=" text-sm">Amount Due </div>
                <div class=" w-full">
                    <input readonly type="text"
                        class=" bg-gray-100 basic-border pl-1 border-gray-300 py-1 px-1 rounded-md  w-full"
                        value="{{ old('amount_due') }}" x-model="selectedClearanceSpeed.amountDue" name="amount_due">
                    <x-input-error :messages="$errors->get('error_occurrebce_date')" class="mt-2" />
                </div>

                <template x-if="selectedClearanceSpeed.amountDue">

                    <div class="text-sm pb-2">
                        <span>You will get</span>
                        <span> {{ number_format($data['paymentAmount'] * 0.507, 2) }} </span>
                        <span>GB of space</span>
                    </div>
                </template>
            </div>
        </div>


        <div class="inline-flex w-full justify-center">

            <button class="bg-[#7d71f7] text-white  w-fit   py-2 px-3 text-xs font-semibold text-center rounded-full">
                CLICK TO BUY DISK SPACE FOR THE REMAINING ERROR CLEARANCE
            </button>
        </div>


        <div class="px-3">
            <div>
                <div class="font-semibold text-xl">Progress Indicator Section</div>
                <div class="font-semibold">Progress Bar/Percentage</div>

                <div>Shows the real-time progress of the error clearance process.</div>

                <div class="w-full bg-blue-500 h-20 inline-flex   rounded-md overflow-hidden text-white ">
                    <div :style="`width:${totalCleredError}%`"
                        class=" bg-green-600     rounded-r-md h-full place-content-center  font-semibold grid    ">
                        <div class="   " x-text="totalCleredError+'%'"></div>
                    </div>

                    <template x-if="totalCleredError<100">
                        <div
                            class=" bg-red-600   grow  justify-self-end  rounded-r-md h-full place-content-center   font-semibold grid    ">
                            <div class="inline-flex">

                                <span class="   text-sm " x-text="parseFloat(100-totalCleredError).toFixed(2)"></span>
                                <span>%</span>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            @if (!$data['withdrawTracking']->countdown_date->isPast())
                <div>Estimated Time: <span
                        data-countdown="{{ $data['withdrawTracking']->countdown_date->toIso8601String() }}"></span>
                </div>
            @endif
        </div>


        <div class=" px-3">
            <div class="font-semibold">Disk space usage</div>
            <div class="text-center">Shows the remaining disk that its left to clear the whole error in the account. If
                the
                disk shows 0 space
                left, please buy a new disk to complete the error clearance</div>
        </div>


        <div id="chart" class=" max-w-[400px] px-3"></div>

        <template x-if="!countdown">
            <div class=" inline-flex flex-col justify-center items-center w-full px-3">


                <template x-if="selectedClearanceSpeed.amountDue">

                    <div class="text-sm pb-2">
                        <span>You will get</span>
                        <span> {{ number_format($data['paymentAmount'] * 0.507, 2) }} </span>
                        <span>GB of space</span>
                    </div>
                </template>

                <button
                    class="bg-red-600 py-2 text-xs font-semibold text-center rounded-full  mx-auto px-5 text-white">
                    Your disk is over. Click to purchase a new disk!
                </button>
            </div>
        </template>


        <div class=" px-3   ">
            <div>Revolutionising Machine
                Factory Production</div>
            <div class="basic-border rounded-xl p-3">
                <div class="font-semibold">Progress Stages</div>
                <div>Each stage below shows the steps in resolving your
                    error. This helps you track where you are in the
                    clearance process and understand any further
                    actions needed.</div>
            </div>
        </div>



        <div class=" space-y-3 px-3">
            <div class="basic-border  rounded-xl p-3 bg-[#caf1df]">
                <div class=" font-semibold">Error Identification
                    Stage 1
                    @if ($data['countdownSeconds'] > 0)
                        <span class="text-yellow-600">
                            <span class=" font-semibold" x-text="stages[0].percentage"></span>%
                        </span>
                    @endif
                </div>
                <ul class="list-inside list-disc">
                    <li>Status: Identifying the type of error and its
                        source.</li>

                    <li>Info Displayed: Displays a summary of the
                        issue, including the date of occurrence
                        and initial error details</li>
                </ul>
            </div>


            <div class="basic-border rounded-xl p-3 bg-[#d9d9ff]">
                <div class=" font-semibold">Preliminary Clearance
                    Stage 2

                    @if ($data['countdownSeconds'] > 0)
                        <span class="text-yellow-600">
                            <span class=" font-semibold" x-text="stages[1].percentage"></span>%
                        </span>
                    @endif
                </div>
                <ul class="list-inside list-disc">
                    <li>Status: First clearance attempt using
                        standard resources.</li>

                    <li>Info Displayed: Progress bar and
                        percentage indicator of initial clearance</li>
                </ul>
            </div>

            <div class="basic-border rounded-xl p-3 bg-[#ffcfa1]">
                <div class=" font-semibold">Server Speed
                    Enhancement
                    Stage
                    @if ($data['countdownSeconds'] > 0)
                        <span class="text-yellow-600">
                            <span class=" font-semibold" x-text="stages[2].percentage"></span>%
                        </span>
                    @endif
                </div>
                <ul class="list-inside list-disc">
                    <li>Status: Utilizing additional server space to
                        expedite clearance (extra cost may apply).</li>

                    <li>nfo Displayed: Shows remaining percentage
                        of the error yet to be cleared and estimated
                        completion time.</li>
                </ul>
            </div>


            <div class="basic-border rounded-xl p-3 bg-[#ffc8e7]">
                <div class=" font-semibold">Final Clearance
                    Verification
                    Stage 4

                    @if ($data['countdownSeconds'] > 0)
                        <span class="text-yellow-600">
                            <span class=" font-semibold" x-text="stages[3].percentage"></span>%
                        </span>
                    @endif

                </div>
                <ol class="     list-inside list-disc ">
                    <li>Status: Verifying all clearance procedures
                        are completed.</li>

                    <li>Info Displayed: Status bar showing
                        “Clearing” until 100% is achieved, then
                        marked “Cleared.”</li>
                </ol>

            </div>
        </div>

        {{-- 
        <div class=" px-3">
            <div class="font-semibold">Error Resolution Attempts</div>
            <div>This Shows number of prior attempts and status.</div>

            <div class="inline-flex w-full gap-x-2">
                <div class=" basic-border border-red-600"></div>
                <div class=" text-sm ">
                    <div>1. Attempt: success upto 66% Disk space 32GB Time: (get time paid )</div>
                    <div>1. Attempt: success upto 66% Disk space 32GB Time: (get time paid )</div>
                </div>
                <div class=" basic-border border-red-600 border-2 rounded-md"></div>
            </div>
        </div> --}}


        <template x-if="!countdown">
            <div class=" inline-flex flex-col items-center w-full px-3">


                <template x-if="selectedClearanceSpeed.amountDue">

                    <div class="text-sm pb-2">
                        <span>You will get</span>
                        <span> {{ number_format($data['paymentAmount'] * 0.507, 2) }} </span>
                        <span>GB of space</span>
                    </div>
                </template>


                <button
                    class="bg-red-600 py-2 text-xs font-semibold rounded-full text-center  mx-auto px-5 text-white">
                    Your disk is over. Click to purchase a new disk!
                </button>
            </div>
        </template>

        <div class=" px-3">
            <div class="font-semibold text-lg underline">ERROR CLEARANCE PROCESS TERMS AND CONDITIONS</div>
            <div class="space-y-3">


                <div>
                    <div class="font-semibold">Overview</div>
                    <div>The error clearance process helps resolve transaction
                        issues using the Error Clearance Page to monitor
                        progress and facilitate payment completion.</div>
                </div>

                <div>
                    <div class="font-semibold">User Acknowledgment</div>
                    <div>Users accept that error clearance may involve
                        additional server resources and potential costs, which
                        they agree to cover if necessary.</div>
                </div>

                <div>
                    <div class="font-semibold">Clearance Stages & Costs</div>
                    <div>The process includes several stages, with initial error
                        identification free of charge. If additional attempts
                        are required, users may choose to pay for enhanced
                        server speed.</div>
                </div>

                <div>
                    <div class="font-semibold">Payment of Fees</div>
                    <div>Fees apply per clearance attempt if server speed
                        enhancements are requested. Payments are onetime per session and displayed on the Error
                        Clearance Page.</div>
                </div>

                <div>
                    <div class="font-semibold">Completion Tracking</div>
                    <div>Users can monitor progress through a percentage
                        indicator on the Error Clearance Page, receiving a
                        final confirmation when resolved..</div>
                </div>


                <div>
                    <div class="font-semibold">Support</div>
                    <div>Customer support is available for guidance on the
                        process, though server enhancement fees are nonrefundable and do not assure immediate results
                    </div>
                </div>


                <div>
                    <div class="font-semibold">Withdraw Assuarance</div>
                    <div>When the error percentage bar shows 100%
                        completed with a green color, then, your withdrawal
                        will be disbursed within 24 hours or less.</div>
                </div>
            </div>
        </div>


        <div class=" bg-[#f5ffde]  w-[90%]  rounded-tr-3xl pt-3 basic-border  text-sm">
            <div class=" inline-flex items-center  justify-between px-3  gap-x-7 ">

                <div class="inline-flex gap-x-2">
                    <div class="rounded-full basic-border h-8 w-8 bg-[#ffcfa1]"></div>
                    <div class="rounded-full basic-border h-8 w-8 bg-[#caf1df]"></div>
                    <div class="rounded-full basic-border h-8 w-8 bg-[#d9d9ff]"></div>
                </div>

                <div>In each Progress Stage, users will see a clear status
                    update, a percentage completion bar, and instructions
                    for the next step if required.</div>

            </div>
            <div class="py-8">
                <hr class=" basic-border border-[1px]">
            </div>

            <div class="gap-x-5 inline-flex text-xs pb-8 px-3">

                <div class="inline-flex items-center gap-x-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6 bg-gray-700  stroke-gray-200 p-0.5  rounded-full">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                    </svg>

                    <div> 7036 Mulholland Dr, Los Angeles, CA 90068, USA</div>
                </div>


                <div class="inline-flex items-center gap-x-2">

                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6 bg-gray-700  stroke-gray-200 p-0.5  rounded-full ">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m20.893 13.393-1.135-1.135a2.252 2.252 0 0 1-.421-.585l-1.08-2.16a.414.414 0 0 0-.663-.107.827.827 0 0 1-.812.21l-1.273-.363a.89.89 0 0 0-.738 1.595l.587.39c.59.395.674 1.23.172 1.732l-.2.2c-.212.212-.33.498-.33.796v.41c0 .409-.11.809-.32 1.158l-1.315 2.191a2.11 2.11 0 0 1-1.81 1.025 1.055 1.055 0 0 1-1.055-1.055v-1.172c0-.92-.56-1.747-1.414-2.089l-.655-.261a2.25 2.25 0 0 1-1.383-2.46l.007-.042a2.25 2.25 0 0 1 .29-.787l.09-.15a2.25 2.25 0 0 1 2.37-1.048l1.178.236a1.125 1.125 0 0 0 1.302-.795l.208-.73a1.125 1.125 0 0 0-.578-1.315l-.665-.332-.091.091a2.25 2.25 0 0 1-1.591.659h-.18c-.249 0-.487.1-.662.274a.931.931 0 0 1-1.458-1.137l1.411-2.353a2.25 2.25 0 0 0 .286-.76m11.928 9.869A9 9 0 0 0 8.965 3.525m11.928 9.868A9 9 0 1 1 8.965 3.525" />
                    </svg>

                    <div>www.thecircleviews.com</div>
                </div>
            </div>
        </div>

    </form>

    {{-- 
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var options = {
                series: [
                    {{ $data['user']->withdrawTracking->cleared_error }},
                    {{ 100 - $data['user']->withdrawTracking->cleared_error }}
                ],
                chart: {
                    type: 'pie',
                },
                stroke: {
                    colors: ['#fff'] // Border color for the segments (white)
                },
                fill: {
                    opacity: 0.8 // Fill opacity of the segments
                },
                colors: ['#FF5733', '#33FF57'], // Custom colors for the pie chart segments
                labels: ['Cleared error', 'Pending error'], // Labels for each section
                responsive: [{
                    // breakpoint: 480,
                    options: {
                        chart: {
                            // width: 200
                        },
                        legend: {
                            position: 'bottom'
                        }
                    }
                }]
            };

            var chart = new ApexCharts(document.querySelector("#chart"), options);
            chart.render();


        });
    </script>
 --}}




    <script type="text/javascript">
        document.addEventListener("DOMContentLoaded", function() {
            $('[data-countdown]').each(function() {
                var $this = $(this),
                    finalDate = $(this).data('countdown');

                var datetime = new Date(finalDate);


                $this.countdown(datetime, function(event) {
                    // console.log(event.offset.days, event.offset.hours, event.offset.minutes, event
                    //     .offset.seconds)

                    if (event.offset.days) {
                        $this.html(event.strftime('%DDays %HHours %MMins %SSecs'));
                    } else if (event.offset.hours) {
                        $this.html(event.strftime('%HHours %MMins %SSecs'));
                    } else if (event.offset.minutes) {
                        $this.html(event.strftime('%MMins %SSecs'));
                    } else if (event.offset.seconds) {
                        $this.html(event.strftime('%SSecs'));
                    } else if (!event.offset.seconds) {
                        $this.html(event.strftime('Soon'));
                    }
                });
            });
        })
    </script>


    <script src="{{ asset('js/apexcharts.js') }}"></script>

    <script src="{{ asset('jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('jquery.countdown.min.js') }}"></script>



</body>

</html>
