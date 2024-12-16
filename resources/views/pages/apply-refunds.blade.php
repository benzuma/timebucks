<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    @vite('resources/css/app.css')
</head>

<body>
    <form class=" px-2 space-y-6 pt-10 pb-6" action="{{ route('submit-refund-agreement') }}" method="post">
        @csrf


        @session('status')
            <div class="text-white p-2 bg-green-500 text-sm rounded-md">
                {{ session()->get('status') }}
            </div>
        @endsession

        <div class=" ">
            <div class="inline-flex items-center gap-x-4">
                <div>
                    <img class=" h-14" src="{{ asset('iconrefund.png') }}" alt="">
                </div>
                <div class=" border-l-2 h-12 border-yellow-600"></div>
                <div class="text-yellow-600">
                    <div class=" font-bold text-4xl font-serif">FREE REFUND FORMS</div>
                    <div class=" font-semibold text-xl">SECURITY AND REFUND GUARANTEE</div>
                </div>
            </div>
        </div>

        <div class="space-y-3">
            <div class="  ">
                <div for="" class="  text-sm">Name</div>
                <input type="text" name="name" value="{{ old('name') ?? auth()->user()->name }}"
                    class=" w-full rounded-md ">
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div class=" inline-flex w-full gap-x-3">
                <div class="    w-full">
                    <div for="" class="  text-sm">Date</div>
                    <input type="date" name="date" value="{{ old('date') ?? now()->format('Y-m-d') }}"
                        class=" w-full rounded-md ">
                    <x-input-error :messages="$errors->get('date')" class="mt-2" />
                </div>
                <div class=" w-full  ">
                    <div for="" class="  text-sm">Amount</div>
                    <input type="text" name="amount" value="{{ old('amount') }}" class=" w-full rounded-md ">
                    <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                </div>
            </div>

            <div class=" w-full  ">
                <div for="" class="  text-sm">Address</div>
                <textarea class=" w-full rounded-md " value="{{ old('address') }}" name="address"> </textarea>
                <x-input-error :messages="$errors->get('address')" class="mt-2" />
            </div>


            <div class=" inline-flex w-full gap-x-3">
                <div class="    w-full">
                    <div for="" class="  text-sm">City</div>
                    <input type="text" name="city" value="{{ old('city') }}" class=" w-full rounded-md ">
                    <x-input-error :messages="$errors->get('city')" class="mt-2" />
                </div>
                <div class=" w-full  ">
                    <div for="" class="  text-sm">Phone number</div>
                    <input type="text" name="phone_number" value="{{ old('phone_number') }}"
                        class=" w-full rounded-md ">
                    <x-input-error :messages="$errors->get('phone_number')" class="mt-2" />
                </div>
            </div>

            <div class=" inline-flex w-full gap-x-3">
                <div class="    w-full">
                    <div class=" w-full  ">
                        <div for="" class="  text-sm">email</div>
                        <input type="text" name="email" value="{{ old('email') ?? auth()->user()->email }}"
                            class=" w-full rounded-md ">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>
                </div>
            </div>



            <div class=" space-y-3">
                <div class="inline-flex font-semibold  w-full justify-between ">
                    <div>SELECT A REASON FOR THE CLASS REFUND</div>
                    <div>SELECT</div>
                </div>
                <x-input-error :messages="$errors->get('reason')" class="mt-2" />

                <div class=" space-y-2">
                    <div class="inline-flex  w-full justify-between ">
                        <div>Technical Issues Preventing Access</div>
                        <div>
                            <input type="radio" name="reason" value="Technical Issues Preventing Access"
                                id="">
                        </div>
                    </div>

                    <div class="inline-flex  w-full justify-between ">
                        <div>Content Not Meeting Expectations</div>
                        <div>
                            <input type="radio" name="reason" value="Content Not Meeting Expectations"
                                id="">
                        </div>
                    </div>


                    <div class="inline-flex  w-full justify-between ">
                        <div>Change in Personal Circumstances</div>
                        <div>
                            <input type="radio" name="reason" value="Change in Personal Circumstances"
                                id="">
                        </div>
                    </div>

                    <div class="inline-flex  w-full justify-between ">
                        <div>Duplicate Payments or Errors</div>
                        <div>
                            <input type="radio" name="reason" value="Duplicate Payments or Errors" id="">
                        </div>
                    </div>

                    <div class="inline-flex  w-full justify-between ">
                        <div>Class Cancellation or Unavailability</div>
                        <div>
                            <input type="radio" name="reason" value="Class Cancellation or Unavailability"
                                id="">
                        </div>
                    </div>
                </div>
            </div>


            <div class="  space-y-1">
                <div class="font-semibold">Describe the reason for the refund selected above in details</div>

                <textarea name="description" id="" rows="4" class=" w-full  rounded-md"></textarea>

                <x-input-error :messages="$errors->get('description')" class="mt-2" />

                <div class="text-xs">Refunds are only applicable for payments made within 7 days from the date of
                    payment.
                    We
                    are committed to providing a seamless and
                    transparent refund process, which is entirely free of charge. Once your refund request is approved,
                    it
                    will
                    be processed and completed
                    within 72 hours. Thank you for your understanding and trust in our platform.</div>
            </div>

            <div class=" space-y-1">
                <div>I am aware that it is my duty to submit truthful information.</div>
                <div class="inline-flex gap-x-3 items-center">
                    <input type="checkbox" name="aware" id="">
                    <div>I agree to the terms of service.</div>
                </div>
                <x-input-error :messages="$errors->get('agree')" class="mt-2" />
                <div>
                    <button class="font-semibold border-black rounded-full px-4 uppercase py-2 border-2">Submit refund
                        form</button>
                </div>

            </div>

    </form>


</body>

</html>
