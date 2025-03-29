@component('layouts.app')


    <div class="px-2 space-y-4 pb-28">

        {{--
        <div> Customer support: Margret </div>
        <div> Status: Online </div> --}}

        @if (in_array(auth()->user()->email, config('app.superadmins')) ||
                in_array(auth()->user()->email, config('app.customer-cares')))
            <div class=" w-full text-white bg-[#7d71f7] rounded-xl p-4  space-y-3">
                <div class="  space-y-2 ">
                    <div class="font-semibold">DETAILS</div>
                    <div class=" inline-flex gap-x-2 items-center">
                        <div>
                            Email:
                        </div>
                        <div>
                            {{ $data['ticket']['user']['email'] }}
                        </div>

                        <div>
                            <button class=" bg-slate-900 p-1 rounded-md hover:scale-125 transition-all"
                                onclick="copy('{{ $data['ticket']['user']['email'] }}')">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class=" h-5">
                                    <path fill-rule="evenodd"
                                        d="M7.502 6h7.128A3.375 3.375 0 0 1 18 9.375v9.375a3 3 0 0 0 3-3V6.108c0-1.505-1.125-2.811-2.664-2.94a48.972 48.972 0 0 0-.673-.05A3 3 0 0 0 15 1.5h-1.5a3 3 0 0 0-2.663 1.618c-.225.015-.45.032-.673.05C8.662 3.295 7.554 4.542 7.502 6ZM13.5 3A1.5 1.5 0 0 0 12 4.5h4.5A1.5 1.5 0 0 0 15 3h-1.5Z"
                                        clip-rule="evenodd" />
                                    <path fill-rule="evenodd"
                                        d="M3 9.375C3 8.339 3.84 7.5 4.875 7.5h9.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-9.75A1.875 1.875 0 0 1 3 20.625V9.375ZM6 12a.75.75 0 0 1 .75-.75h.008a.75.75 0 0 1 .75.75v.008a.75.75 0 0 1-.75.75H6.75a.75.75 0 0 1-.75-.75V12Zm2.25 0a.75.75 0 0 1 .75-.75h3.75a.75.75 0 0 1 0 1.5H9a.75.75 0 0 1-.75-.75ZM6 15a.75.75 0 0 1 .75-.75h.008a.75.75 0 0 1 .75.75v.008a.75.75 0 0 1-.75.75H6.75a.75.75 0 0 1-.75-.75V15Zm2.25 0a.75.75 0 0 1 .75-.75h3.75a.75.75 0 0 1 0 1.5H9a.75.75 0 0 1-.75-.75ZM6 18a.75.75 0 0 1 .75-.75h.008a.75.75 0 0 1 .75.75v.008a.75.75 0 0 1-.75.75H6.75a.75.75 0 0 1-.75-.75V18Zm2.25 0a.75.75 0 0 1 .75-.75h3.75a.75.75 0 0 1 0 1.5H9a.75.75 0 0 1-.75-.75Z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>

                    </div>

                    <div>Country: {{ $data['ticket']->user->country->name ?? '' }} </div>
                    <div>Subject: {{ $data['ticket']['subject'] }} </div>
                    <div>Date: {{ $data['ticket']['created_at'] }} <span class="text-xs">
                            ({{ $data['ticket']['date'] }})
                        </span>
                    </div>


                </div>
            </div>
        @endif



        <form action="{{ route('support.ticket.user.edit') }}" method="post" class=" text-gray-300"
            enctype="multipart/form-data">
            @csrf
            <div class=" w-full   p-4  space-y-3 text-gray-300">
                <div class="font-semibold ">ADD NEW MESSAGE</div>

                <input type="hidden" name="ticket" value="{{ $data['ticket']['id'] }}">

                @session('fail')
                    <div class="text-red-600 text-xs">
                        {{ session()->get('fail') }}
                    </div>
                @endsession

                <div>
                    <label for="">Message body</label>
                    <textarea name="content" placeholder="Enter message body" id=""
                        class=" bg-transparent text-gray-300  rounded-md  w-full" rows="5">{{ old('content') }}</textarea>

                    <x-input-error :messages="$errors->get('content')" class="mt-2" />
                </div>

                <div>
                    <label for="">Inclusions (optional) </label>
                    <input type="file" value="{{ old('attachments[]') }}" name="attachments[]" multiple
                        class="bg-transparent  rounded-md w-full border p-2 border-gray-400" value="">
                    <x-input-error :messages="$errors->get('attachments[]')" class="mt-2" />
                </div>
                <div class="inline-flex w-full justify-end">

                    <div class="iq-button  ">
                        <button href="#" type="submit"
                            class="btn text-uppercase bg-[#7d71f7] text-white  font-semibold px-3 py-1 rounded-full position-relative">
                            <span class="button-text">SUBMIT NEW MESSAGE</span>
                            </a>
                        </button>
                    </div>
                </div>
            </div>
        </form>

        @if (in_array(auth()->user()->email, config('app.superadmins')) ||
                in_array(auth()->user()->email, config('app.customer-cares')))
            @if (
                $data['ticket']->messages->first()['sent_by'] == $data['ticket']['user_id'] &&
                    !$data['ticket']->messages->first()['viewed']
            )
                <div x-init="axios.post('{{ route('support.ticket.user.message.viewed', ['id' => $data['ticket']->messages->first()['id']]) }}');">
                </div>
            @endif
        @elseif (!in_array(auth()->user()->email, config('app.superadmins')))
            @if (
                $data['ticket']->messages->first()['sent_by'] != $data['ticket']['user_id'] &&
                    !$data['ticket']->messages->first()['viewed']
            )
                <div x-init="axios.post('{{ route('support.ticket.user.message.viewed', ['id' => $data['ticket']->messages->first()['id']]) }}');">
                </div>
            @endif
        @endif


        <script>
            const copy = (value) => {
                navigator.clipboard.writeText(value)
                    .then(function() {
                        // toastify().success('COPIED!');
                    })
                    .catch(function(error) {
                        console.error('Copy failed', error);
                        // toastify().error('Failed to copy');
                    });
            }
        </script>


        @foreach ($data['ticket']->messages as $message)
            <div class=" w-full text-white bg-[#7d71f7] rounded-xl p-4  space-y-3">
                <div class=" ">

                    <div class="inline-flex w-full justify-between">

                        <label class="  capitalize" for="">
                            {{ strtolower($message->sent_by == $data['ticket']['user_id'] ? $data['ticket']['user']['name'] : config('app.ticket-support-name')) }}
                        </label>
                        @if (in_array(auth()->user()->email, config('app.superadmins')))
                            <button class=" bg-slate-900  p-1 rounded-md hover:scale-125 transition-all"
                                onclick="copy('{{ $message['content'] }}')">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                    class="size-6">
                                    <path fill-rule="evenodd"
                                        d="M7.502 6h7.128A3.375 3.375 0 0 1 18 9.375v9.375a3 3 0 0 0 3-3V6.108c0-1.505-1.125-2.811-2.664-2.94a48.972 48.972 0 0 0-.673-.05A3 3 0 0 0 15 1.5h-1.5a3 3 0 0 0-2.663 1.618c-.225.015-.45.032-.673.05C8.662 3.295 7.554 4.542 7.502 6ZM13.5 3A1.5 1.5 0 0 0 12 4.5h4.5A1.5 1.5 0 0 0 15 3h-1.5Z"
                                        clip-rule="evenodd" />
                                    <path fill-rule="evenodd"
                                        d="M3 9.375C3 8.339 3.84 7.5 4.875 7.5h9.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-9.75A1.875 1.875 0 0 1 3 20.625V9.375ZM6 12a.75.75 0 0 1 .75-.75h.008a.75.75 0 0 1 .75.75v.008a.75.75 0 0 1-.75.75H6.75a.75.75 0 0 1-.75-.75V12Zm2.25 0a.75.75 0 0 1 .75-.75h3.75a.75.75 0 0 1 0 1.5H9a.75.75 0 0 1-.75-.75ZM6 15a.75.75 0 0 1 .75-.75h.008a.75.75 0 0 1 .75.75v.008a.75.75 0 0 1-.75.75H6.75a.75.75 0 0 1-.75-.75V15Zm2.25 0a.75.75 0 0 1 .75-.75h3.75a.75.75 0 0 1 0 1.5H9a.75.75 0 0 1-.75-.75ZM6 18a.75.75 0 0 1 .75-.75h.008a.75.75 0 0 1 .75.75v.008a.75.75 0 0 1-.75.75H6.75a.75.75 0 0 1-.75-.75V18Zm2.25 0a.75.75 0 0 1 .75-.75h3.75a.75.75 0 0 1 0 1.5H9a.75.75 0 0 1-.75-.75Z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>
                        @endif
                    </div>
                    <div class=" text-sm">
                        <pre style="white-space: pre-wrap; word-wrap: break-word; font-family: monospace;">{!! $message['content'] !!}</pre>
                    </div>

                    @if ($message['attachments'] && count($message['attachments']) > 0)
                        <div class=" pt-3">
                            <div class="text-xs pb-2">
                                Inclusions
                            </div>

                            <div class="flex w-full flex-wrap gap-2">
                                @foreach ($message['attachments'] as $item)
                                    <a href="/storage/{{ $item }}" target="_blank" rel="noopener noreferrer">
                                        <img src="/storage/{{ $item }}" class=" h-20 rounded-md" alt="">
                                    </a>
                                @endforeach
                            </div>

                        </div>
                    @endif

                    <div class="text-end text-xs pt-3">
                        {{ $message['created_at'] }}
                    </div>
                </div>
            </div>
        @endforeach
        {{--
        <div class=" w-full text-white bg-[#7d71f7] rounded-md p-4  space-y-3">
            <div class="  space-y-2 ">
                <div class="font-semibold">DETAILS</div>
                @if (in_array(auth()->user()->email, config('app.superadmins')) || in_array(auth()->user()->email, config('app.customer-cares')))
                    <div>Email: {{ $data['ticket']['user']['email'] }} </div>
                @endif
                <div>Subject: {{ $data['ticket']['subject'] }} </div>
                <div>Date: {{ $data['ticket']['created_at'] }} <span class="text-xs">
                        ({{ $data['ticket']['date'] }})
                    </span>
                </div>
            </div>
        </div> --}}
    </div>
@endcomponent
