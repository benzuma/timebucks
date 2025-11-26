@component('layouts.app')
    <div class="mx-auto max-w-4xl px-4 py-10">

        {{-- Page header --}}
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-xl font-semibold text-gray-900">
                    Ticket: {{ $data['ticket']['subject'] }}
                </h1>
                <p class="mt-1 text-sm text-gray-600">
                    Opened {{ $data['ticket']['date'] }} • ID: {{ $data['ticket']['id'] }}
                </p>
            </div>

            <a href="{{ route('support.ticket.user.create.view') }}"
                class="inline-flex items-center rounded-full bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">
                New message
            </a>
        </div>

        {{-- Admin / Support panel: ticket owner details --}}
        @if (in_array(auth()->user()->email, config('app.superadmins')) ||
                in_array(auth()->user()->email, config('app.customer-cares')))
            <div class="mb-6 rounded-2xl border border-indigo-200 bg-indigo-50 p-4">
                <div class="mb-3 text-sm font-semibold text-indigo-900">Requester details</div>
                <dl class="grid gap-4 text-sm sm:grid-cols-2">
                    <div class="flex items-center gap-2">
                        <dt class="text-gray-600">Email:</dt>
                        <dd class="text-gray-900">
                            {{ $data['ticket']['user']['email'] }}
                        </dd>
                        <button type="button" class="ml-2 rounded-md p-1 text-indigo-700 hover:bg-indigo-100"
                            onclick="copy('{{ $data['ticket']['user']['email'] }}')" title="Copy email">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M7.502 6h7.128A3.375 3.375 0 0 1 18 9.375v9.375a3 3 0 0 0 3-3V6.108c0-1.505-1.125-2.811-2.664-2.94a48.972 48.972 0 0 0-.673-.05A3 3 0 0 0 15 1.5h-1.5a3 3 0 0 0-2.663 1.618c-.225.015-.45.032-.673.05C8.662 3.295 7.554 4.542 7.502 6ZM13.5 3A1.5 1.5 0 0 0 12 4.5h4.5A1.5 1.5 0 0 0 15 3h-1.5Z"
                                    clip-rule="evenodd" />
                                <path fill-rule="evenodd"
                                    d="M3 9.375C3 8.339 3.84 7.5 4.875 7.5h9.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-9.75A1.875 1.875 0 0 1 3 20.625V9.375Z"
                                    clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>
                    <div class="flex items-center gap-2">
                        <dt class="text-gray-600">Country:</dt>
                        <dd class="text-gray-900">{{ $data['ticket']->user->country->name ?? '' }}</dd>
                    </div>
                    <div class="flex items-center gap-2">
                        <dt class="text-gray-600">Created:</dt>
                        <dd class="text-gray-900">
                            {{ $data['ticket']['created_at'] }}
                            <span class="text-xs text-gray-500">({{ $data['ticket']['date'] }})</span>
                        </dd>
                    </div>
                </dl>
            </div>
        @endif


        @if (
            $data['userModal'] &&
                (in_array(auth()->user()->email, config('app.superadmins')) ||
                    in_array(auth()->user()->email, config('app.customer-cares'))))
            {{-- <!-- Collapsible Container --> --}}
            <section x-data="{ open: $persist(true) }" class="mb-6 rounded-2xl border border-indigo-200 bg-indigo-50 p-4">
                {{-- <!-- Header / Toggle Button --> --}}
                <button type="button" @click="open = !open" class="flex w-full items-center justify-between text-left">
                    <div>
                        <h2 class="text-sm font-semibold text-indigo-900">
                            User Modal
                        </h2>
                        <p class="mt-1 text-xs text-white/60">
                            {{-- Short description or subtitle goes here. --}}
                        </p>
                    </div>

                    <!-- Icon -->
                    <svg class="h-5 w-5 transform transition-transform duration-200 text-indigo-900"
                        :class="open ? 'rotate-180' : 'rotate-0'" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M19.5 9l-7.5 7.5L4.5 9" />
                    </svg>
                </button>

                {{-- <!-- Content --> --}}
                <div x-show="open" x-transition x-cloak class="mt-4 text-xs text-gray-900 space-y-2">
                    <p style="white-space: pre-line;">
                        {!! $data['userModal']['modalText'] !!}
                    </p>
                </div>
            </section>
        @endif


        <form action="{{ route('support.ticket.user.edit') }}" method="post" enctype="multipart/form-data"
            class="mb-8 rounded-2xl border border-gray-200 bg-white shadow-sm">
            @csrf
            <input type="hidden" name="ticket" value="{{ $data['ticket']['id'] }}">

            <div class="border-b border-gray-200 px-5 py-4">
                <h2 class="text-base font-semibold text-gray-900">Add new message</h2>

                @session('fail')
                    <div class="mt-3 rounded-lg bg-red-50 p-3 text-sm text-red-700 ring-1 ring-red-200">
                        {{ session()->get('fail') }}
                    </div>
                @endsession
            </div>

            <div class="space-y-5 px-5 py-5">
                <div>
                    <label for="content" class="block text-sm font-medium text-gray-900">Message</label>
                    <textarea id="content" name="content" rows="5" placeholder="Describe your update or add extra details…"
                        class="mt-1 block w-full rounded-lg border-gray-300 text-gray-900 placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500">{{ old('content') }}</textarea>
                    <x-input-error :messages="$errors->get('content')" class="mt-2" />
                </div>

                <div>
                    <label for="attachments" class="block text-sm font-medium text-gray-900">
                        Attachments (optional)
                    </label>
                    <input id="attachments" type="file" name="attachments[]" multiple
                        class="mt-1 block w-full cursor-pointer rounded-lg border border-dashed border-gray-300 bg-white p-3 text-sm text-gray-700 file:mr-4 file:rounded-md file:border-0 file:bg-indigo-600 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-indigo-500 focus:border-indigo-500 focus:ring-indigo-500">
                    <x-input-error :messages="$errors->get('attachments[]')" class="mt-2" />
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-gray-200 px-5 py-4">
                <a href="{{ url()->previous() }}"
                    class="inline-flex items-center rounded-full px-4 py-2 text-sm font-semibold text-gray-700 ring-1 ring-gray-300 hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit"
                    class="inline-flex items-center rounded-full bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">
                    Submit new message
                </button>
            </div>
        </form>

        {{-- View tracking for first message (unchanged logic) --}}
        @if (in_array(auth()->user()->email, config('app.superadmins')) ||
                in_array(auth()->user()->email, config('app.customer-cares')))
            @if (
                $data['ticket']->messages->first()['sent_by'] == $data['ticket']['user_id'] &&
                    !$data['ticket']->messages->first()['viewed']
            )
                <div x-init="axios.post('{{ route('support.ticket.user.message.viewed', ['id' => $data['ticket']->messages->first()['id']]) }}')"></div>
            @endif
        @elseif (!in_array(auth()->user()->email, config('app.superadmins')))
            @if (
                $data['ticket']->messages->first()['sent_by'] != $data['ticket']['user_id'] &&
                    !$data['ticket']->messages->first()['viewed']
            )
                <div x-init="axios.post('{{ route('support.ticket.user.message.viewed', ['id' => $data['ticket']->messages->first()['id']]) }}')"></div>
            @endif
        @endif

        {{-- Message thread --}}
        <div class="space-y-4">
            @foreach ($data['ticket']->messages as $message)
                @php
                    $isUser = $message->sent_by == $data['ticket']['user_id'];
                    $senderName = $isUser
                        ? $data['ticket']['user']['name'] ?? 'User'
                        : config('app.ticket-support-name') ?? 'Support';
                @endphp

                <div class="flex w-full  {{ $isUser ? 'justify-start' : 'justify-end' }}">
                    <div class="max-w-[90%] w-full sm:max-w-[70%]">
                        <div
                            class="{{ $isUser
                                ? 'rounded-2xl border border-gray-200 bg-white'
                                : 'rounded-2xl border border-indigo-200 bg-indigo-50' }} p-4 shadow-sm">
                            <div class="mb-2 flex items-center justify-between">
                                <span class="text-sm font-semibold {{ $isUser ? 'text-gray-900' : 'text-indigo-900' }}">
                                    {{ strtolower($senderName) }}
                                </span>

                                @if (in_array(auth()->user()->email, config('app.superadmins')))
                                    <button type="button" class="rounded-md p-1 text-gray-500 hover:bg-gray-100"
                                        onclick="copy(`{{ $message['content'] }}`)" title="Copy message">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <path fill-rule="evenodd"
                                                d="M7.502 6h7.128A3.375 3.375 0 0 1 18 9.375v9.375a3 3 0 0 0 3-3V6.108c0-1.505-1.125-2.811-2.664-2.94a48.972 48.972 0 0 0-.673-.05A3 3 0 0 0 15 1.5h-1.5a3 3 0 0 0-2.663 1.618c-.225.015-.45.032-.673.05C8.662 3.295 7.554 4.542 7.502 6ZM13.5 3A1.5 1.5 0 0 0 12 4.5h4.5A1.5 1.5 0 0 0 15 3h-1.5Z"
                                                clip-rule="evenodd" />
                                            <path fill-rule="evenodd"
                                                d="M3 9.375C3 8.339 3.84 7.5 4.875 7.5h9.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-9.75A1.875 1.875 0 0 1 3 20.625V9.375Z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                @endif
                            </div>

                            {{-- Content --}}
                            <div class="text-sm {{ $isUser ? 'text-gray-800' : 'text-indigo-900' }}">
                                <pre class="whitespace-pre-wrap break-words font-sans">{!! $message['content'] !!}</pre>
                            </div>

                            {{-- Attachments --}}
                            @if ($message['attachments'] && count($message['attachments']) > 0)
                                <div class="mt-3">
                                    <div class="mb-2 text-xs {{ $isUser ? 'text-gray-500' : 'text-indigo-700' }}">
                                        Attachments
                                    </div>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach ($message['attachments'] as $item)
                                            <a href="/storage/{{ $item }}" target="_blank"
                                                rel="noopener noreferrer"
                                                class="block overflow-hidden rounded-lg ring-1 ring-gray-200 hover:ring-indigo-300">
                                                <img src="/storage/{{ $item }}" class="h-24 w-24 object-cover"
                                                    alt="">
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <div class="mt-3 text-right text-xs text-gray-500">
                                {{ $message['created_at'] }}
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>

    <script>
        function copy(value) {
            navigator.clipboard.writeText(value)
                .then(() => {
                    /* optionally toast */
                })
                .catch(() => {
                    /* optionally toast error */
                });
        }
    </script>
@endcomponent
