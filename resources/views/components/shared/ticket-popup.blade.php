@php
    $agentName = activeAgent();
    $liveChatProvider = \Illuminate\Support\Facades\Cache::get('live_chat_provider', 'chatroom');
    $supportActionUrl = $liveChatProvider === 'chatroom'
        ? route('chatroom')
        : route('support.ticket.user.create.view');
    $supportActionLabel = in_array($liveChatProvider, ['chatroom', 'tawk'], true)
        ? 'Start chat'
        : 'Create a support ticket';
@endphp

<style>
    [x-cloak] {
        display: none !important;
    }
</style>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('ticketHelpPopup', () => ({
            visible: false,
            activeMs: Alpine.$persist(0).as('pond5TicketHelpPopup.activeMs'),
            lastShownAt: Alpine.$persist(0).as('pond5TicketHelpPopup.lastShownAt'),
            lastActivityAt: 0,
            lastTickAt: Date.now(),
            autoHideTimer: null,
            cooldownMs: 6 * 60 * 60 * 1000,
            activeRequirementMs: 7 * 60 * 1000,
            inactivityWindowMs: 30 * 1000,
            autoHideMs: 2 * 60 * 1000,

            init() {
                ['click', 'keydown', 'mousemove', 'scroll', 'touchstart'].forEach((eventName) => {
                    window.addEventListener(eventName, () => this.registerActivity(), {
                        passive: true
                    });
                });

                document.addEventListener('visibilitychange', () => {
                    this.lastTickAt = Date.now();
                    this.registerActivity();
                });

                window.setInterval(() => this.updateActiveTime(), 1000);
            },

            canShow() {
                return Date.now() - Number(this.lastShownAt || 0) >= this.cooldownMs;
            },

            hidePopup() {
                this.visible = false;
                window.clearTimeout(this.autoHideTimer);
            },

            showPopup() {
                if (this.visible || !this.canShow()) {
                    return;
                }

                this.visible = true;
                this.lastShownAt = Date.now();
                this.activeMs = 0;

                window.clearTimeout(this.autoHideTimer);
                this.autoHideTimer = window.setTimeout(() => this.hidePopup(), this.autoHideMs);
            },

            registerActivity() {
                this.lastActivityAt = Date.now();
            },

            updateActiveTime() {
                const now = Date.now();
                const elapsed = now - this.lastTickAt;
                this.lastTickAt = now;

                if (
                    document.visibilityState === 'visible' &&
                    this.lastActivityAt &&
                    now - this.lastActivityAt <= this.inactivityWindowMs &&
                    this.canShow()
                ) {
                    this.activeMs = Number(this.activeMs || 0) + elapsed;

                    if (this.activeMs >= this.activeRequirementMs) {
                        this.showPopup();
                    }
                }
            },

            handleAction(event) {
                this.lastShownAt = Date.now();

                if ('{{ $liveChatProvider }}' === 'tawk') {
                    event.preventDefault();
                    this.hidePopup();

                    if (window.Tawk_API?.maximize) {
                        window.Tawk_API.maximize();

                        return;
                    }

                    window.Tawk_API = window.Tawk_API || {};
                    const previousOnLoad = window.Tawk_API.onLoad;

                    window.Tawk_API.onLoad = function() {
                        if (typeof previousOnLoad === 'function') {
                            previousOnLoad();
                        }

                        window.Tawk_API.maximize?.();
                    };
                }
            },
        }));
    });
</script>

<div x-data="ticketHelpPopup" x-show="visible" x-transition.opacity.duration.200ms x-cloak
    class="fixed bottom-52 left-5 z-40 w-80 max-w-[calc(100vw-2rem)] sm:bottom-52" role="dialog" aria-live="polite"
    aria-label="Customer support message">
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white text-gray-900 shadow-2xl shadow-gray-900/15">
        <div class="border-b border-gray-100 bg-gradient-to-r from-indigo-50 via-white to-sky-50 px-4 py-3">
            <div class="flex items-start justify-between gap-3">
                <div class="flex min-w-0 items-center gap-3">
                    <span
                        class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-white ring-1 ring-indigo-100">
                        <img src="{{ asset('contact.png') }}" class="h-10 w-10 rounded-full object-cover" alt="">
                    </span>

                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-gray-950">{{ $agentName }}</p>
                        <p class="mt-0.5 inline-flex items-center gap-1.5 text-xs font-medium text-emerald-700">
                            <span class="relative flex h-2 w-2">
                                <span
                                    class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-500"></span>
                            </span>
                            Online support agent
                        </p>
                    </div>
                </div>

                <button type="button" @click="hidePopup"
                    class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-gray-200 bg-white text-gray-500 shadow-sm transition hover:border-gray-300 hover:text-gray-900"
                    aria-label="Close support message">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <div class="space-y-4 p-4">
            <p class="text-sm leading-6 text-gray-700">
                Hello, I am {{ $agentName }} from Customer Support. How may I help you today?
            </p>

            <a href="{{ $supportActionUrl }}" @click="handleAction"
                class="inline-flex w-full items-center justify-center rounded-full bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">
                {{ $supportActionLabel }}
            </a>
        </div>
    </div>
</div>
