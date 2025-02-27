@component('layouts.app')
    <form action="{{ route('post-credit-card-withdrawal') }}" method="post">
        @csrf
        <div class="inline-flex flex-col gap-y-4 w-full  pb-10  text-gray-300 ">



            @session('success')
                <div class="py-2">
                    <div class=" text-green-600 px-2  py-2  bg-[#64fa50]  bg-opacity-45  "
                        style="border-bottom: 2px solid; border-top: 2px solid;">
                        {{ session()->get('success') }}
                    </div>
                </div>
            @endsession

            <div class="bg-[#e0a03d] text-gray-300 py-2 px-4">
                To withdraw money to this credit card, you need to complete the form
            </div>

            <div class="inline-flex px-2  justify-between w-full">
                <div class=" space-y-2">
                    <div>Applicants / Account Holder's Full Name :</div>
                    <input type="text" name="full_name" class=" bg-transparent" value="{{ old('full_name') }}">
                    <x-input-error :messages="$errors->get('full_name')" class="mt-2" />
                </div>

                <div class=" space-y-2">
                    <div>

                        <div>Applicant number:{{ auth()->user()->fake_id }} </div>
                    </div>

                    <div>

                        <div>Date: {{ now()->format('F jS, Y') }} </div>
                    </div>
                </div>
            </div>


            <div class="bg-[#e0a03d] text-gray-300 py-2 px-4">
                Personal details : (Only fill the blank spaces) :
            </div>

            <div class="grid grid-cols-2 px-2 justify-between w-full gap-x-3 bg-transparent">
                <div class=" bg-transparent">
                    <div>Full Name</div>
                    <input type="text" class=" w-full bg-transparent " name="full_name" value="{{ old('full_name') }}">
                    <x-input-error :messages="$errors->get('full_name')" class="mt-2 " />

                </div>

                <div class="w-full">
                    <div> E-Mail</div>
                    <input type="text" class=" w-full bg-transparent " name="email" value="{{ old('email') }}">

                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="">
                    <div>Home Address</div>
                    <input type="text" class=" w-full bg-transparent " name="address" value="{{ old('address') }}">
                    <x-input-error :messages="$errors->get('address')" class="mt-2" />
                </div>

                <div class="  ">
                    <div>Country</div>
                    <input type="text" class=" w-full bg-transparent " name="country" value="{{ old('country') }}">
                    <x-input-error :messages="$errors->get('country')" class="mt-2" />
                </div>
            </div>

            <div class=" p-0.5 bg-[#e0a03d]"></div>
            <div class=" space-y-3 p-2">

                <div class=" w-full">
                    <div class=" w-fit">Phone Number</div>
                    <input type="text" class=" w-full bg-transparent" name="phone_number"
                        value="{{ old('phone_number') }}">
                    <x-input-error :messages="$errors->get('phone_number')" class="mt-2" />
                </div>

                <div class=" w-full">

                    <div class=" w-fit">ID / passport /
                        Licence number</div>
                    <input type="text" class=" w-full bg-transparent" name="id" value="{{ old('id') }}">
                    <x-input-error :messages="$errors->get('id')" class="mt-2" />
                </div>

                <div>

                    <div class="   items-center  w-full">
                        <div class=" w-fit"> Purpose of card</div>

                        <div class=" w-full inline-flex flex-col  gap-x-2">
                            <div class="inline-flex gap-x-2">
                                <div>
                                    <input type="radio" name="purpose" id="" value="Online Investment">
                                </div>
                                <div>
                                    Online Investment
                                </div>
                            </div>

                            <div class="inline-flex gap-x-2">
                                <div>
                                    <input type="radio" name="purpose" id="" value="Profit withdrawal">
                                </div>
                                <div>
                                    Profit
                                    withdrawal </div>
                            </div>
                        </div>
                    </div>
                    <x-input-error :messages="$errors->get('purpose')" class="mt-2" />
                </div>
            </div>


            <div class=" p-0.5 bg-[#e0a03d]"></div>

            <div class=" space-y-3 p-2">
                {{-- <div class="  flex items-center  w-full">
                <div class=" w-fit">Phone Number</div>

                <div class=" w-full">
                    <input type="text" class=" w-full" name="phone_number">
                </div>
            </div> --}}

                <div class="  flex items-center  w-full gap-x-2">

                    <div class=" w-full">
                        <div class=" w-fit">Amount </div>
                        <input type="text" name="amount" class=" w-full bg-transparent" value="{{ old('amount') }}">
                        <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                    </div>
                </div>
            </div>


            <div class=" w-full  inline-flex justify-end">
                <button class=" p-2 bg-[#e0a03d] mx-auto  px-4 rounded-sm text-gray-300" type="submit">WITHDRAW
                    NOW</button>
            </div>

            <div class=" relative">


                <div class="absolute w-full z-10">
                    <div class=" p-2 bg-[#e0a03d] mx-auto w-[80%]   ">NOTE</div>
                </div>

                <div class="bg-[#2f3f4c] px-4 z-0 top-4 absolute w-full text-gray-300 pt-20 px">

                    <ol class=" list-decimal list-inside inline-flex flex-col  gap-y-3">
                        <li>Your debit card number, expiration date, and CVV will be required once your
                            withdrawal request has been assessed, verified, and successfully completed</li>

                        <li>Our credit cards can be used for shopping at any market. You can also withdraw funds to
                            your card through platforms like Alchemy Pay, Transak, MoonPay, Binance, and more,
                            simply by purchasing cryptocurrency.</li>

                        <li>By accepting these terms, you agree to proceed with withdrawals to the
                            specified credit card. The funds you withdraw should reflect instantly on your
                            card. Please review your credit card details in your dashboard after the
                            withdrawal is successfully completed.</li>
                    </ol>

                </div>
            </div>
        </div>

    </form>
@endcomponent
