<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Live Chat</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] {
            display: none !important
        }

        /* subtle caret for "typing..." hint in the header */
        #cursor {
            width: 1ch;
            height: 1em;
            animation: blink 1s ease-in-out infinite
        }

        @keyframes blink {

            0%,
            100% {
                opacity: 1
            }

            50% {
                opacity: .55
            }
        }

        /* typing dots bubble */
        .typing {
            width: 46px;
            height: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px
        }

        .typing>i {
            width: 6px;
            height: 6px;
            border-radius: 9999px;
            background: #6b7280;
            opacity: .5;
            animation: t .9s infinite ease-in-out
        }

        .typing>i:nth-child(2) {
            animation-delay: .15s
        }

        .typing>i:nth-child(3) {
            animation-delay: .3s
        }

        @keyframes t {

            0%,
            100% {
                transform: translateY(0);
                opacity: .5
            }

            50% {
                transform: translateY(-3px);
                opacity: 1
            }
        }
    </style>
</head>

<body class="min-h-screen bg-gray-50">

    <div x-data="chatroom">
        <div class="mx-auto max-w-5xl px-4 pt-6">
            <!-- Frame: header / messages / composer -->
            <div
                class="grid h-[calc(100vh-3rem)] grid-rows-[auto,1fr,auto] rounded-xl border border-gray-200 bg-white shadow-sm">

                <!-- HEADER -->
                <header class="sticky top-0 z-10 flex items-center justify-between border-b border-gray-200 px-4 py-3">
                    <div>
                        <div class="text-sm font-semibold text-gray-900">
                            {{ strtolower(config('app.name')) }} <span class="text-gray-500">• Live chat</span>
                        </div>
                        <div class="text-xs text-gray-500">
                            <span x-text="`${onlineUsers} online`"></span>
                            <span x-show="typingUsers" id="cursor" x-transition
                                x-text="`, ${typingUsers} typing…`"></span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('home') }}">

                            <button type="button"
                                class="rounded-md border border-gray-300 px-2 py-1 text-xs text-gray-700 hover:bg-gray-50">
                                Watch Videos
                            </button>
                        </a>
                    </div>
                </header>

                <!-- MESSAGES -->
                <main class="relative overflow-y-auto px-3 py-3" x-ref="messagesContainer"
                    @scroll.passive="checkScroll">
                    <!-- Sticky day chip -->
                    <div x-show="currentStickyDate" x-cloak
                        class="pointer-events-none sticky top-2 z-10 mx-auto mb-2 w-fit rounded-full bg-gray-900/85 px-2 py-0.5 text-[11px] font-medium text-white shadow"
                        x-text="currentStickyDate"></div>

                    <!-- Rendered messages -->
                    <template x-for="(item, index) in messages" :key="index">
                        <div class="mb-3" :data-datetime="item.datetime" x-ref="el => messageRefs[index] = el"
                            x-init="messageRefs.push($el)">
                            <!-- Incoming (type 1) -->
                            <template x-if="item.type == 1">
                                <div class="flex items-start gap-3">
                                    <div class="mt-1 h-7 w-7 shrink-0 rounded-full bg-gray-200 text-center text-[11px] font-semibold leading-7 text-gray-600"
                                        x-text="(item.sender_name||'?').slice(0,1).toUpperCase()"></div>
                                    <div class="max-w-[78%]">
                                        <div class="text-[11px] text-gray-500">
                                            <span class="font-medium text-gray-700" x-text="item.sender_name"></span>
                                            • <time x-text="getTime(item.datetime)"></time>
                                        </div>
                                        <div class="mt-1 rounded-2xl bg-gray-100 px-3 py-2 text-sm text-gray-900"
                                            x-html="parseMessage(item.message)"></div>
                                    </div>
                                </div>
                            </template>

                            <!-- Outgoing / premium CTA (type 2) -->
                            <template x-if="item.type == 2">
                                <div class="flex justify-end">
                                    <div class="max-w-[78%] text-right">
                                        <div class="text-[11px] text-gray-500">
                                            <span class="font-medium text-indigo-700">You</span>
                                            • <time x-text="getTime(item.datetime)"></time>
                                        </div>
                                        <a class="mt-1 inline-block rounded-2xl bg-indigo-600 px-3 py-2 text-left text-sm text-white shadow"
                                            href="{{ route('payment-methods', ['amount' => 60, 'id' => 1, 'type' => App\Models\Transaction::CHATROOM_PREMIUM]) }}"
                                            x-html="item.message.replace(/\n/g, '<br>')"></a>
                                        <div class="mt-1 text-[11px] text-indigo-600/80">Buy premium discussion</div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </template>

                    <!-- Pending (sending...) -->
                    <template x-for="(item, i) in pendingMessages" :key="'pending-' + i">
                        <div class="mb-3 flex justify-end">
                            <div class="max-w-[78%] text-right">
                                <div class="text-[11px] text-gray-400"><span>Sending…</span></div>
                                <div class="mt-1 inline-block rounded-2xl bg-indigo-100 px-3 py-2 text-left text-sm text-gray-800"
                                    x-html="item.replace(/\n/g, '<br>')"></div>
                            </div>
                        </div>
                    </template>

                    <!-- Typing indicator bubble (others) -->
                    <div x-show="typingUsers" x-cloak class="ml-10 mt-2 inline-flex items-center gap-2">
                        <div
                            class="h-7 w-7 rounded-full bg-gray-200 text-center text-[11px] font-semibold leading-7 text-gray-600">
                            …</div>
                        <div class="rounded-2xl bg-gray-100 px-3 py-2">
                            <span class="typing"><i></i><i></i><i></i></span>
                        </div>
                    </div>
                </main>

                <!-- COMPOSER -->
                <footer class="border-t border-gray-200 px-3 py-3">
                    <div class="flex gap-2">
                        <input type="text" x-model="message" placeholder="Write a message…"
                            @keydown.enter.prevent="sendMessage" @keydown.shift.enter.stop
                            class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500" />
                        <button @click="sendMessage"
                            class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="mr-1 h-4 w-4" viewBox="0 0 16 16"
                                fill="currentColor">
                                <path
                                    d="M15.854.146a.5.5 0 0 1 .11.54l-5.819 14.547a.75.75 0 0 1-1.329.124l-3.178-4.995L.643 7.184a.75.75 0 0 1 .124-1.33L15.314.037a.5.5 0 0 1 .54.11ZM6.636 10.07l2.761 4.338L14.13 2.576zm6.787-8.201L1.591 6.602l4.339 2.76z" />
                            </svg>
                            Send
                        </button>
                    </div>
                </footer>
            </div>
        </div>
    </div>

    <!-- Alpine component -->
    <script>
        document.addEventListener('alpine:init', () => {
            function debounce(func, delay) {
                let t;
                return function(...args) {
                    clearTimeout(t);
                    t = setTimeout(() => func.apply(this, args), delay);
                };
            }
            Alpine.data('chatroom', function() {
                return {
                    data: @js($data), // paginator + meta
                    messages: @js($data).items.data.reverse(), // newest at bottom
                    isLoading: false,
                    message: '',
                    currentStickyDate: '',
                    onlineUsers: @js($data['onlineUsers']),
                    typingUsers: 0,
                    messageRefs: [],
                    pendingMessages: [],

                    parseMessage(msg) {
                        return msg
                            .replace(/\\\*/g, '__ESCAPED_ASTERISK__')
                            .replace(/\*(.*?)\*/g, '<strong>$1</strong>')
                            .replace(/__ESCAPED_ASTERISK__/g, '&#42;')
                            .replace(/\n/g, '<br>')
                            .replace(/((https?:\/\/)[\w\-._~:/?#@!$&'()*+,;=%]+)/gi,
                                m =>
                                `<a href="${m}" class="text-indigo-600 underline hover:text-indigo-700" target="_blank" rel="noopener noreferrer">${m}</a>`
                            );
                    },

                    handlePendingMessages(message) {
                        this.pendingMessages = this.pendingMessages.filter(item => item !== message);
                    },

                    sendMessage() {
                        if (!/\S/.test(this.message)) return;
                        const payload = this.message.trim();
                        this.pendingMessages.push(payload);
                        this.scrollToBottom();

                        axios.post("{{ route('send.chatroom.message') }}", {
                                message: payload
                            })
                            .then((response) => {
                                this.messages.push(response.data);
                                this.scrollToBottom();
                                this.handlePendingMessages(response.data.message);
                            })
                            .catch(() => this.handlePendingMessages(payload));

                        this.message = '';
                    },

                    handleTyping() {
                        if (!@js($data['chatroomIsActive'])) return true;
                        setInterval(() => {
                            const pool = [0, 1, 2, 3, 4, 5];
                            const idx = Math.floor(Math.random() * pool.length);
                            const delay = Math.floor(Math.random() * (10000 - 2000 + 1)) + 2000;
                            setTimeout(() => {
                                this.typingUsers = pool[idx];
                            }, delay);
                        }, 3000);
                    },

                    async fetchPreviousMessages() {
                        const nextPageUrl = this.data.items.next_page_url;
                        if (!nextPageUrl || this.isLoading) return;
                        this.isLoading = true;
                        try {
                            const container = this.$refs.messagesContainer;
                            const oldH = container.scrollHeight;
                            const {
                                data: newData
                            } = await axios.get(nextPageUrl, {
                                params: {
                                    json: true
                                }
                            });
                            this.messages.unshift(...newData.data.reverse());
                            this.data.items = newData;
                            await this.$nextTick();
                            const newH = container.scrollHeight;
                            container.scrollTop = newH - oldH; // keep position
                        } catch (e) {
                            console.error(e);
                        }
                        this.isLoading = false;
                    },

                    checkScroll: debounce(function() {
                        const c = this.$refs.messagesContainer;
                        const crect = c.getBoundingClientRect();
                        for (let i = 0; i < this.messageRefs.length; i++) {
                            const el = this.messageRefs[i];
                            if (!el) continue;
                            const r = el.getBoundingClientRect();
                            if (r.top >= crect.top + 10 && r.bottom <= crect.bottom) {
                                const raw = new Date(el.dataset.datetime);
                                this.currentStickyDate = raw.toLocaleDateString('en-US', {
                                    month: 'long',
                                    day: '2-digit'
                                });
                                break;
                            }
                        }
                        if (c.scrollTop <= 50) this.fetchPreviousMessages();
                    }, 100),

                    async scrollToBottom(smooth = true) {
                        await this.$nextTick();
                        const c = this.$refs.messagesContainer;
                        if (!c) return;
                        smooth ? c.scrollTo({
                            top: c.scrollHeight,
                            behavior: 'smooth'
                        }) : (c.scrollTop = c.scrollHeight);
                    },

                    getTime(dt) {
                        const d = new Date(dt),
                            h = String(d.getHours()).padStart(2, '0'),
                            m = String(d.getMinutes()).padStart(2, '0');
                        return `${h}:${m}`;
                    },

                    init() {
                        this.scrollToBottom(false);
                        this.handleTyping();
                        window.Echo.channel('chatroom')
                            .listen(".{{ config('app.chatroom-events.messages') }}", async (event) => {
                                this.messages.push(event.data);
                                await this.$nextTick();
                                this.scrollToBottom();
                            })
                            .listen(".{{ config('app.chatroom-events.online-users') }}", (event) => {
                                this.onlineUsers = event.data;
                            });
                    }
                };
            });
        });
    </script>
</body>

</html>
