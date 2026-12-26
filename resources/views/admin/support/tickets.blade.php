@component('layouts.app')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('ticketsPage', function() {
                return {
                    form: {
                        q: ''
                    }, // search query
                    unreadTicketsCount: @js($data['unreadTicketsCount']),
                    tickets: @js($data['tickets']),
                    filters: [{
                            label: 'LIVE CHATS',
                            name: 'livechats'
                        },
                        {
                            label: 'NO REFERRALS',
                            name: 'noreferrals'
                        },
                        {
                            label: 'HAVE PROCESSING TRANSACTIONS',
                            name: 'haveprocessingtransactions'
                        },
                        {
                            label: 'DONT HAVE PROCESSING TRANSACTIONS',
                            name: 'havenoprocessingtransactions'
                        },
                        {
                            label: 'HAVE TRANSACTIONS',
                            name: 'havetransactions'
                        },
                        {
                            label: 'HAVE REFERRAL LOAN',
                            name: 'havereferralloan'
                        },
                        {
                            label: 'HAVE REFERRAL LOAN & WITHDRAWAL',
                            name: 'havereferralloanandwithdrawal'
                        },
                        {
                            label: 'ALL BOT CHATS',
                            name: 'botchats'
                        },
                        {
                            label: 'UNREAD BOT CHATS',
                            name: 'unreadbotchats'
                        },
                    ],

                    // Pick the latest message by created_at (fallback to date)
                    latestMsg(ticket) {
                        const m = ticket?.messages || [];
                        if (!m.length) return null;
                        return m.reduce((a, b) => {
                            const da = new Date(a.created_at || a.date || 0);
                            const db = new Date(b.created_at || b.date || 0);
                            return db > da ? b : a;
                        });
                    },

                    // A chat is unread while the member has a word of their own the
                    // desk has not opened yet. This reads the very set the desk
                    // already calls unread — the UNREAD BOT CHATS filter and the
                    // header count both mean "any member message not yet viewed" —
                    // so the colour and the filter never disagree, and a waiting
                    // chat still stands out when the assistant has since replied
                    // under the member's word.
                    isUnread(ticket) {
                        const msgs = ticket?.messages || [];
                        return msgs.some(m => m.sent_by != null && m.sent_by == ticket.user_id && !m.viewed);
                    },

                    // Open a chat carrying the filter the list is showing, so the
                    // thread can offer the next chat under that same filter.
                    showUrl(ticket) {
                        return '{{ route('support.ticket.user.show') }}/' + ticket.id + window.location.search;
                    },

                    fetchTickets(url) {
                        axios.get(url ?? '{{ route('support.ticket.user.view') }}', {
                            params: this.form,
                            headers: {
                                "api": true
                            },
                        }).then(response => {
                            history.pushState(null, 'TICKETS', response.request.responseURL);
                            this.tickets = response.data.tickets;
                            this.unreadTicketsCount = response.data.unreadTicketsCount;
                        });
                    },

                    changeFilter(filter) {
                        if (filter === 'all') {
                            for (let key in this.form) {
                                if (key !== 'q') this.form[key] = false; // keep search query
                            }
                        } else {
                            filter in this.form ?
                                this.form[filter] = !this.form[filter] :
                                this.form[filter] = true;
                        }
                        this.fetchTickets();
                    },

                    submitSearch() {
                        this.fetchTickets();
                    },

                    init() {
                        // hydrate from URL
                        const params = new URLSearchParams(window.location.href.split('?')[1]);
                        for (const [key, value] of params) {
                            const validKey = key.replace(/amp;/g, '');
                            if (validKey === 'q') {
                                this.form.q = value;
                                continue;
                            }
                            if ((value === 'false' || value === 'true') && validKey !== 'page') {
                                this.form[validKey] = (value === 'true');
                            }
                        }
                    }
                }
            })
        })
    </script>

    <div class="mx-auto max-w-6xl px-4 py-8" x-data="ticketsPage">
        <!-- Header -->
        <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-gray-900">Support Tickets</h1>
                <p class="mt-1 text-sm text-gray-600">
                    <span
                        class="inline-flex items-center gap-1 rounded-full bg-indigo-50 px-2.5 py-0.5 text-indigo-700 ring-1 ring-inset ring-indigo-200">
                        <span class="h-2 w-2 rounded-full bg-indigo-500"></span>
                        <span x-text="unreadTicketsCount + ' unread'"></span>
                    </span>
                </p>
            </div>

            <a href="{{ route('support.ticket.user.create.view') }}"
                class="inline-flex items-center justify-center rounded-full bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">
                New Ticket
            </a>
        </div>

        <!-- Search -->
        <div class="mb-4">
            <label for="search" class="sr-only">Search</label>
            <div class="flex gap-2">
                <input id="search" type="text" x-model.trim="form.q" @keydown.enter.prevent="submitSearch()"
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500"
                    placeholder="Search by subject or message…">
                <button @click="submitSearch()"
                    class="inline-flex items-center rounded-lg bg-gray-900 px-3 py-2 text-sm font-semibold text-white hover:bg-gray-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-900">
                    Search
                </button>
            </div>
        </div>

        <!-- Filters (wrapped, no horizontal scroll) -->
        <div class="mb-6">
            <div class="flex flex-wrap items-center gap-2">
                <button x-on:click="changeFilter('all')"
                    class="whitespace-nowrap rounded-full border border-gray-300 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50"
                    :class="Object.values(form).every((v, k) => (k==='q') || v === false) && 'ring-2 ring-indigo-200'">
                    ALL
                </button>

                <template x-for="item in filters" :key="item.name">
                    <button x-on:click="changeFilter(item.name)"
                        class="whitespace-nowrap rounded-full border border-gray-300 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50"
                        :class="form[item.name] && 'ring-2 ring-indigo-300 text-indigo-700 border-indigo-300'">
                        <span x-text="item.label"></span>
                    </button>
                </template>
            </div>
        </div>

        <!-- Tickets -->
        <div class="space-y-3 pb-8">
            <template x-for="ticket in tickets.data" :key="ticket.id">
                <a :href="showUrl(ticket)"
                    class="block rounded-2xl border p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
                    :class="isUnread(ticket) ? 'border-rose-200 bg-rose-50' : 'border-gray-200 bg-white'">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <h3 class="truncate text-sm font-semibold text-gray-900" x-text="ticket.subject"></h3>

                                <!-- LIVE badge: a person holds this chat -->
                                <template x-if="ticket.live_support_requested_at">
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full bg-emerald-600 px-2 py-0.5 text-[10px] font-semibold text-white">
                                        • Live
                                    </span>
                                </template>

                                <!-- UNREAD badge: a member word the desk has not opened -->
                                <template x-if="isUnread(ticket)">
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full bg-rose-600 px-2 py-0.5 text-[10px] font-semibold text-white">
                                        • Unread
                                    </span>
                                </template>
                            </div>

                            <!-- Latest message preview -->
                            <p class="mt-1 line-clamp-1 text-xs text-gray-600" x-html="(latestMsg(ticket)?.content ?? '')">
                            </p>
                        </div>

                        <div class="shrink-0 text-right">
                            <div class="text-xs text-gray-500"
                                x-text="latestMsg(ticket)?.date || latestMsg(ticket)?.created_at"></div>

                            <!-- Chevron color based on unread (latest) -->
                            <template x-if="isUnread(ticket)">
                                <svg xmlns="http://www.w3.org/2000/svg" class="ml-auto mt-2 h-5 w-5 text-rose-700"
                                    viewBox="0 0 24 24" fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm4.28 10.28a.75.75 0 0 0 0-1.06l-3-3a.75.75 0 1 0-1.06 1.06l1.72 1.72H8.25a.75.75 0 0 0 0 1.5h5.69l-1.72 1.72a.75.75 0 1 0 1.06 1.06l3-3Z"
                                        clip-rule="evenodd" />
                                </svg>
                            </template>
                            <template x-if="!isUnread(ticket)">
                                <svg xmlns="http://www.w3.org/2000/svg" class="ml-auto mt-2 h-5 w-5 text-gray-400"
                                    viewBox="0 0 24 24" fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm4.28 10.28a.75.75 0 0 0 0-1.06l-3-3a.75.75 0 1 0-1.06 1.06l1.72 1.72H8.25a.75.75 0 0 0 0 1.5h5.69l-1.72 1.72a.75.75 0 1 0 1.06 1.06l3-3Z"
                                        clip-rule="evenodd" />
                                </svg>
                            </template>
                        </div>
                    </div>
                </a>
            </template>
        </div>

        <!-- Pagination -->
        <div class="mt-4 flex flex-wrap items-center gap-2">
            <template x-for="(link, key) in tickets.links" :key="key">
                <div>
                    <div x-show="link.url === null" class="cursor-not-allowed rounded-full px-3 py-1 text-sm text-gray-400"
                        x-html="link.label" aria-disabled="true"></div>

                    <button x-show="link.url !== null" x-on:click="fetchTickets(link.url)"
                        class="rounded-full px-3 py-1 text-sm ring-1 ring-gray-300 hover:bg-gray-50"
                        :class="link.active ? 'bg-gray-900 text-white ring-gray-900 hover:bg-gray-900' : 'text-gray-700'"
                        x-html="link.label">
                    </button>
                </div>
            </template>
        </div>
    </div>
@endcomponent
