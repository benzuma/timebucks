<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <div class=" px-3 text-gray-200 bg-slate-900 pb-20 pt-5" x-data="{
        terms: false
    }">
        <form action="{{ route('submit-refund-agreement') }}" method="post">
            @csrf
            <div class=" inline-flex gap-x-2 items-center ">

                <img src="{{ asset('logo.png') }}" class=" h-10" alt="">
                <div class="font-semibold uppercase text-xlhttps://streamlabstv.com/subscriptions">
                    {{ config('app.name') }}
                </div>
            </div>
            <div class=" pt-10 space-y-5">

                <div class="inline-flex w-full justify-between">
                    <div>Refund agreement entered on</div>
                    <div> {{ now() }} </div>
                </div>
                <div class=" grid gap-3  sm:grid-cols-2 ">
                    <div class="  space-y-3">
                        <div class="font-semibold">User Details</div>
                        <div>
                            <div class=" text-sm">Name: </div>
                            <input type="text"
                                class=" bg-gray-100 rounded-md   bg-transparent border border-gray-300  py-1 px-2   w-full"
                                value="{{ old('name') }}" name="name" placeholder=" Enter your name">
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>
                        <div>
                            <div class=" text-sm">Address: </div>
                            <input type="text"
                                class=" bg-gray-100 rounded-md   bg-transparent border border-gray-300  py-1 px-2   w-full"
                                value="{{ old('address') }}" name="address">
                            <x-input-error :messages="$errors->get('address')" class="mt-2" />
                        </div>
                        <div>
                            <div class=" text-sm">Postal code: </div>
                            <input type="text"
                                class=" bg-gray-100 rounded-md   bg-transparent border border-gray-300  py-1 px-2   w-full"
                                value="{{ old('postal_code') }}" name="postal_code">
                            <x-input-error :messages="$errors->get('postal_code')" class="mt-2" />
                        </div>

                        <div>
                            <div class=" text-sm">Email: </div>
                            <input type="text"
                                class=" bg-gray-100 rounded-md   bg-transparent border border-gray-300  py-1 px-2   w-full"
                                value="{{ old('email') }}" name="email">
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div>
                            <div class=" text-sm">Phone number: </div>
                            <input type="text"
                                class=" bg-gray-100 rounded-md   bg-transparent border border-gray-300  py-1 px-2   w-full"
                                value="{{ old('phone_number') }}" name="phone_number">
                            <x-input-error :messages="$errors->get('phone_number')" class="mt-2" />
                        </div>

                    </div>

                    <div class="  space-y-3">
                        <div class="font-semibold"></div>
                        <div>
                            <div class=" text-sm">Country: </div>
                            <input type="text"
                                class=" bg-gray-100 rounded-md   bg-transparent border border-gray-300  py-1 px-2   w-full"
                                value="{{ old('country') }}" name="country">
                            <x-input-error :messages="$errors->get('country')" class="mt-2" />
                        </div>
                        <div>
                            <div class=" text-sm">ID number: </div>
                            <input type="text"
                                class=" bg-gray-100 rounded-md   bg-transparent border border-gray-300  py-1 px-2   w-full"
                                value="{{ old('id_number') }}" name="id_number">
                            <x-input-error :messages="$errors->get('id_number')" class="mt-2" />
                        </div>
                        <div>
                            <div class=" text-sm">Payment method name: </div>
                            <input type="text"
                                class=" bg-gray-100 rounded-md   bg-transparent border border-gray-300  py-1 px-2   w-full"
                                value="{{ old('payment_method_name') }}" name="payment_method_name">
                            <x-input-error :messages="$errors->get('payment_method_name')" class="mt-2" />
                        </div>
                        <div>
                            <div class=" text-sm">Payment account: </div>
                            <input type="text"
                                class=" bg-gray-100 rounded-md   bg-transparent border border-gray-300  py-1 px-2   w-full"
                                value="{{ old('payment_account') }}" name="payment_account">
                            <x-input-error :messages="$errors->get('payment_account')" class="mt-2" />
                        </div>
                        <div>
                            <div class=" text-sm">Address: </div>
                            <input type="text"
                                class=" bg-gray-100 rounded-md   bg-transparent border border-gray-300  py-1 px-2   w-full"
                                value="{{ old('address') }}" name="address">
                            <x-input-error :messages="$errors->get('address')" class="mt-2" />
                        </div>
                    </div>
                </div>


                <div class=" space-y-2 text-sm">

                    <div>
                        <div class="font-semibold">1. Error type</div>
                        <div>Our report shows that there is still a technical error in your withdrawal request leading
                            to a
                            prolonged delay until now Uncleared error type: {{ $data['errorDescription'] }} </div>
                    </div>

                    <div>
                        <div class="font-semibold">2. Overview of Refund Policy</div>
                        <div>At STV SHOWS, we strive to ensure complete satisfaction with your experience. Our refund
                            policy
                            provides reassurance that you can trust our services and financial transactions.</div>
                    </div>

                    <div>
                        <div class="font-semibold">3. Eligibility Criteriat</div>
                        <div>Refund requests are eligible if the service or product purchased fails to meet the agreed
                            standards.
                            This includes
                            instances of service disruptions or failures to deliver promised features after your
                            payment.
                        </div>
                    </div>

                    <div>
                        <div class="font-semibold">4. Time Frame for Refund Requests</div>
                        <div>To qualify for a refund, you must submit your request within 90 days of your payment date.
                            We
                            encourage
                            prompt communication if you encounter any issues to facilitate swift resolution.</div>
                    </div>


                    <div>
                        <div class="font-semibold">5. Process for Requesting a Refund</div>
                        <div>To initiate your refund, please fill all required details in this form and submit. Include
                            your
                            payment
                            details and a clear explanation of the reason for your request. Our team will assess your
                            situation
                            and
                            guide you on the next steps.</div>
                    </div>

                    <div>
                        <div class="font-semibold">6. Processing Time</div>
                        <div>Upon approval, refunds will be processed within 7 business days. The refunded amount will
                            be
                            credited
                            back to your original payment method, and you will receive an email confirmation once the
                            transaction is
                            complete.</div>
                    </div>


                    <div>
                        <div class="font-semibold">7. Customer Support</div>
                        <div>If you have any questions or need assistance regarding your refund, our dedicated customer
                            support
                            team
                            is available to help. We are committed to ensuring a smooth experience for all our users.
                        </div>
                    </div>

                    <div>
                        <div class="font-semibold">8. Our Commitment to You</div>
                        <div>At STV SHOWS, your satisfaction is our top priority. We stand by our promise to provide
                            quality
                            service
                            and will honor our refund guarantee should you experience any issues after your payment.
                            Thank
                            you
                            for
                            being a valued member of our community!</div>
                    </div>
                </div>


                <div>
                    <div class="font-lg text-lg">
                        REFUND LETTER AND ACCOUNT
                    </div>
                    <div>In less than 500 words, please explain your refund requirements and the terms you have for your
                        refund.
                        Also, clearly indicate where the refund should be paid to</div>
                </div>

                <div>

                    <textarea placeholder="Type here..." name="letter" id="" cols="30"
                        class=" w-full rounded-md placeholder:text-gray-600 bg-transparent p-2 text-gray-300">{{ old('letter') }}</textarea>
                    <x-input-error :messages="$errors->get('letter')" class="mt-2" />

                </div>


                <div>
                    <div class="text-end font-bold">
                        Total Due :
                    </div>
                    <div class="text-end text-3xl font-bold">
                        ${{ number_format($data['transactions']->sum('amount'), 2) }}
                    </div>
                </div>

                {{-- <div class="inline-flex justify-between"> --}}

                <div>

                    <div class="grid text-white font-semibold   grid-cols-12 w-full text-sm bg-[#00b3d8]">
                        <div class=" col-span-1 py-2 px-2 border-gray-500  border ">SL</div>
                        <div class=" col-span-4 py-2 px-2 border  border-gray-500 uppercase">TRANSACTION TYPE</div>
                        <div class=" col-span-7 py-2 border   border-gray-500 inline-flex justify-between px-2">
                            <div class=" font-semibold">DATE </div>
                            <div class=" font-semibold">AMOUNT</div>

                        </div>
                        {{-- <div class=" col-span-7 py-2 border   border-gray-500 inline-flex justify-between px-2">
                            TRANSACTION TYPE</div> --}}
                        {{-- <div class=" col-span-5 py-2 border  border-gray-500">
                        </div> --}}
                    </div>
                    @foreach ($data['transactions'] as $key => $transaction)
                        <div class="grid   grid-cols-12 w-full text-sm ">
                            <div class=" col-span-1 py-2 px-2 border-gray-500  border"> {{ $key + 1 }} </div>
                            <div class=" col-span-4 py-2 px-2 border  border-gray-500 uppercase">
                                {{ strtolower($transaction->type_text) }}
                            </div>
                            <div class=" col-span-7 py-2 border   border-gray-500 inline-flex justify-between px-2">
                                <div class=" font-semibold">{{ $transaction->tax_date }} </div>
                                <div class=" font-semibold">${{ number_format($transaction->amount, 2) }} </div>
                            </div>
                        </div>
                    @endforeach

                    <div class="grid   grid-cols-12 w-full text-sm pt-2 ">
                        <div class=" col-span-1 py-2 px-2 border-gray-500 "> </div>
                        <div class=" col-span-4 py-2 px-2   border-gray-500"></div>
                        <div class=" col-span-7 py-2 px-2  inline-flex justify-between  border-gray-500">
                            <div class=" font-semibold">Total:</div>
                            <div class=" font-semibold">${{ number_format($data['transactions']->sum('amount'), 2) }}
                            </div>
                        </div>
                    </div>
                </div>

                <input type="hidden" name="amount" value="{{ $data['amountToPay'] }}">


                <div>
                    {{-- <div>Phone number : 123-456-7890 </div> --}}
                    <div>Website: {{ config('app.url') }} </div>
                    {{-- <div>Email : {{ config('app.support') }} </div> --}}
                    <div>Address : 123 Baker Street, London, NW1 6XE </div>
                </div>

                <div class=" inline-flex items-center gap-x-2">
                    <input type="checkbox" x-model="terms" name="terms">
                    <label for="">Accept refund terms and conditions</label>
                </div>

                <template x-if="terms">
                    <div class="inline-flex justify-end w-full">
                        <div class="mx-auto w-full justify-end   inline-flex my-10">
                            <button class=" text-white  bg-rose-600 px-4 rounded-sm py-2 text-xs font-semibold">
                                Submit my refund form and pay refund processing fee of
                                ${{ number_format($data['amountToPay'], 2) }} USD </button>
                        </div>
                    </div>
                </template>
                {{-- </div> --}}

            </div>
        </form>

        <div class=" text-center px-3 text-xs">Note* Depending on your transaction report, sometimes, a refund
            consultation
            fee
            might be required. However,
            this fee is non refundable</div>
    </div>
</body>

</html>
