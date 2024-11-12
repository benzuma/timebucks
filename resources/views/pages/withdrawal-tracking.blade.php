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
    </div>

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
    </div>


</body>

</html>
