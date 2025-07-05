<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        #cursor {
            width: 1ch;
            height: 1em;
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
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class=" min-h-screen  bg-gradient-to-r  from-[#202020]  via-gray-700 to-[#3329a8]" x-data="chatroom">
    <div class="navbar drawer w-full flex p-2 items-center  shadow-sm  fixed top-0 z-10 bg-[#202020] text-slate-300">
        {{-- <div class="flex-none">
            <button class="btn btn-square btn-ghost">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    class="inline-block h-5 w-5 stroke-current">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                    </path>
                </svg>
            </button>
        </div> --}}
        <div class="flex-1">
            <div class=" inline-flex  flex-col ">
                <div class=" font-semibold text-slate-300">
                    <span class="capitalize">
                        {{ strtolower(config('app.name')) }}
                    </span>
                    Live Discussion
                </div>
                <div class=" text-xs text-slate-300">
                    <span class=" text-xs" x-text="`${onlineUsers} Online Users`"></span>
                    <span x-show="typingUsers" id="cursor" x-transition
                        x-text="`,  ${typingUsers} users typing...`"></span>
                </div>
            </div>
        </div>






        <div class="flex-none">

            <label for="my-drawer-3" aria-label="open sidebar" class="btn lg:hidden btn-square btn-ghost">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    class="inline-block h-6 w-6  stroke-cyan-500">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                    </path>
                </svg>
            </label>
        </div>
    </div>

    <div class="">
        {{-- <div class="sticky top-0 z-10 bg-slate-900 text-white text-sm p-1 shadow" x-text="currentStickyDate"
            x-show="currentStickyDate"></div> --}}

        <div class=" px-2   flex  flex-col py-20 gap-y-2  overflow-y-auto h-screen" x-ref="messagesContainer"
            @scroll.passive="checkScroll">
            <template x-for="(item, index) in messages" :key="index">
                <div :data-datetime="item.datetime" x-ref="el => messageRefs[index] = el" x-init="messageRefs.push($el)">
                    <template x-if="item.type==1">
                        <div class="chat chat-start">
                            <div class="chat-header">
                                <span class=" text-slate-300" x-text="item.sender_name"></span>
                                <time class="text-xs opacity-50 text-slate-300" x-text="getTime(item.datetime)"></time>
                            </div>
                            <div class="chat-bubble bg-cyan-600 text-white p-2  rounded-t-xl rounded-r-xl w-fit max-w-[80%] text-sm"
                                x-html="parseMessage(item.message)">
                            </div>
                        </div>
                    </template>

                    <template x-if="item.type==2">
                        <div class="    w-full justify-end font-semibold flex   ">
                            <div class=" w-fit max-w-[80%] ">
                                <a class="  w-min  "
                                    href="{{ route('payment-methods', ['amount' => 60, 'id' => 1, 'type' => App\Models\Transaction::CHATROOM_PREMIUM]) }}">
                                    <div class="chat chat-end  w-fit  ">
                                        <div class="chat-header">
                                            <span class=" text-red-300">You</span>
                                            <time class="text-xs opacity-50 text-red-400"
                                                x-text="getTime(item.datetime)"></time>
                                        </div>
                                        <div class="chat-bubble bg-red-700 text-red-200 text-sm p-2   rounded-t-xl rounded-l-xl"
                                            x-html="item.message.replace(/\n/g, '<br>')">
                                        </div>
                                        <div class="chat-footer opacity-50 text-red-500">Buy premium discussion
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </template>
                </div>
            </template>
            <template x-for="(item, index) in pendingMessages" :key="index">
                <div>

                    <div class="    w-full justify-end flex  ">
                        <div class=" w-fit">
                            <a class=" w-fit bg-green-200"
                                href="{{ route('payment-methods', ['amount' => 60, 'id' => 1, 'type' => App\Models\Transaction::CHATROOM_PREMIUM]) }}">
                                <div class="chat chat-end">
                                    <div class="chat-header">
                                        <span class=" text-red-300"></span>
                                        <time class="text-xs   text-red-500" id="cursor">Sending...</time>
                                    </div>
                                    <div class="chat-bubble bg-red-700 text-red-200 text-sm p-2  rounded-t-xl rounded-l-xl"
                                        x-html="item.replace(/\n/g, '<br>')">
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
    <div>
        <div class=" p-2 bg-[#202020] fixed bottom-0 w-full ">
            <div class="inline-flex w-full gap-x-2">
                <input type="text" x-model="message" placeholder="Say something..."
                    @keydown.enter.prevent="sendMessage" @keydown.shift.enter.stop
                    class=" bg-slate-700 border-collapse  text-slate-300 border-0 ring-0  rounded-md w-full">
                <button @click="sendMessage"
                    class=" px-3 btn rounded-md btn-square hover:bg-slate-700 max-w-[80%]   border-0 bg-slate-800 inline-flex items-center  text-slate-300">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-send" viewBox="0 0 16 16">
                        <path
                            d="M15.854.146a.5.5 0 0 1 .11.54l-5.819 14.547a.75.75 0 0 1-1.329.124l-3.178-4.995L.643 7.184a.75.75 0 0 1 .124-1.33L15.314.037a.5.5 0 0 1 .54.11ZM6.636 10.07l2.761 4.338L14.13 2.576zm6.787-8.201L1.591 6.602l4.339 2.76z" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</body>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('chatroom', function() {
            return {
                data: @js($data), // this includes `items` with pagination
                messages: @js($data).items.data.reverse(), // show newest at bottom
                isLoading: false,
                message: '',
                currentStickyDate: '',
                onlineUsers: @js($data['onlineUsers']),
                typingUsers: 0,
                messageRefs: [],

                parseMessage(msg) {

                    return msg.replace(/\\\*/g, '__ESCAPED_ASTERISK__')
                        .replace(/\*(.*?)\*/g, '<strong>$1</strong>')
                        .replace(/__ESCAPED_ASTERISK__/g, '&#42;')
                        .replace(/\n/g, '<br>')
                },
                pendingMessages: [],
                handlePendingMessages(message) {
                    this.pendingMessages = this.pendingMessages.filter(item => item !== message);
                },

                sendMessage() {
                    if (!/\S/.test(this.message)) return;

                    this.pendingMessages.push(this.message.trim())
                    this.scrollToBottom();

                    axios.post("{{ route('send.chatroom.message') }}", {
                        'message': this.message
                    }).then((response) => {
                        this.messages.push(response.data);
                        this.scrollToBottom();
                        this.handlePendingMessages(response.data.message)
                    })

                    this.message = '';
                },

                handleTyping() {
                    if (!@js($data['chatroomIsActive'])) {
                        return true;
                    }


                    setInterval(() => {
                        const randomArrayValue = (this.getRandomArrayValue([0, 1, 2, 3, 4, 5]))
                        const randomDelay = Math.floor(Math.random() * (10000 - 2000 + 1)) +
                            2000;

                        // console.log(randomDelay)
                        setTimeout(() => {
                            this.typingUsers = randomArrayValue;
                        }, randomDelay); // 2000 milliseconds = 2 seconds
                    }, 3000);
                },

                getRandomArrayValue(arr) {
                    const randomIndex = Math.floor(Math.random() * arr.length);
                    const randomItem = arr[randomIndex];
                    return randomItem;
                },

                init() {


                    this.messageRefs.forEach((el, i) => {
                        const rect = el.getBoundingClientRect();
                        console.log(`📨 Msg[${i}] top=${rect.top}, bottom=${rect.bottom}`);
                    });











                    this.scrollToBottom(false)
                    this.handleTyping()

                    window.Echo.channel('chatroom')
                        .listen(".{{ config('app.chatroom-events.messages') }}", async (event) => {
                            this.messages.push(event.data);
                            await this.$nextTick();
                            this.scrollToBottom();
                        })
                        .listen(".{{ config('app.chatroom-events.online-users') }}", (event) => {
                            this.onlineUsers = event.data
                        });
                },

                async fetchPreviousMessages() {
                    const nextPageUrl = this.data.items.next_page_url;

                    console.log('begining fetch', nextPageUrl)
                    if (!nextPageUrl || this.isLoading) return;

                    this.isLoading = true;

                    try {
                        const container = this.$refs.messagesContainer;
                        const oldScrollHeight = container.scrollHeight;

                        const response = await axios.get(nextPageUrl, {
                            params: {
                                json: true
                            }
                        });
                        const newData = response.data;

                        // Prepend new (older) messages at top
                        this.messages.unshift(...newData.data.reverse());

                        // Update paginator state
                        this.data.items = newData;

                        await this.$nextTick();

                        // Preserve scroll position
                        const newScrollHeight = container.scrollHeight;
                        container.scrollTop = newScrollHeight - oldScrollHeight;

                        // container.scrollTo({
                        //     top: newScrollHeight - oldScrollHeight,
                        //     behavior: 'smooth',
                        // });

                    } catch (err) {
                        console.error('Failed to load more messages:', err);
                    }

                    this.isLoading = false;
                },



                checkScroll() {
                    const container = this.$refs.messagesContainer;
                    const containerRect = container.getBoundingClientRect();
                    // console.log('📦 Container top:', containerRect.top, 'bottom:', containerRect
                    //     .bottom);

                    // Loop through messageRefs to find the first visible message
                    for (let i = 0; i < this.messageRefs.length; i++) {
                        const el = this.messageRefs[i];

                        if (!el) {
                            // console.log(`⛔️ messageRefs[${i}] is undefined or null`);
                            continue;
                        }

                        const rect = el.getBoundingClientRect();
                        // console.log(`📨 Message ${i}: top=${rect.top}, bottom=${rect.bottom}`);

                        // Check if the element is within the visible container
                        if (rect.top >= containerRect.top + 10 && rect.bottom <= containerRect.bottom) {
                            const datetime = el.dataset.datetime;
                            const date = new Date(datetime).toDateString();
                            this.currentStickyDate = date;

                            console.log(this.currentStickyDate);

                            // console.log(`✅ Visible message ${i} — datetime: ${datetime} → ${date}`);
                            break;
                        } else {
                            // console.log(`❌ Message ${i} not visible`);
                        }
                    }

                    // Trigger pagination if scrolled to top
                    if (container.scrollTop <= 50) {
                        // console.log('📜 Near top of scroll — fetching previous messages');
                        this.fetchPreviousMessages();
                    } else {
                        // console.log('⬇️ Scroll position:', container.scrollTop);
                    }
                },

                async scrollToBottom(smooth = true) {
                    await this.$nextTick();
                    const container = this.$refs.messagesContainer;
                    console.log(container.scrollHeight, container.clientHeight)
                    if (smooth) {
                        if (container) {
                            container.scrollTo({
                                top: container.scrollHeight,
                                behavior: 'smooth',
                            });
                        }
                    } else {
                        container.scrollTop = container.scrollHeight;
                    }
                },
                getTime(datetime) {
                    const date = new Date(datetime);
                    const hours = date.getHours().toString().padStart(2, '0');
                    const minutes = date.getMinutes().toString().padStart(2, '0');
                    return `${hours}:${minutes}`;
                }
            };
        })
    })
</script>




</html>
