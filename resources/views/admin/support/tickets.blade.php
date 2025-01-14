@component('layouts.app')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('ticketsPage', function() {

                return {
                    form: {},
                    unreadTicketsCount: @js($data['unreadTicketsCount']),
                    tickets: @js($data['tickets']),
                    filters: [{
                            label: 'NO REFERRALS',
                            name: 'noreferrals'
                        },
                        {
                            label: 'HAVE PROCESSING TRANSACTIONS',
                            name: 'haveprocessingtransactions'
                        },

                        {
                            label: 'DONT HAVE  PROCESSING TRANSACTIONS',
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
                            label: 'HAVE REFERRAL LOAN AND WITHDRAWAL',
                            name: 'havereferralloanandwithdrawal'
                        },
                    ],
                    fetchTickets(url) {
                        axios.get(url ?? '{{ route('support.ticket.user.view') }}', {
                            params: this.form,
                            headers: {
                                "api": true,
                            },
                        }).then(response => {
                            history.pushState(null, 'TICKETS', response.request.responseURL);
                            this.tickets = response.data.tickets
                            this.unreadTicketsCount = response.data.unreadTicketsCount
                        })
                    },
                    changeFilter(filter) {

                        if (filter == 'all') {
                            for (let key in this.form) {
                                this.form[key] = false;
                            }
                        } else {
                            filter in this.form ? this.form[filter] = !this.form[filter] : this.form[
                                filter] = true;
                        }

                        this.fetchTickets();
                    },

                    init() {
                        const params = new URLSearchParams(window.location.href.split('?')[1]);
                        for (const [key, value] of params) {
                            let validKey = key.replace(/amp;/g, '');
                            if ((value === 'false' || value === 'true') && validKey !== 'page') {
                                this.form[validKey] = value === 'false' ? false : true;
                            } else {
                                // this.form[validKey] = value;
                            }
                        }
                        console.log(this.tickets)
                        // this.fetchTickets()
                    }

                }
            })
        })
    </script>

    <div class="inline-flex w-full  gap-x-2 px-2">
        <input type="text" class=" rounded-md w-full" value="" placeholder="Search here...">
        <button class=" px-2 py-1 bg-yellow-600 rounded-md text-white font-semibold">SEARCH</button>
    </div>

    <div class="px-2" x-data="ticketsPage">
        <div x-text="unreadTicketsCount +' UNREAD TICKETS'"> </div>
        <div class=" inline-flex w-full justify-between pb-2">

            <div>
                Tickets
            </div>

            <a href="{{ route('support.ticket.user.create.view') }}">
                <button class="bg-[#7d71f7] rounded-full text-sm font-semibold px-2   text-white py-1">NEW
                    TICKET</button>
            </a>
        </div>

        <div class=" inline-flex gap-2 text-sm flex-wrap">
            <button x-on:click="changeFilter('all')" class="  bg-[#7d71f7] rounded-xl px-3 py-2   text-white "
                :class="Object.values(form).every(value => value === false) &&
                    ' border-rose-600 border-1 '">ALL</button>
            <template x-for="item,index in filters">
                <button x-on:click="changeFilter(item.name)" class="  bg-[#7d71f7]  rounded-full px-3 text-white py-2  "
                    :class="form[item.name] && ' border-rose-600 border-1 '" x-text="item.label"> </button>
            </template>


            {{-- <button x-on:click="changeFilter('referrals')" :class="form.referrals && ' border-rose-600 border-1 '"
                class="  bg-[#7d71f7] px-3 py-2  rounded-sm">REFERRALS</button> --}}

        </div>

        <div class="space-y-4 pb-20">

            <template x-for="ticket,index in tickets.data" :key="index">

                <div
                    :class="`w-full ${ ticket.messages[0] && ticket.messages[0]['sent_by'] == ticket['user_id'] && !ticket.messages[0]['viewed'] ? 'text-white' : ' text-gray-300' }  rounded-xl bg-[#7d71f7] p-4  inline-flex  justify-between items-center`">
                    <div>
                        <div class="  font-semibold">
                            <span x-text="ticket['subject']">
                            </span>

                            <span class="text-xs" x-text="`${ticket.messages[0]['date']}`">

                            </span>
                        </div>
                        <div class=" text-sm line-clamp-1" x-html="ticket.messages[0]['content'] ?? ''">
                        </div>
                    </div>



                    <div>
                        <a :href="'{{ route('support.ticket.user.show') }}/' + ticket.id">

                            <template
                                x-if="ticket.messages[0] && ticket.messages[0]['sent_by'] == ticket['user_id'] && !ticket.messages[0]['viewed']">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                    class=" h-6  fill-rose-600  ">
                                    <path fill-rule="evenodd"
                                        d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm4.28 10.28a.75.75 0 0 0 0-1.06l-3-3a.75.75 0 1 0-1.06 1.06l1.72 1.72H8.25a.75.75 0 0 0 0 1.5h5.69l-1.72 1.72a.75.75 0 1 0 1.06 1.06l3-3Z"
                                        clip-rule="evenodd" />
                                </svg>

                            </template>

                            <template
                                x-if="!(ticket.messages[0] && ticket.messages[0]['sent_by'] == ticket['user_id'] && !ticket.messages[0]['viewed'])">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                    class=" h-6  fill-gray-600  ">
                                    <path fill-rule="evenodd"
                                        d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm4.28 10.28a.75.75 0 0 0 0-1.06l-3-3a.75.75 0 1 0-1.06 1.06l1.72 1.72H8.25a.75.75 0 0 0 0 1.5h5.69l-1.72 1.72a.75.75 0 1 0 1.06 1.06l3-3Z"
                                        clip-rule="evenodd" />
                                </svg>
                            </template>
                        </a>
                    </div>


                </div>
            </template>


            <div class="flex flex-wrap mt-4 items-center gap-2">
                <template x-for="link, key in tickets.links" :key="key">
                    <div class="   ">
                        <div x-show="link.url === null" class="text-gray-400  cursor-not-allowed" x-html="link.label"
                            aria-disabled="true"></div>
                        <button x-show="link.url !== null" x-on:click="fetchTickets(link.url)"
                            :class="link.active ? ' text-black bg-white' : 'hover:bg-gray-200 hover:text-gray-900'"
                            class="block px-2 rounded-full   transition duration-150 ease-in-out  focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                            x-html="link.label"></button>
                    </div>
                </template>
            </div>
        </div>


    </div>
@endcomponent
