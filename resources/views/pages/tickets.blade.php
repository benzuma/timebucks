@component('layouts.app')
    @php
        // Header labels are shown in the visitor's own language.
        $viewerLang = viewerLanguage();
    @endphp
    <div class="mx-auto max-w-5xl px-4 pt-6 pb-12 text-gray-900">

        {{-- Top bar: agent + status + CTA --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap items-center gap-3 text-sm">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/70 px-3 py-1 ring-1 ring-gray-200">
                    <span class="font-medium text-gray-600">{{ translateForViewer('Customer support:', $viewerLang) }}</span>
                    <span class="font-semibold text-indigo-700">{{ activeAgent() }}</span>
                </span>

                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/70 px-3 py-1 ring-1 ring-gray-200">
                    <span class="relative flex h-2 w-2">
                        <span
                            class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-500"></span>
                    </span>
                    <span class="font-medium text-emerald-700">{{ translateForViewer('Online', $viewerLang) }}</span>
                </span>
            </div>

            <a href="{{ route('support.ticket.user.create.view') }}"
                class="inline-flex items-center justify-center rounded-full bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">
                {{ translateForViewer('New Ticket', $viewerLang) }}
            </a>
        </div>

        {{-- Notifications --}}
        @if (!empty($data['ticketNotifications']) && count($data['ticketNotifications']) > 0)
            <div class="mt-6 space-y-3">
                @foreach ($data['ticketNotifications'] as $ticket)
                    <a href="{{ route('support.ticket.user.show.notification', ['id' => $ticket['id']]) }}"
                        class="block rounded-xl bg-gradient-to-r from-indigo-600 to-fuchsia-600 p-1 hover:shadow-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">
                        <div class="flex items-center justify-between rounded-[10px] bg-indigo-50 p-4">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="truncate text-sm font-semibold text-indigo-900">
                                        {{ $ticket['subject'] }}
                                    </span>
                                    @if (!empty($ticket['created_at']))
                                        <span class="text-xs text-indigo-700/80">({{ $ticket['created_at'] }})</span>
                                    @endif
                                </div>
                                <p class="mt-1 line-clamp-1 text-xs text-indigo-900/80">
                                    {{ $ticket['content'] ?? '' }}
                                </p>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" class="ml-4 h-6 w-6 text-indigo-800/70"
                                viewBox="0 0 24 24" fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm4.28 10.28a.75.75 0 0 0 0-1.06l-3-3a.75.75 0 1 0-1.06 1.06l1.72 1.72H8.25a.75.75 0 0 0 0 1.5h5.69l-1.72 1.72a.75.75 0 1 0 1.06 1.06l3-3Z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif

        {{-- Ticket list --}}
        <div class="mt-8">
            <div class="mb-3 text-sm font-semibold text-gray-700">Tickets</div>

            <div class="space-y-3">
                @foreach ($data['tickets'] as $ticket)
                    @php
                        $first = $ticket->messages->first();
                        $isUnread = $first && $first['sent_by'] != $ticket['user_id'] && !$first['viewed'];
                    @endphp

                    <a href="{{ route('support.ticket.user.show', ['id' => $ticket['id']]) }}"
                        class="group block rounded-xl border bg-white p-4 ring-1 ring-gray-200 transition hover:-translate-y-0.5 hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500
                              {{ $isUnread ? 'border-indigo-300 bg-indigo-50 ring-indigo-200' : '' }}">
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <h3 class="truncate text-sm font-semibold text-gray-900">
                                        {{ $ticket['subject'] }}
                                    </h3>

                                    @if ($isUnread)
                                        <span
                                            class="inline-flex items-center rounded-full bg-indigo-600 px-2 py-0.5 text-[10px] font-semibold text-white">
                                            Unread
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center rounded-full bg-gray-100 px-2 py-0.5 text-[10px] font-medium text-gray-600">
                                            Viewed
                                        </span>
                                    @endif

                                    @if (!empty($first['created_at']))
                                        <span class="text-xs text-gray-500">({{ $first['created_at'] }})</span>
                                    @endif
                                </div>

                                <p class="mt-1 line-clamp-1 text-xs text-gray-600">
                                    {!! $first['content'] ?? '' !!}
                                </p>
                            </div>

                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="mt-1 h-5 w-5 shrink-0 text-gray-400 transition group-hover:text-indigo-500"
                                viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M10.293 15.707a1 1 0 010-1.414L13.586 11H4a1 1 0 110-2h9.586l-3.293-3.293A1 1 0 0111.707 4.293l5 5a1 1 0 010 1.414l-5 5a1 1 0 01-1.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                    </a>
                @endforeach
            </div>

            @if ($data['tickets']->count() < 1)
                <div class="mt-6 rounded-xl border border-dashed border-gray-300 bg-white p-8 text-center">
                    <div class="mx-auto mb-2 h-10 w-10 rounded-full bg-gray-100 p-2 text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-full w-full" viewBox="0 0 24 24"
                            fill="currentColor">
                            <path
                                d="M20 8h-3V6a5 5 0 10-10 0v2H4a2 2 0 00-2 2v9a3 3 0 003 3h14a3 3 0 003-3v-9a2 2 0 00-2-2zM9 6a3 3 0 116 0v2H9V6z" />
                        </svg>
                    </div>
                    <p class="text-sm text-gray-600">No tickets found.</p>
                    <a href="{{ route('support.ticket.user.create.view') }}"
                        class="mt-4 inline-flex items-center justify-center rounded-full bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">
                        Create your first ticket
                    </a>
                </div>
            @endif
        </div>
    </div>
@endcomponent
