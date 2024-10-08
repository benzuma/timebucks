@component('layouts.app')
    <div class="px-2 space-y-4 pb-28">




        <script>
            const copy = (value) => {
                navigator.clipboard.writeText(value)
                toastify().success('COPIED!');
            }
        </script>



        <div class=" w-full text-white bg-slate-800 p-4  space-y-3">
            <div class=" ">

                <div class="inline-flex w-full justify-between">


                </div>
                <div class=" text-sm">
                    <pre style="white-space: pre-wrap; word-wrap: break-word; font-family: monospace;">{!! $data['ticket']['content'] !!}</pre>
                </div>

                {{-- @if ($message['attachments'] && count($message['attachments']) > 0)
                    <div class=" pt-3">
                        <div class="text-xs">
                            Attachments
                        </div>

                        <div class="flex w-full flex-wrap gap-2">
                            @foreach ($message['attachments'] as $item)
                                <a href="/storage/{{ $item }}" target="_blank" rel="noopener noreferrer">
                                    <img src="/storage/{{ $item }}" class=" h-20" alt="">
                                </a>
                            @endforeach
                        </div>

                    </div>
                @endif --}}

                <div class="text-end text-xs pt-3">
                    {{ $data['ticket']['created_at'] }}
                </div>
            </div>
        </div>


        <div class=" w-full text-white bg-slate-800 p-4  space-y-3">
            <div class="  space-y-2 ">
                <div class="font-semibold">DETAILS</div>

                <div>Subject: {{ $data['ticket']['subject'] }} </div>
                <div>Date: {{ $data['ticket']['created_at'] }} <span class="text-xs">
                        ({{ $data['ticket']['date'] }})
                    </span>
                </div>
            </div>
        </div>
    </div>
@endcomponent
