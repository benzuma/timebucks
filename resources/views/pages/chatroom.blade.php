<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} Chatroom</title>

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
                <main class="relative overflow-y-auto px-3 py-3" x-ref="messagesContainer" @scroll.passive="onScroll">
                    <!-- Sticky day chip -->
                    <div x-show="currentStickyDate" x-cloak
                        class="pointer-events-none sticky top-2 z-10 mx-auto mb-2 w-fit rounded-full bg-gray-900/85 px-2 py-0.5 text-[11px] font-medium text-white shadow"
                        x-text="currentStickyDate"></div>

                    <!-- Rendered messages -->
                    <template x-for="(item, index) in messages"
                        :key="item.client_id ?? item.id ?? (`${item.datetime}-${index}`)">
                        <div class="mb-3" :data-datetime="item.datetime">
                            <!-- MY MESSAGE -->
                            <template x-if="Number(item.user_id) === Number(authId)">
                                <div class="flex justify-end">
                                    <div class="max-w-[78%] text-right">
                                        <div class="text-[11px] text-gray-500">
                                            <span class="font-medium text-indigo-700">You</span>
                                            • <time x-text="getTime(item.datetime)"></time>

                                            <template x-if="item.pending">
                                                <span class="ml-2 text-gray-400">Sending…</span>
                                            </template>
                                            <template x-if="!item.pending && !item.failed">
                                                <span class="ml-2 text-gray-400">✓✓</span>
                                            </template>
                                            <template x-if="item.failed">
                                                <span class="ml-2 text-red-600">Failed</span>
                                            </template>
                                        </div>

                                        <div class="mt-1 inline-block rounded-2xl px-3 py-2 text-left text-sm shadow-sm border bg-red-50 text-red-700 border-red-200"
                                            x-html="formatMessage(item.message)">
                                        </div>

                                        <!-- If this message is your premium CTA type, keep the hint -->
                                        {{-- <template x-if="Number(item.type) === 2"> --}}

                                        <a href="{{ route('support.ticket.user.view') }}">
                                            <div class="mt-1 text-[11px] text-indigo-600/80">Apologies! You don't have
                                                free chatting points to send this message. Please contact the support
                                                directly.

                                                <strong>

                                                    Contact us now.
                                                </strong>
                                            </div>
                                        </a>

                                        {{-- </template> --}}
                                    </div>
                                </div>
                            </template>

                            <!-- OTHER PEOPLE -->
                            <template x-if="Number(item.user_id) !== Number(authId)">
                                <div class="flex items-start gap-3">
                                    <div class="mt-1 h-7 w-7 shrink-0 rounded-full bg-gray-200 text-center text-[11px] font-semibold leading-7 text-gray-600"
                                        x-text="(item.sender_name||'?').slice(0,1).toUpperCase()"></div>
                                    <div class="max-w-[78%]">
                                        <div class="text-[11px] text-gray-500">
                                            <span class="font-medium text-gray-700"
                                                x-text="item.sender_name ?? 'User'"></span>
                                            • <time x-text="getTime(item.datetime)"></time>
                                        </div>
                                        <div class="mt-1 rounded-2xl bg-gray-100 px-3 py-2 text-sm text-gray-900">
                                            <div x-html="formatMessage(item.translated ?? item.message)"></div>

                                            <template x-if="item.translated">
                                                <div>
                                                    <button type="button"
                                                        @click="item.showOriginal = !item.showOriginal"
                                                        class="mt-1 text-[11px] font-medium text-indigo-600 hover:text-indigo-800"
                                                        x-text="item.showOriginal ? '{{ __('Show translation') }}' : '{{ __('View original') }}'"></button>
                                                    <div x-show="item.showOriginal" x-cloak
                                                        class="mt-1 border-t border-gray-200 pt-1 text-[11px] italic text-gray-500"
                                                        x-html="formatMessage(item.original || item.message)"></div>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </template>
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
                            @keydown.enter.prevent="sendMessage()"
                            class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500" />
                        <button type="button" @click="sendMessage()"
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

    <!-- Alpine component (LOGIC FROM YOUR ORIGINAL - kept) -->
    <script>
        document.addEventListener('alpine:init', () => {

            const debounce = (fn, wait = 120) => {
                let t;
                return (...args) => {
                    clearTimeout(t);
                    t = setTimeout(() => fn(...args), wait);
                };
            };

            Alpine.data('chatroom', () => ({
                data: @js($data),
                authId: @js(auth()->id()),
                viewerLang: @js(auth()->user()->language ?: 'en'),
                messages: [],
                message: '',
                onlineUsers: @js($data['onlineUsers'] ?? 0),
                typingUsers: 0,
                currentStickyDate: '',
                isLoading: false,

                // debounced handler reference (created in init to keep Alpine `this`)
                onScroll: () => {},

                init() {

                    this.handleTyping();

                    // axios csrf (safe)
                    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute(
                        'content');
                    if (token && window.axios) {
                        axios.defaults.headers.common['X-CSRF-TOKEN'] = token;
                    }

                    // initial messages (newest at bottom)
                    const initial = (@js($data).items?.data ?? []);
                    this.messages = [...initial].reverse();

                    // show every message in the viewer's own language
                    this.loadTranslations();

                    // IMPORTANT: keep Alpine context by using arrow fn here
                    this.onScroll = debounce(() => this._handleScroll(), 120);

                    this.$nextTick(() => this.scrollToBottom(false));
                    this._bindRealtime();
                },

                _bindRealtime() {
                    if (!window.Echo) return;

                    window.Echo.channel('chatroom')
                        .listen('.new.message', async (event) => {
                            const incoming = event.data;

                            // ignore own echoes
                            if (Number(incoming.user_id) === Number(this.authId)) return;

                            // de-dupe
                            if (incoming.id && this.messages.some(m => m.id === incoming.id))
                                return;

                            this.messages.push(incoming);
                            this.loadTranslations();
                            await this.$nextTick();
                            this.scrollToBottom(true);
                        })
                        .listen('.online-users', (event) => {
                            this.onlineUsers = event.data ?? 0;
                        });
                },

                handleTyping() {
                    if (!this.data?.chatroomIsActive) return;

                    const pool = [0, 1, 2];

                    const tick = () => {
                        this.typingUsers = pool[Math.floor(Math.random() * pool.length)];
                        const delay = Math.floor(Math.random() * (3000 - 900 + 1)) + 900; // 0.9s–3s
                        this._typingTimer = setTimeout(tick, delay);
                    };

                    tick();
                },

                needsTranslation(item) {
                    const lang = item?.lang;
                    if (!lang) return false;
                    return String(lang).slice(0, 2).toLowerCase() !== String(this.viewerLang).slice(0, 2)
                        .toLowerCase();
                },

                async loadTranslations() {
                    // English viewers already read the original text.
                    if (String(this.viewerLang).slice(0, 2).toLowerCase() === 'en') return;

                    const ids = this.messages
                        .filter(m => m.id && this.needsTranslation(m) && !m.translated)
                        .map(m => m.id);

                    if (!ids.length) return;

                    try {
                        const res = await axios.post("{{ route('chatroom.translate') }}", {
                            ids
                        });
                        const map = res.data.translations ?? {};
                        this.messages.forEach(m => {
                            if (map[m.id]) m.translated = map[m.id];
                        });
                    } catch (e) {
                        console.error('Failed to translate messages:', e);
                    }
                },

                escapeHtml(str) {
                    return String(str ?? '')
                        .replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;')
                        .replace(/"/g, '&quot;')
                        .replace(/'/g, '&#039;');
                },

                formatMessage(msg) {
                    // 1) Escape HTML (XSS-safe)
                    let s = this.escapeHtml(msg ?? '');

                    // 2) Treat any "\*" (or "\\\*", etc.) as a literal star and REMOVE the slashes
                    const AST = '__ESCAPED_AST__';
                    s = s.replace(/\\+\*/g, AST);

                    // 3) Single-star bold: *bold*
                    //    - must NOT be just stars/spaces
                    //    - requires at least one letter/number inside (so **** never becomes bold)
                    s = s.replace(
                        /(^|[^\p{L}\p{N}_*])\*([^\s*](?:[^*\n]*?[^\s*])?)\*/gu,
                        (full, lead, inner) => {
                            if (!/[\p{L}\p{N}]/u.test(inner)) return full;
                            return `${lead}<strong>${inner}</strong>`;
                        }
                    );

                    // 4) Links (match your light theme)
                    s = s.replace(
                        /((https?:\/\/)[^\s<]+[^\s<\.)\],!?:;"'])/gi,
                        (match) =>
                        `<a href="${match}" class="text-indigo-600 underline hover:text-indigo-700" target="_blank" rel="noopener noreferrer">${match}</a>`
                    );

                    // 5) Newlines
                    s = s.replace(/\n/g, '<br>');

                    // 6) Restore literal stars (keep as entity for safety)
                    s = s.replaceAll(AST, '&#42;');

                    return s;
                },

                makeClientId() {
                    return `c_${Date.now()}_${Math.random().toString(16).slice(2)}`;
                },

                async sendMessage() {
                    const text = String(this.message ?? '').trim();
                    if (!text) return;

                    const clientId = this.makeClientId();
                    const now = new Date().toISOString();

                    // optimistic message
                    this.messages.push({
                        client_id: clientId,
                        id: null,
                        user_id: this.authId,
                        sender_name: 'You',
                        message: text,
                        datetime: now,
                        pending: true,
                        failed: false,
                        // keep server schema compatible, but not required:
                        type: 0,
                    });

                    this.message = '';
                    await this.$nextTick();
                    this.scrollToBottom(true);

                    try {
                        const res = await axios.post("{{ route('send.chatroom.message') }}", {
                            message: text,
                            client_id: clientId,
                        });

                        const serverMsg = res.data;

                        const idx = this.messages.findIndex(m => m.client_id === clientId);
                        if (idx !== -1) {
                            this.messages[idx] = {
                                ...serverMsg,
                                client_id: clientId,
                                pending: false,
                                failed: false,
                            };
                        } else {
                            this.messages.push(serverMsg);
                        }

                        await this.$nextTick();
                        this.scrollToBottom(true);

                    } catch (e) {
                        const idx = this.messages.findIndex(m => m.client_id === clientId);
                        if (idx !== -1) {
                            this.messages[idx].pending = false;
                            this.messages[idx].failed = true;
                        }
                        console.error(e);
                    }
                },

                async fetchPreviousMessages() {
                    const nextPageUrl = this.data?.items?.next_page_url;
                    if (!nextPageUrl || this.isLoading) return;

                    const container = this.$refs?.messagesContainer;
                    if (!container) return;

                    this.isLoading = true;
                    const oldScrollHeight = container.scrollHeight;

                    try {
                        const response = await axios.get(nextPageUrl, {
                            params: {
                                json: true
                            }
                        });
                        const page = response.data;

                        const older = (page?.data ?? []).reverse();
                        this.messages.unshift(...older);
                        this.data.items = page;
                        this.loadTranslations();

                        await this.$nextTick();

                        const newScrollHeight = container.scrollHeight;
                        container.scrollTop = newScrollHeight - oldScrollHeight;

                    } catch (err) {
                        console.error('Failed to load more messages:', err);
                    } finally {
                        this.isLoading = false;
                    }
                },

                _handleScroll() {
                    const container = this.$refs?.messagesContainer;
                    if (!container) return;

                    // sticky date (same logic as your original)
                    const nodes = container.querySelectorAll('[data-datetime]');
                    const topLine = container.scrollTop + 12;

                    let activeDatetime = null;
                    for (const node of nodes) {
                        if (node.offsetTop >= topLine) {
                            activeDatetime = node.getAttribute('data-datetime');
                            break;
                        }
                    }

                    if (!activeDatetime && nodes.length) {
                        activeDatetime = nodes[nodes.length - 1].getAttribute('data-datetime');
                    }

                    if (activeDatetime) {
                        const d = new Date(activeDatetime);
                        this.currentStickyDate = d.toLocaleDateString('en-US', {
                            month: 'long',
                            day: '2-digit'
                        });
                    }

                    // load older
                    if (container.scrollTop <= 60) {
                        this.fetchPreviousMessages();
                    }
                },

                async scrollToBottom(smooth = true) {
                    await this.$nextTick();
                    const container = this.$refs?.messagesContainer;
                    if (!container) return;

                    if (smooth) {
                        container.scrollTo({
                            top: container.scrollHeight,
                            behavior: 'smooth'
                        });
                    } else {
                        container.scrollTop = container.scrollHeight;
                    }
                },

                getTime(datetime) {
                    const date = new Date(datetime);
                    const h = String(date.getHours()).padStart(2, '0');
                    const m = String(date.getMinutes()).padStart(2, '0');
                    return `${h}:${m}`;
                },
            }));
        });
    </script>
</body>

</html>
