@component('layouts.app')
    <form action="{{ route('withdraw.submit') }}" method="post" x-data="{
        data: @js($data),
        selectedPaymentMethod: $persist({}),
        errors: @js($errors->getMessages()),
        oldValues: @js(old()),
        init() {
            console.log(@js(old()))
        },
    }">
        @csrf
        <div class="px-2 pt-20 pb-10 text-gray-300 ">
            @session('success')
                <div class="py-2">
                    <div class=" text-green-600 px-2  py-2  bg-[#64fa50]  bg-opacity-10  "
                        style="border-bottom: 2px solid; border-top: 2px solid;">
                        {{ session()->get('success') }}

                    </div>
                </div>
            @endsession

            <div class="inline-flex w-full justify-between text-sm  ">
                <div class=" inline-flex flex-col">
                    <div class="font-semibold">Withdrawal device IP</div>
                    <div style=" border: 1px solid rgb(181, 181, 181);" class=" rounded-sm  p-1 w-fit">
                        {{ $data['ipAddress'] }}
                    </div>
                    <input type="hidden" name="withdrawIp" value="{{ $data['ipAddress'] }}">
                </div>

                <div class="inline-flex flex-col gap-y-3 items-end">

                    <div class="inline-flex gap-x-2">
                        <div class=" uppercase font-semibold">order no</div>
                        <div class="">
                            @foreach (str_split($data['orderNumber']) as $item)
                                <button style=" border: 1px solid rgb(181, 181, 181);"
                                    class="   w-6 rounded-sm h-7 pl-1   ">
                                    {{ $item }} </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="inline-flex gap-x-2">
                        <div class=" uppercase font-semibold">Date</div>
                        <div class=" inline-flex gap-2">
                            @foreach (explode('/', $data['date']) as $item)
                                <button style=" border: 1px solid rgb(181, 181, 181);"
                                    class="   w-fit px-1 rounded-sm h-7 pl-1   ">
                                    {{ $item }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                    <input type="hidden" name="orderNumber" value="{{ $data['orderNumber'] }}">

                </div>
            </div>


            <div class="grid grid-cols-12 items-center gap-y-3 pt-5">
                <div class="inline-flex col-span-4  items-center gap-x-2 text-sm">
                    <div>
                        <div class="bg-orange-500 p-1"></div>
                    </div>
                    <div class="font-semibold uppercase ">VIEWERS CONTROL</div>
                </div>
                <div class="  text-xs col-span-8">expected direct invited referrals should be at least 15</div>


                <div class="inline-flex col-span-4  items-center gap-x-2 text-sm">
                    <div>
                        <div class="bg-orange-500 p-1"></div>
                    </div>
                    <div class="font-semibold uppercase ">WATCH HOURS CONTROL</div>
                </div>
                <div class="  text-xs col-span-8">Your invited referrals should have a total combined watch-time of 1500
                    minutes
                    and above</div>


                <div class="inline-flex col-span-4  items-center gap-x-2 text-sm">
                    <div>
                        <div class="bg-orange-500 p-1"></div>
                    </div>
                    <div class="font-semibold uppercase ">DEVIATION AND BALANCING</div>
                </div>
                <div class="  text-xs col-span-8">To increase our market content, at least 10 people must have actively
                    viewed
                    our content</div>


                <div class="inline-flex col-span-4  items-center gap-x-2 text-sm">
                    <div>
                        <div class="bg-orange-500 p-1"></div>
                    </div>
                    <div class="font-semibold uppercase ">TRUST SCORE</div>
                </div>
                <div class="  text-xs col-span-8">To increase our market content, you must have a total watch time minutes
                    of
                    350 minutes
                    and above.</div>
            </div>



            <div class=" space-y-4">
                <div class="mt-12 bg-orange-600 p-2  font-semibold text-white">Individual Member Contact Information :</div>
                <div class="md:grid md:grid-cols-12 flex flex-col  gap-x-3 gap-y-4 ">
                    <div class="inline-flex col-span-6  flex-col  gap-x-2 ">
                        <div class=" text-sm">First name </div>
                        <input type="text" class=" py-1  basic-border border-gray-300 bg-transparent   rounded-md w-full"
                            value="{{ old('firstname') }}" name="firstname">

                        <x-input-error :messages="$errors->get('firstname')" class="mt-2" />
                    </div>
                    <div class="inline-flex col-span-6  flex-col  gap-x-2">
                        <div class=" text-sm">Last name </div>
                        <div class=" w-full">
                            <input type="text" value="{{ old('lastname') }}"
                                class="  basic-border border-gray-300  bg-transparent py-1 pl-1  rounded-md w-full"
                                name="lastname">
                            <x-input-error :messages="$errors->get('lastname')" class="mt-2" />
                        </div>
                    </div>
                    <div class="inline-flex col-span-12  flex-col  gap-x-2">
                        <div class=" text-sm">Address </div>
                        <div class=" w-full">
                            <input type="text" value="{{ old('address') }}"
                                class="  basic-border border-gray-300 py-1 pl-1  rounded-md bg-transparent  w-full"
                                name="address">
                            <x-input-error :messages="$errors->get('address')" class="mt-2" />
                        </div>
                    </div>
                    <div class="inline-flex col-span-4  flex-col  gap-x-2">
                        <div class=" text-sm">Phone no </div>
                        <div class=" w-full">
                            <input type="text"
                                class="  basic-border bg-transparent border-gray-300 py-1 pl-1  rounded-md  w-full"
                                value="{{ old('phone_number') }}" name="phone_number">
                            <x-input-error :messages="$errors->get('phone_number')" class="mt-2" />
                        </div>
                    </div>
                    <div class="inline-flex col-span-4  flex-col  gap-x-2">
                        <div class=" text-sm">Email </div>
                        <div class=" w-full">
                            <input type="text"
                                class="  basic-border bg-transparent border-gray-300 py-1 pl-1  rounded-md  w-full"
                                value="{{ old('email') }}" name="email">
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>
                    </div>
                    <div class="text-xs col-span-12">Enter the amount in USD. (Note* the amount may be converted to
                        {{ userCurrency() }} when you
                        withdraw with local methods.)</div>
                    <div class="inline-flex col-span-12  w-full flex-col  gap-x-2">
                        <div class=" text-sm">Amount(USD) </div>
                        <div class=" w-full">
                            <input type="number"
                                class="  basic-border bg-transparent  border-gray-300 py-1 pl-1  rounded-md  w-full"
                                value="{{ old('amount') }}" name="amount">
                            <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                        </div>
                    </div>
                </div>

                <div class=" pt-8">
                    <div class="font-semibold">Select Payment method</div>
                    <x-input-error :messages="$errors->get('method')" class="mt-2" />
                    <div class="grid grid-cols-2 px-2 gap-2">
                        <template x-for="item,index  in data['paymentMethods']" :key="index">
                            <div>
                                <input type="radio" :id="item.id" name="hosting" :value="item.id"
                                    class="hidden peer">
                                <label :for="item.id" @click="selectedPaymentMethod = item"
                                    class="inline-flex text-gray-400 items-center basic-border justify-between w-full border-2  p-3 bg-gray-800  border-gray-400 rounded-lg cursor-pointer  peer-checked:border-cyan-600  peer-checked:text-cyan-600 hover:text-gray-600 hover:bg-gray-900 ">
                                    <div class="block">
                                        {{-- <div class="w-full text-lg font-semibold">500-1000 MB</div> --}}
                                        <div class="w-full" x-text="item.name"></div>
                                    </div>
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                                    </svg>

                                </label>
                            </div>
                            {{-- <div class=" inline-flex items-center gap-x-2">
                                <input @click="selectedPaymentMethod = item" type="radio" :value="item.id"
                                    :checked="selectedPaymentMethod.id == item.id" name="method" id="">
                                <label x-text="item.name" for="method">

                                </label>
                            </div> --}}
                        </template>
                        <input type="hidden" name="method" x-model="selectedPaymentMethod.id">
                    </div>
                </div>
            </div>

            <template x-if="selectedPaymentMethod.instructions">

                <div class=" pt-5">
                    <div class="font-semibold text-sm">INSTRUCTIONS</div>
                    <div class=" text-xs" x-html="selectedPaymentMethod.instructions"></div>
                </div>
            </template>



            <div class=" space-y-4">
                <div class=" bg-orange-600 p-2 mt-12  font-semibold text-white">Enter Payment Details :</div>
                <div class="grid grid-cols-2 gap-x-3 gap-y-4 ">

                    <template x-for="type,name in selectedPaymentMethod.inputs">
                        <div class="inline-flex flex-col   gap-x-2">
                            <div class=" text-sm capitalize" x-text="name"> </div>
                            <input :type="type"
                                class="  basic-border border-gray-300 py-1 bg-transparent pl-1  rounded-md"
                                :value="oldValues[name.toLowerCase().replace(/ /g, '_')]"
                                :name="name.toLowerCase().replace(/ /g, '_')">
                            <template x-for="item,index in errors[name.toLowerCase().replace(/ /g, '_')]">
                                <div class=" text-sm text-red-600" x-text="item"></div>
                            </template>
                        </div>
                    </template>
                </div>

            </div>

            <div class="inline-flex justify-between  items-center w-full pt-10">

                <button class=" bg-gray-600 py-2 font-semibold mx-auto  px-4 text-white">Submit withdrawal request</button>
            </div>


        </div>
    </form>
@endcomponent
