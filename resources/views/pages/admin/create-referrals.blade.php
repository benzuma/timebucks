@component('layouts.app')
    <form action="{{ route('submit.create.referrals') }}" method="POST">

        @csrf

        <div class="space-y-3 px-2">
            {{-- <div> {{ $data['freeReferrals'] }} FREE REFERRALS </div> --}}
            <div>
                <label for="first_name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Email</label>
                <input type="text" id="first_name" name="email"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                    placeholder="John" />

                <x-input-error :messages="$errors->get('email')" class="mt-2" />

            </div>


            {{-- <input type="hidden" value="{{ $data['freeReferrals'] }}" name="count"> --}}

            <div>
                <label for="">Plan</label>
                <select id="countries" name="plan"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                    @foreach ($data['plans'] as $plan)
                        <option value="{{ $plan['id'] }}">
                            {{ $plan['name'] }}
                        </option>
                    @endforeach
                </select>

                <x-input-error :messages="$errors->get('plan')" class="mt-2" />

            </div>


            {{-- <div class="iq-button "> --}}
            <button href="#" type="submit" class=" px-3   bg-[#7d71f7] rounded-md text-white font-semibold py-1">
                <span class="button-text">SUBMIT </span>
                </a>
            </button>
            {{-- </div> --}}
        </div>
    </form>
@endcomponent
