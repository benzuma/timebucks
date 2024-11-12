<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite(['resources/css/app.css'])
</head>

<body class=" space-y-6">

    <div class=" font-semibold">THE CIRCLE PROFITS AND DISBURSEMENT PROGRAMS</div>
    <div class="text-red-600 font-bold">WITHDRAWAL TRACKING (WITHDRAW AMOUNT IN USD)</div>

    <div>
        <div>Complete the form below sign up for membership</div>
        <div class="bg-gray-200 py-2 px-3">
            <div class="font-semibold">Description</div>
            <div>Clear up any processing issues with transparency on progress, estimated time,
                and server speed options.</div>
        </div>
    </div>
    {{-- 
    <div class="  space-y-3">
        <div class="font-semibold">Client information section</div>


        <div class="inline-flex  w-full  flex-col  gap-x-2">
            <div class=" text-sm">Client ID </div>
            <div class=" w-full">
                <input type="text" class=" bg-gray-100 basic-border border-gray-300 h-6  w-full"
                    value="{{ old('client_id') }}" name="client_id">
                <x-input-error :messages="$errors->get('client_id')" class="mt-2" />
            </div>
        </div>


        <div class="inline-flex  w-full  flex-col  gap-x-2">
            <div class=" text-sm">Full name </div>
            <div class=" w-full">
                <input type="text" class=" bg-gray-100 basic-border border-gray-300 h-6  w-full"
                    value="{{ old('full_name') }}" name="full_name">
                <x-input-error :messages="$errors->get('full_name')" class="mt-2" />
            </div>
        </div>

        <div class="inline-flex w-full  flex-col  gap-x-2">
            <div class=" text-sm">Latest Transaction Amount </div>
            <div class=" w-full">
                <input type="text" class=" bg-gray-100 basic-border border-gray-300 h-6  w-full"
                    value="{{ old('latest_transaction_amount') }}" name="latest_transaction_amount">
                <x-input-error :messages="$errors->get('latest_transaction_amount')" class="mt-2" />
            </div>
        </div>

        <div class="inline-flex  w-full  flex-col  gap-x-2">
            <div class=" text-sm">Error Occurrence Date </div>
            <div class=" w-full">
                <input type="text" class=" bg-gray-100 basic-border border-gray-300 h-6  w-full"
                    value="{{ old('error_occurrebce_date') }}" name="error_occurrebce_date">
                <x-input-error :messages="$errors->get('error_occurrebce_date')" class="mt-2" />
            </div>
        </div>
    </div>

    <div class="px-3 space-y-3">
        <div class="bg-slate-700 px-4 py-2 text-white rounded-md">
            <div class="font-semibold">Error Notification</div>
            <div>Display the error code, description, and last attempted action.</div>
        </div>
        <div class="bg-red-600 text-white px-4 py-2 rounded-md">
            <div>Display the error code, description, and last attempted action.</div>
        </div>
    </div> --}}

    <div>
        <div class="font-semibold text-lg">Error Clearance Form</div>
        <div>

            <input type="checkbox" name="" id="" class=" mr-2">
            <span>I acknowledge that the error clearance process may require substantial server resources. I accept
                that additional costs for server usage may apply during each attempt to resolve the error
                encountered on: [Date of Occurrence]. These costs reflect the server space necessary to expedite
                error clearance and ensure smooth processing.</span>
        </div>
    </div>

    <div class="">
        <div class="inline-flex  w-full  flex-col  gap-x-2">
            <div class=" text-sm">Error Occurrence Date </div>
            <div class=" w-full">
                <input type="text" class=" bg-gray-100 basic-border border-gray-300 h-6  w-full"
                    value="{{ old('error_occurrebce_date') }}" name="error_occurrebce_date">
                <x-input-error :messages="$errors->get('error_occurrebce_date')" class="mt-2" />
            </div>
        </div>


        <div class="inline-flex  w-full  flex-col  gap-x-2">
            <div class=" text-sm">Select clearance speed </div>
            <div class=" w-full">
                <div>
                    <input type="radio" name="clearance_speed" id="">
                    <label for="">Standard</label>
                </div>

                <div>
                    <input type="radio" name="clearance_speed" id="">
                    <label for="">High speed</label>
                </div>
                <div>
                    <input type="radio" name="clearance_speed" id="">
                    <label for="">Express</label>
                </div>
                <x-input-error :messages="$errors->get('error_occurrebce_date')" class="mt-2" />
            </div>
        </div>

        <div class="inline-flex  w-full  flex-col  gap-x-2">
            <div class=" text-sm">Error Occurrence Date </div>
            <div class=" w-full">
                <input type="text" class=" bg-gray-100 basic-border pl-1 border-gray-300 h-6  w-full"
                    value="{{ old('error_occurrebce_date') }}" name="error_occurrebce_date">
                <x-input-error :messages="$errors->get('error_occurrebce_date')" class="mt-2" />
            </div>
        </div>
    </div>



    <div class="bg-[#7d71f7] text-white mx-auto w-fit  py-2 px-3 text-center">
        <div>CLICK TO BUY DISK SPACE FOR THE REMAINING ERROR CLEARANCE</div>
    </div>


    <div>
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
        <div>
            <div class="font-semibold text-xl">Progress Indicator Section</div>
            <div class="font-semibold">Progress Bar/Percentage</div>

            <div>Shows the real-time progress of the error clearance process.</div>

            <div class="w-full bg-blue-500 h-20 inline-flex   rounded-md overflow-hidden text-white ">
                <div class=" bg-green-600  w-[80%]   rounded-r-md h-full place-content-center  font-semibold grid    ">
                    <div class="   ">66%</div>
                </div>

                <div
                    class=" bg-red-600   grow  justify-self-end  rounded-r-md h-full place-content-center   font-semibold grid    ">
                    <div class="   text-sm ">66%</div>
                </div>
            </div>
        </div>

        <div>Estimated Time: Time Hours: minutes Count down</div>
    </div>


    <div>
        <div class="font-semibold">Disk space usage</div>
        <div class="text-center">Shows the remaining disk that its left to clear the whole error in the account. If the
            disk shows 0 space
            left, please buy a new disk to complete the error clearance</div>
    </div>


    <div id="chart"></div>
    <div class=" inline-flex w-full">
        <button class="bg-red-600 py-2 rounded-md text-center  mx-auto px-5 text-white">
            Your disk is over. Click to purchase a new disk!
        </button>
    </div>


    <div>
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



    <div class=" space-y-3">
        <div class="basic-border  rounded-xl p-3 bg-[#caf1df]">
            <div>Error Identification
                Stage 1</div>
            <ul>
                <li>Status: Identifying the type of error and its
                    source.</li>

                <li>Info Displayed: Displays a summary of the
                    issue, including the date of occurrence
                    and initial error details</li>
            </ul>
        </div>


        <div class="basic-border rounded-xl p-3 bg-[#d9d9ff]">
            <div>Error Identification
                Stage 1</div>
            <ul>
                <li>Status: Identifying the type of error and its
                    source.</li>

                <li>Info Displayed: Displays a summary of the
                    issue, including the date of occurrence
                    and initial error details</li>
            </ul>
        </div>

        <div class="basic-border rounded-xl p-3 bg-[#ffcfa1]">
            <div>Error Identification
                Stage 1</div>
            <ul>
                <li>Status: Identifying the type of error and its
                    source.</li>

                <li>Info Displayed: Displays a summary of the
                    issue, including the date of occurrence
                    and initial error details</li>
            </ul>
        </div>

        <div class="basic-border rounded-xl p-3 bg-[#ffc8e7]">
            <div>Error Identification
                Stage 1</div>
            <ul>
                <li>Status: Identifying the type of error and its
                    source.</li>

                <li>Info Displayed: Displays a summary of the
                    issue, including the date of occurrence
                    and initial error details</li>
            </ul>
        </div>
    </div>

    <div class=" inline-flex w-full">
        <button class="bg-red-600 py-2 rounded-md text-center  mx-auto px-5 text-white">
            Your disk is over. Click to purchase a new disk!
        </button>
    </div>






    {{-- <script>
        document.addEventListener('DOMContentLoaded', function() {
            var options = {
                series: [14, 23],
                chart: {
                    type: 'polarArea',
                },
                stroke: {
                    colors: ['#fff']
                },
                fill: {
                    opacity: 0.8
                },
                responsive: [{
                    breakpoint: 480,
                    options: {
                        chart: {
                            width: 200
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





    <script src="{{ asset('js/apexcharts.js') }}"></script> --}}
</body>

</html>
