@component('layouts.app')
    <div class="py-5 text-xs text-gray-300">
        <div> Customer support: <span class="text-pink-500">
                {{ activeAgent() }}

            </span>
        </div>
        <div> Activity Status: <span class="text-green-600">
                Online
            </span>
        </div>
    </div>

    <div class=" inline-flex w-full justify-between text-gray-300">
        <div>
            Tickets
        </div>
        <a href="{{ route('support.ticket.user.create.view') }}">
            <button class="bg-[#7d71f7] rounded-full text-sm font-semibold px-3  text-gray-300 py-1">NEW
                MESSAGE</button>
        </a>
    </div>

    @foreach ($data['ticketNotifications'] as $ticket)
        <a href="{{ route('support.ticket.user.show.notification', ['id' => $ticket['id']]) }}">
            <div class=" w-full text-white bg-[#7d71f7] p-4  inline-flex  justify-between items-center">
                <div class=" ">
                    <div class=" text-white  font-semibold">
                        <span class="   text-white">

                            {{ $ticket['subject'] }}
                        </span>

                        <span class="text-xs">
                            ({{ $ticket['created_at'] ?? '' }})
                        </span>
                    </div>
                    <pre class=" text-sm line-clamp-1 text-white">{{ $ticket['content'] ?? '' }}</pre>
                </div>
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                        class=" h-6  fill-rose-600  ">
                        <path fill-rule="evenodd"
                            d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm4.28 10.28a.75.75 0 0 0 0-1.06l-3-3a.75.75 0 1 0-1.06 1.06l1.72 1.72H8.25a.75.75 0 0 0 0 1.5h5.69l-1.72 1.72a.75.75 0 1 0 1.06 1.06l3-3Z"
                            clip-rule="evenodd" />
                    </svg>

                </div>
            </div>
        </a>
    @endforeach

    <div class=" inline-flex w-full gap-y-3 flex-col  pt-6">

        @foreach ($data['tickets'] as $ticket)
            <div class=" text-white">

                <a class="  " href="{{ route('support.ticket.user.show', ['id' => $ticket['id']]) }}">

                    <div
                        class=" w-full  rounded-md  {{ $ticket->messages->first()['sent_by'] != $ticket['user_id'] && !$ticket->messages->first()['viewed'] ? ' text-white ' : '  text-[#b7b1fe] ' }}   bg-[#7d71f7] p-4  inline-flex  justify-between items-center">
                        <div>
                            <div class="  font-semibold text-sm line-clamp-1">
                                <span>

                                    {{ $ticket['subject'] }}
                                </span>

                                {{-- {{ $ticket->messages->first()['viewed'] }} --}}

                                <span class="text-xs">
                                    ({{ $ticket->messages->first()['created_at'] ?? '' }})
                                </span>
                            </div>
                            <div class=" text-sm line-clamp-1">{!! $ticket->messages->first()['content'] ?? '' !!}</div>
                        </div>
                        <div>
                            {{-- @if ($ticket->messages->first()['sent_by'] != $ticket['user_id'] && !$ticket->messages->first()['viewed'])
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                    class=" h-6   fill-white  ">
                                    <path fill-rule="evenodd"
                                        d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm4.28 10.28a.75.75 0 0 0 0-1.06l-3-3a.75.75 0 1 0-1.06 1.06l1.72 1.72H8.25a.75.75 0 0 0 0 1.5h5.69l-1.72 1.72a.75.75 0 1 0 1.06 1.06l3-3Z"
                                        clip-rule="evenodd" />
                                </svg>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                    class=" h-6  text-[#b7b1fe]  ">
                                    <path fill-rule="evenodd"
                                        d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm4.28 10.28a.75.75 0 0 0 0-1.06l-3-3a.75.75 0 1 0-1.06 1.06l1.72 1.72H8.25a.75.75 0 0 0 0 1.5h5.69l-1.72 1.72a.75.75 0 1 0 1.06 1.06l3-3Z"
                                        clip-rule="evenodd" />
                                </svg>
                            @endif --}}
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    @if ($data['tickets']->count() < 1)
        <div class="text-center pt-3">NO TICKETS FOUND</div>
    @endif
@endcomponent
