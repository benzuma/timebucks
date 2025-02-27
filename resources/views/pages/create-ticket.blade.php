@component('layouts.app')
    <div class="px-2">

        <form action="{{ route('support.ticket.user.create') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class=" w-full  bg-transparent text-gray-300 p-4  space-y-3">
                <div class="font-semibold  uppercase">contact support now</div>
                <div class=" text-sm">

                    You can communicate with our support about any issue that you have. Note* For better understanding,
                    please upload a proof in the upload proof section. Also, for faster service, only write one message at a
                    time. Do not write multiple messages
                </div>

                @session('fail')
                    <div class="text-red-600 text-xs">
                        {{ session()->get('fail') }}
                    </div>
                @endsession

                <div>
                    <label for="">Title</label>
                    <input type="text" name="subject" placeholder="Enter title" class="bg-transparent rounded-md  w-full"
                        value="{{ old('subject') }}">
                    <x-input-error :messages="$errors->get('subject')" class="mt-2" />
                </div>

                <div>
                    <label for="">Message body</label>
                    <textarea name="content" placeholder="Enter message body here" id="" class=" bg-transparent  rounded-md w-full"
                        rows="5">{{ old('content') }}</textarea>

                    <x-input-error :messages="$errors->get('content')" class="mt-2" />
                </div>

                <div>
                    <input type="file" value="{{ old('attachments[]') }}" name="attachments[]" multiple
                        placeholder="Enter amount"
                        class="bg-transparent rounded-md placeholder:rounded-md w-full border p-2 border-gray-400"
                        value="">

                    <x-input-error :messages="$errors->get('attachments[]')" class="mt-2" />

                </div>
                <div class="inline-flex w-full justify-end">

                    <div class="iq-button  ">
                        <button href="#" type="submit"
                            class="btn text-uppercase  bg-[#7d71f7] rounded-md text-white font-semibold px-3 py-1 position-relative">
                            <span class="button-text">SUBMIT</span>
                            </a>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endcomponent
