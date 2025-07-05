@php
    $ticketNotifications = ticketNotifications();
@endphp

<a href="{{ route('support.ticket.user.view') }}" class="fixed     bottom-32 left-5 h-16 w-16">

    <div class="relative">
        <img src="{{ asset('contact.png') }}" class=" rounded-full absolute   -z-10" alt="">

        @if ($ticketNotifications)
            <div
                class="bg-red-600  text-xs rounded-full  text-white   right-0 absolute  h-5 w-5 inline-flex   place-items-center justify-center text-center font-semibold  ">
                {{ $ticketNotifications }}
            </div>
        @endif
    </div>
</a>

<style>
    #cursor {
        animation: blink 1s ease-in-out infinite;
    }

    @keyframes blink {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0.6;
        }
    }
</style>



<a href="{{ route('chatroom') }}" id="cursor" class="fixed     bottom-32 right-5 h-14 w-14">
    <div class="relative">
        <img src="{{ asset('chatroom-icon.webp') }}" class=" rounded-full absolute    -z-10" alt="">
        @if ($ticketNotifications)
            <div
                class="bg-red-600  text-xs rounded-full  text-white   right-0 absolute  h-5 w-5 inline-flex   place-items-center justify-center text-center font-semibold  ">
                {{ $ticketNotifications }}
            </div>
        @endif
    </div>
</a>
