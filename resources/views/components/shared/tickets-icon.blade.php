@php
    $ticketNotifications = ticketNotifications();
    $liveChatProvider = \Illuminate\Support\Facades\Cache::get('live_chat_provider', 'chatroom');

    // The chatroom bubble sits on the right of every page. While the member has
    // a support conversation open it is put away: two ways into a chat at once
    // read as one too many, and the conversation already has the floor.
    $hideChatroomIcon = request()->routeIs('support.ticket.user.show');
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



@if ($liveChatProvider === 'tawk')
    <!--Start of Tawk.to Script-->
    <script type="text/javascript">
        var Tawk_API = Tawk_API || {},
            Tawk_LoadStart = new Date();
        (function() {
            var s1 = document.createElement("script"),
                s0 = document.getElementsByTagName("script")[0];
            s1.async = true;
            s1.src = 'https://embed.tawk.to/6a101f7eb17bed1c3326791f/1jp7fm1sd';
            s1.charset = 'UTF-8';
            s1.setAttribute('crossorigin', '*');
            s0.parentNode.insertBefore(s1, s0);
        })();
    </script>
    <!--End of Tawk.to Script-->
@elseif ($liveChatProvider === 'chatroom' && ! $hideChatroomIcon)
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
@endif
