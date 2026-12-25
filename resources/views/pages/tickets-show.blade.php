@component('layouts.app')
    @php
        $isSupportViewer =
            in_array(auth()->user()->email, config('app.superadmins')) ||
            in_array(auth()->user()->email, config('app.customer-cares'));

        // Support staff get the reply clipboard (saved shortcuts) on the composer.
        $canUseClips =
            in_array(auth()->user()->email, config('app.admins')) ||
            in_array(auth()->user()->email, config('app.superadmins')) ||
            in_array(auth()->user()->email, config('app.customer-cares'));

        // Determine the ticket owner's language. Prefer their saved profile language,
        // otherwise detect it from their most recent message so tickets created before
        // language tracking still resolve to the correct language.
        $requesterLang = $data['ticket']->user->language;
        if (!$requesterLang) {
            $lastUserMessage = $data['ticket']->messages
                ->filter(
                    fn($m) => $m->sent_by == $data['ticket']['user_id'] &&
                        trim((string) $m->getRawOriginal('content')) !== '',
                )
                ->last();
            if ($lastUserMessage) {
                $detected = \App\Support\Translation::translate($lastUserMessage->getRawOriginal('content'), 'en');
                $requesterLang = $detected['source'] ?? null;
            }
        }

        $viewerLang = auth()->user()->language ?: ($requesterLang ?: 'en');
    @endphp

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

            <div class="flex items-center gap-2">
                @if ($isSupportViewer && !empty($data['nextTicketId']))
                    {{-- The desk walks the list without going back to it: this opens
                         the next chat under the same filter the list was showing. --}}
                    <a href="{{ route('support.ticket.user.show', ['id' => $data['nextTicketId']]) }}{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}"
                        class="inline-flex items-center gap-1 rounded-full px-4 py-2 text-sm font-semibold text-indigo-700 ring-1 ring-indigo-300 hover:bg-indigo-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">
                        Next
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M10.293 15.707a1 1 0 010-1.414L13.586 11H4a1 1 0 110-2h9.586l-3.293-3.293A1 1 0 0111.707 4.293l5 5a1 1 0 010 1.414l-5 5a1 1 0 01-1.414 0z"
                                clip-rule="evenodd" />
                        </svg>
                    </a>
                @endif

                <a href="{{ route('support.ticket.user.create.view') }}"
                    class="inline-flex items-center rounded-full bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">
                    New message
                </a>
            </div>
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
                        <dt class="text-gray-600">Language:</dt>
                        <dd class="text-gray-900">
                            {{ $requesterLang ? strtoupper($requesterLang) : 'Unknown' }}
                        </dd>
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


        {{-- A member reads the conversation first and writes underneath it, so
             the newest word sits just above the box. The desk keeps the box on
             top with the conversation beneath it. --}}
        @if (! $isSupportViewer)
            <div id="ticket-thread" class="mb-8">
                @include('components.ticket-thread', ['viewerIsSupport' => $isSupportViewer])
            </div>
        @endif

        <form action="{{ route('support.ticket.user.edit') }}" method="post" enctype="multipart/form-data"
            data-ticket-composer
            class="mb-8 rounded-2xl border border-gray-200 bg-white shadow-sm">
            @csrf
            <input type="hidden" name="ticket" value="{{ $data['ticket']['id'] }}">

            <div class="flex items-center justify-between border-b border-gray-200 px-5 py-4">
                <h2 class="text-base font-semibold text-gray-900">Add new message</h2>

                @if ($canUseClips)
                    <button type="button" data-clips-btn class="cc-clips-btn"
                        title="Saved reply shortcuts">Clips</button>
                @endif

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
                        accept="image/jpeg,image/png,application/pdf,video/mp4"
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

        {{-- Desk view: the thread stays beneath the composer. The member's copy
             is rendered above, so only one #ticket-thread is ever on the page —
             the one the poll below refreshes in place. --}}
        @if ($isSupportViewer)
            <div id="ticket-thread">
                @include('components.ticket-thread', ['viewerIsSupport' => $isSupportViewer])
            </div>
        @endif

    </div>

    {{-- The assistant's typing dots. Defined here rather than relying on the
         compiled utilities, so the three dots keep their gentle rise-and-fall
         wherever a "typing" line is shown. --}}
    <style>
        @keyframes tb-typing {
            0%, 60%, 100% { transform: translateY(0); opacity: .4; }
            30% { transform: translateY(-4px); opacity: 1; }
        }
        .tb-typing-dot { animation: tb-typing 1.2s infinite ease-in-out; }
    </style>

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

    {{-- Live conversation. The thread refreshes itself as replies arrive, so an
         answer appears on its own while the chat stays open — no reload needed.
         Plain fetch() is used rather than the bundled axios, because this inline
         script runs before the deferred app bundle has put axios on the page.
         Paused while the tab is hidden. --}}
    <script>
        (function() {
            var thread = document.getElementById('ticket-thread');
            if (!thread) return;

            var messagesUrl = @js(route('support.ticket.user.messages', ['id' => $data['ticket']['id']]));
            var viewedUrl = @js(route('support.ticket.user.message.viewed', ['id' => 'MSG_ID']));
            var viewerIsSupport = @js($isSupportViewer);
            var fingerprint = @js(($data['ticket']->messages->first()?->id ?? 0) . ':' . $data['ticket']->messages->count());
            var busy = false;

            function csrfToken() {
                var meta = document.querySelector('meta[name="csrf-token"]');
                if (meta) return meta.getAttribute('content');
                var input = document.querySelector('input[name="_token"]');
                return input ? input.value : '';
            }

            function scrollToLatest() {
                var latest = document.getElementById('chat-latest');
                if (latest) latest.scrollIntoView({ block: 'start' });
            }

            function applyPayload(payload) {
                if (!payload || !payload.fingerprint || payload.fingerprint === fingerprint) return;

                fingerprint = payload.fingerprint;
                thread.innerHTML = payload.html;

                if (payload.viewed_id) {
                    fetch(viewedUrl.replace('MSG_ID', payload.viewed_id), {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken(),
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    }).catch(function() {});
                }

                if (!viewerIsSupport) scrollToLatest();
            }

            function poll() {
                if (busy || document.hidden) return;
                busy = true;
                fetch(messagesUrl, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                }).then(function(r) {
                    return r.ok ? r.json() : null;
                }).then(function(payload) {
                    if (payload) applyPayload(payload);
                }).catch(function() {}).then(function() {
                    busy = false;
                });
            }

            setInterval(poll, 2500);
            document.addEventListener('visibilitychange', function() {
                if (!document.hidden) poll();
            });

            // A member opens on the newest word, with the box right beneath it.
            if (!viewerIsSupport) scrollToLatest();

            // Writing in the chat: sent in the background so the page never
            // reloads and the member never leaves the conversation they have
            // open. Their own words and a "hold on" note go up at once, and the
            // answer then replaces that note through the same refresh above.
            // Only the member's side does this; the desk keeps its own
            // send-and-return.
            function appendPending(content) {
                content = (content || '').trim();
                if (!content) return null;

                var previous = document.getElementById('chat-latest');
                if (previous) previous.removeAttribute('id');

                // The member's own words, shown exactly like a landed message.
                var bubble = document.createElement('div');
                bubble.className = 'flex w-full scroll-mt-24 justify-start';
                var inner = document.createElement('div');
                inner.className = 'max-w-[90%] w-full sm:max-w-[70%]';
                var card = document.createElement('div');
                card.className = 'rounded-2xl border border-gray-200 bg-white p-4 shadow-sm';
                var pre = document.createElement('pre');
                pre.className = 'whitespace-pre-wrap break-words font-sans text-sm text-gray-800';
                pre.textContent = content;
                card.appendChild(pre);
                inner.appendChild(card);
                bubble.appendChild(inner);
                thread.appendChild(bubble);

                // The stand-in for the answer to come: a typing indicator that
                // the real reply replaces through the refresh above.
                var note = document.createElement('div');
                note.id = 'chat-latest';
                note.className = 'flex w-full scroll-mt-24 justify-end';
                var noteInner = document.createElement('div');
                noteInner.className = 'max-w-[90%] w-full sm:max-w-[70%]';
                var noteCard = document.createElement('div');
                noteCard.className =
                    'flex items-center gap-2 rounded-2xl border border-indigo-200 bg-indigo-50 p-4 text-sm text-indigo-900';
                noteCard.innerHTML =
                    '<span>typing</span>' +
                    '<span style="display:inline-flex;align-items:center;gap:4px" aria-hidden="true">' +
                    '<span class="tb-typing-dot" style="width:6px;height:6px;border-radius:9999px;background:#6366f1;display:inline-block;animation-delay:-0.3s"></span>' +
                    '<span class="tb-typing-dot" style="width:6px;height:6px;border-radius:9999px;background:#6366f1;display:inline-block;animation-delay:-0.15s"></span>' +
                    '<span class="tb-typing-dot" style="width:6px;height:6px;border-radius:9999px;background:#6366f1;display:inline-block"></span>' +
                    '</span>';
                noteInner.appendChild(noteCard);
                note.appendChild(noteInner);
                thread.appendChild(note);

                scrollToLatest();
                return { bubble: bubble, note: note };
            }

            var form = document.querySelector('form[data-ticket-composer]');

            if (!viewerIsSupport && form && window.FormData && window.fetch) {
                function showComposerError(message) {
                    var existing = form.querySelector('[data-composer-error]');
                    if (existing) existing.remove();

                    var box = document.createElement('div');
                    box.setAttribute('data-composer-error', '');
                    box.className = 'mx-5 mt-5 rounded-lg bg-red-50 p-3 text-sm text-red-700 ring-1 ring-red-200';
                    box.textContent = message || 'Your message could not be sent. Please try again.';
                    form.insertBefore(box, form.firstChild);
                }

                form.addEventListener('submit', function(event) {
                    event.preventDefault();

                    if (form.dataset.sending === '1') return;
                    form.dataset.sending = '1';

                    var button = form.querySelector('button[type="submit"]');
                    if (button) button.disabled = true;

                    var existingError = form.querySelector('[data-composer-error]');
                    if (existingError) existingError.remove();

                    var contentEl = form.querySelector('[name="content"]');
                    var pending = appendPending(contentEl ? contentEl.value : '');

                    fetch(form.action, {
                        method: 'POST',
                        body: new FormData(form),
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    }).then(function(r) {
                        return r.json().catch(function() {
                            return {};
                        });
                    }).then(function(payload) {
                        // A reply that landed always carries the refreshed
                        // thread; anything else means the send did not land.
                        if (!payload || !payload.fingerprint) {
                            return Promise.reject(payload);
                        }

                        applyPayload(payload);
                        form.reset();
                        form.dataset.sending = '0';
                        if (button) button.disabled = false;
                    }).catch(function(payload) {
                        // Stay in the conversation: take the stand-in back down,
                        // keep the member's words in the box, and say what went
                        // wrong in place. The chat never navigates away.
                        form.dataset.sending = '0';
                        if (button) button.disabled = false;
                        if (pending) {
                            if (pending.bubble && pending.bubble.parentNode) pending.bubble.remove();
                            if (pending.note && pending.note.parentNode) pending.note.remove();
                        }
                        showComposerError(payload && payload.message ? payload.message : '');
                    });
                });
            }
        })();
    </script>

    @if ($canUseClips)
        @include('components.clips')
    @endif
@endcomponent
