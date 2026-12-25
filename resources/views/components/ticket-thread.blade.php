{{-- The conversation itself, rendered on its own so the page can refresh it in
     place as new replies arrive. Expects $data and $viewerIsSupport. --}}
@php
    $threadTicket = $data['ticket'];

    // The ticket owner's language. Prefer their saved profile language, otherwise
    // detect it from their most recent message so tickets created before language
    // tracking still resolve to the correct language.
    $requesterLang = $threadTicket->user->language;
    if (! $requesterLang) {
        $lastUserMessage = $threadTicket->messages
            ->filter(
                fn($m) => $m->sent_by == $threadTicket->user_id &&
                    trim((string) $m->getRawOriginal('content')) !== '',
            )
            ->last();
        if ($lastUserMessage) {
            $detected = \App\Support\Translation::translate($lastUserMessage->getRawOriginal('content'), 'en');
            $requesterLang = $detected['source'] ?? null;
        }
    }

    $viewerLang = $viewerIsSupport
        ? (auth()->user()->language ?: 'en')
        : (auth()->user()->language ?: ($requesterLang ?: 'en'));
@endphp

<div class="space-y-4">
    {{-- The desk reads newest first, with the latest word at the top of the
         thread. A member reads oldest first, so the newest word sits at the
         bottom of the thread — right next to the box they write in. --}}
    @foreach ($viewerIsSupport ? $threadTicket->messages : $threadTicket->messages->reverse() as $message)
        @php
            $isUser = $message->sent_by == $threadTicket->user_id;
            // The assistant's own replies are marked as such and shown under the
            // assistant's name rather than an agent's; support replies keep the
            // agent who was on duty when the message was sent, and legacy rows
            // fall back to the generic name.
            $isBot = (bool) $message->is_bot;
            $senderName = $isUser
                ? $threadTicket->user->name ?? 'User'
                : ($isBot
                    ? (config('app.ticket-bot-name') ?: 'Support Assistant')
                    : ($message->agent_name ?: config('app.ticket-support-name') ?: 'Support'));
            $rawOriginal = $message->getRawOriginal('content');
            $messageLang = $message->lang;
            $messageLangDisplay = $messageLang;
            $hasText = trim((string) $rawOriginal) !== '';
            // The desk reads newest first, so its top row is the latest word;
            // the member reads oldest first, so theirs is the bottom row. Either
            // way this marks the latest word, where the viewer is taken on a
            // refresh.
            $isLatest = $viewerIsSupport ? $loop->first : $loop->last;
            // The assistant's "one moment" line while it writes a fresh answer:
            // it reads as a typing indicator, not as a finished reply.
            $isLookingUp = $isBot && $message->bot_topic === 'looking_up';

            // The user reads admin replies in their own language.
            $translatedForViewer = null;
            if (! $viewerIsSupport && ! $isUser && ! $isBot && ! \App\Support\Translation::isEnglish($viewerLang) && $hasText) {
                $res = \App\Support\Translation::translateIfDifferent($rawOriginal, $viewerLang);
                $translatedForViewer = $res['text'] ?? null;
            }

            // Admins read the user's message together with its English
            // translation. New messages have it stored; legacy ones are translated
            // on the fly.
            $englishForAdmin = null;
            if ($viewerIsSupport && $isUser && $hasText) {
                if ($message->translated_content) {
                    $englishForAdmin = $message->translated_content;
                } else {
                    $res = \App\Support\Translation::translateIfDifferent($rawOriginal, 'en');
                    if ($res) {
                        $englishForAdmin = $res['text'];
                        $messageLangDisplay = $messageLang ?: ($res['source'] ?? null);
                    }
                }
            }
        @endphp

        @if ($isLookingUp)
            {{-- The assistant is writing this answer. It shows as a typing
                 indicator while it is the newest word; once the answer lands
                 beneath it, this line drops away, so it reads as replaced by the
                 answer rather than left standing. --}}
            @if ($isLatest)
                <div id="chat-latest" class="flex w-full scroll-mt-24 justify-end">
                    <div class="max-w-[90%] w-full sm:max-w-[70%]">
                        <div class="rounded-2xl border border-indigo-200 bg-indigo-50 p-4 shadow-sm">
                            <div class="mb-2 flex items-center gap-2">
                                <span class="text-sm font-semibold text-indigo-900">
                                    {{ strtolower($senderName) }}
                                </span>
                                <span
                                    class="rounded-full bg-indigo-100 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-indigo-700">
                                    {{ __('Assistant') }}
                                </span>
                            </div>
                            <div class="flex items-center gap-2 text-sm text-indigo-900">
                                <span>{{ __('typing') }}</span>
                                <span style="display:inline-flex;align-items:center;gap:4px" aria-hidden="true">
                                    <span class="tb-typing-dot"
                                        style="width:6px;height:6px;border-radius:9999px;background:#6366f1;display:inline-block;animation-delay:-0.3s"></span>
                                    <span class="tb-typing-dot"
                                        style="width:6px;height:6px;border-radius:9999px;background:#6366f1;display:inline-block;animation-delay:-0.15s"></span>
                                    <span class="tb-typing-dot"
                                        style="width:6px;height:6px;border-radius:9999px;background:#6366f1;display:inline-block"></span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            @continue
        @endif

        <div @if ($isLatest) id="chat-latest" @endif
            class="flex w-full scroll-mt-24 {{ $isUser ? 'justify-start' : 'justify-end' }}">
            <div class="max-w-[90%] w-full sm:max-w-[70%]">
                <div
                    class="{{ $isUser
                        ? 'rounded-2xl border border-gray-200 bg-white'
                        : 'rounded-2xl border border-indigo-200 bg-indigo-50' }} p-4 shadow-sm">
                    <div class="mb-2 flex items-center justify-between">
                        <span class="flex items-center gap-2">
                            <span class="text-sm font-semibold {{ $isUser ? 'text-gray-900' : 'text-indigo-900' }}">
                                {{ strtolower($senderName) }}
                            </span>
                            @if ($isBot)
                                <span
                                    class="rounded-full bg-indigo-100 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-indigo-700">
                                    {{ __('Assistant') }}
                                </span>
                            @endif
                        </span>

                        @if (in_array(auth()->user()->email, config('app.superadmins')))
                            <button type="button" class="rounded-md p-1 text-gray-500 hover:bg-gray-100"
                                onclick="copy(@js($rawOriginal))" title="Copy message">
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
                        @if ($messageLangDisplay && strtolower(substr($messageLangDisplay, 0, 2)) !== 'en')
                            <div class="mb-1 text-[11px] font-medium uppercase tracking-wide text-gray-400">
                                {{ strtoupper($messageLangDisplay) }}
                            </div>
                        @endif

                        @if ($viewerIsSupport)
                            {{-- Admin view: user's original text + English translation side by side --}}
                            <pre class="whitespace-pre-wrap break-words font-sans">{!! $message['content'] !!}</pre>

                            @if ($englishForAdmin)
                                <div class="mt-3 rounded-lg border border-indigo-100 bg-white/70 p-3">
                                    <div
                                        class="mb-1 text-[11px] font-semibold uppercase tracking-wide text-indigo-500">
                                        {{ __('English translation') }}
                                    </div>
                                    <pre class="whitespace-pre-wrap break-words font-sans">{!! convertUrlsToLinks($englishForAdmin) !!}</pre>
                                </div>
                            @endif
                        @elseif ($translatedForViewer)
                            {{-- User view: admin reply shown in the user's language, original on demand --}}
                            <div x-data="{ showOriginal: false }">
                                <pre x-show="!showOriginal" class="whitespace-pre-wrap break-words font-sans">{!! convertUrlsToLinks($translatedForViewer) !!}</pre>
                                <pre x-show="showOriginal" x-cloak class="whitespace-pre-wrap break-words font-sans">{!! $message['content'] !!}</pre>
                                <button type="button" @click="showOriginal = !showOriginal"
                                    class="mt-2 inline-flex items-center gap-1 text-xs font-medium text-indigo-600 hover:text-indigo-800">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M2.036 12.322a1.012 1.012 0 010-.644C3.423 7.51 7.36 5 12 5c4.64 0 8.577 2.51 9.964 6.678.07.205.07.436 0 .644C20.577 16.49 16.64 19 12 19s-8.577-2.51-9.964-6.678z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span x-text="showOriginal ? '{{ __('Hide original') }}' : '{{ __('View original') }}'"></span>
                                </button>
                            </div>
                        @else
                            <pre class="whitespace-pre-wrap break-words font-sans">{!! $message['content'] !!}</pre>
                        @endif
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

                    @if ($isBot && $message->bot_offer_human && ! $viewerIsSupport)
                        <form method="POST" action="{{ route('support.ticket.user.request.human') }}" class="mt-3">
                            @csrf
                            <input type="hidden" name="ticket" value="{{ $threadTicket->id }}">
                            <button type="submit"
                                class="inline-flex items-center gap-1 rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-indigo-700">
                                {{ \App\Support\ChatBot::phrase('human_button', auth()->user()->language ?? null, (string) auth()->id()) }}
                            </button>
                        </form>
                    @endif

                    <div class="mt-3 text-right text-xs text-gray-500">
                        {{ $message['created_at'] }}
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
