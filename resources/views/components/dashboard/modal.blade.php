@php
    $data['hasWebPush'] = hasWebPush();
@endphp

{{--
    Shared dashboard modal system.

    Every dashboard modal renders as a true pop-up overlay (dark premium
    glass). All styling lives in the self-contained <style> block below so the
    component never depends on the compiled Tailwind bundle. Driven by
    $store.dashboard.data.activeModal:
      - colors      : { border, text, background } accent for the modal
      - modalTitle  : optional heading (fallback "Attention")
      - modalText   : body copy (supports paragraphs via \n\n and inline links)
      - buttons     : optional [ { label, url?, style?, action? } ]
      - dismissible : set to false to hide the close affordances
--}}

<style>
    [x-cloak] {
        display: none !important;
    }

    .mh-root *,
    .mh-root *::before,
    .mh-root *::after {
        box-sizing: border-box;
    }

    @keyframes mhFadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    @keyframes mhPopIn {
        from {
            opacity: 0;
            transform: translateY(16px) scale(.96);
        }

        to {
            opacity: 1;
            transform: none;
        }
    }

    .mh-backdrop {
        position: fixed;
        inset: 0;
        z-index: 60;
        background: rgba(2, 6, 23, .78);
        -webkit-backdrop-filter: blur(10px);
        backdrop-filter: blur(10px);
        animation: mhFadeIn .2s ease-out both;
    }

    .mh-stage {
        position: fixed;
        inset: 0;
        z-index: 60;
        display: flex;
        align-items: flex-end;
        justify-content: center;
        overflow-y: auto;
        padding: 0;
    }

    .mh-card {
        position: relative;
        width: 100%;
        max-width: 32rem;
        padding: 1px;
        border-radius: 24px 24px 0 0;
        background: linear-gradient(to bottom, rgba(255, 255, 255, .22), rgba(255, 255, 255, .06), rgba(255, 255, 255, 0));
        box-shadow: 0 40px 100px -24px rgba(2, 6, 23, .95);
        animation: mhPopIn .32s cubic-bezier(.16, 1, .3, 1) both;
    }

    .mh-panel {
        position: relative;
        overflow: hidden;
        border-radius: 23px 23px 0 0;
        background: rgba(15, 23, 42, .94);
        -webkit-backdrop-filter: blur(24px);
        backdrop-filter: blur(24px);
        color: #f1f5f9;
    }

    @media (min-width: 640px) {
        .mh-stage {
            align-items: center;
            padding: 1rem;
        }

        .mh-card {
            border-radius: 26px;
        }

        .mh-panel {
            border-radius: 25px;
        }
    }

    .mh-glow {
        position: absolute;
        width: 14rem;
        height: 14rem;
        border-radius: 9999px;
        filter: blur(64px);
        pointer-events: none;
    }

    .mh-glow-tr {
        right: -4rem;
        top: -6rem;
        opacity: .30;
    }

    .mh-glow-bl {
        left: -4rem;
        bottom: -6rem;
        opacity: .20;
    }

    .mh-hairline {
        position: absolute;
        left: 0;
        right: 0;
        top: 0;
        height: 1px;
        background: linear-gradient(to right, transparent, rgba(255, 255, 255, .45), transparent);
    }

    .mh-head {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1.5rem 1.5rem .75rem;
    }

    .mh-badge {
        display: inline-flex;
        height: 3rem;
        width: 3rem;
        flex: none;
        align-items: center;
        justify-content: center;
        border-radius: 1rem;
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .15);
    }

    .mh-badge svg {
        display: block;
        width: 1.5rem;
        height: 1.5rem;
    }

    .mh-badge-cyan {
        background: rgba(6, 182, 212, .15);
        color: #67e8f9;
    }

    .mh-headtext {
        min-width: 0;
        flex: 1 1 0%;
        padding-top: 2px;
    }

    .mh-title {
        margin: 0;
        font-size: 1.125rem;
        font-weight: 600;
        letter-spacing: -.01em;
        color: #ffffff;
    }

    .mh-sub {
        margin: .125rem 0 0;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .18em;
        color: #94a3b8;
    }

    .mh-close {
        display: inline-flex;
        height: 2.25rem;
        width: 2.25rem;
        flex: none;
        align-items: center;
        justify-content: center;
        margin: -4px -6px 0 0;
        border: 0;
        border-radius: .75rem;
        background: transparent;
        color: #94a3b8;
        cursor: pointer;
        transition: background .15s ease, color .15s ease;
    }

    .mh-close:hover {
        background: rgba(255, 255, 255, .1);
        color: #ffffff;
    }

    .mh-close svg {
        width: 1.25rem;
        height: 1.25rem;
    }

    .mh-body {
        padding: 0 1.5rem 1.25rem;
    }

    .mh-prose {
        white-space: pre-line;
        font-size: 15px;
        line-height: 1.75;
        color: #f1f5f9;
    }

    .mh-prose a {
        color: #a5b4fc;
        font-weight: 600;
        text-decoration: none;
        border-bottom: 1px solid rgba(165, 180, 252, .45);
    }

    .mh-prose a:hover {
        color: #c7d2fe;
        border-bottom-color: #c7d2fe;
    }

    .mh-foot {
        display: flex;
        flex-direction: column;
        gap: .75rem;
        border-top: 1px solid rgba(255, 255, 255, .1);
        background: rgba(255, 255, 255, .03);
        padding: 1rem 1.5rem;
    }

    .mh-foot-secure {
        display: flex;
        align-items: center;
        gap: .375rem;
        font-size: 11px;
        font-weight: 600;
        color: #94a3b8;
    }

    .mh-foot-secure svg {
        width: .875rem;
        height: .875rem;
    }

    .mh-actions {
        display: flex;
        flex-direction: column-reverse;
        gap: .5rem;
    }

    @media (min-width: 640px) {
        .mh-foot {
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
        }

        .mh-actions {
            flex-direction: row;
            justify-content: flex-end;
        }
    }

    .mh-btn {
        display: inline-flex;
        width: 100%;
        align-items: center;
        justify-content: center;
        border: 1px solid transparent;
        border-radius: .75rem;
        padding: .625rem 1.25rem;
        font-size: .875rem;
        font-weight: 600;
        line-height: 1.25rem;
        text-decoration: none;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease, box-shadow .15s ease;
    }

    .mh-btn-primary {
        background-image: linear-gradient(to right, #6366f1, #8b5cf6);
        color: #ffffff;
        box-shadow: 0 12px 28px -12px rgba(76, 29, 149, .95);
    }

    .mh-btn-primary:hover {
        background-image: linear-gradient(to right, #818cf8, #a78bfa);
    }

    .mh-btn-cyan {
        background-image: linear-gradient(to right, #06b6d4, #6366f1);
        color: #ffffff;
        box-shadow: 0 12px 28px -12px rgba(8, 51, 68, .95);
    }

    .mh-btn-cyan:hover {
        background-image: linear-gradient(to right, #22d3ee, #818cf8);
    }

    .mh-btn-secondary {
        border-color: rgba(255, 255, 255, .15);
        background: rgba(255, 255, 255, .05);
        color: #e2e8f0;
    }

    .mh-btn-secondary:hover {
        background: rgba(255, 255, 255, .1);
    }

    @media (min-width: 640px) {
        .mh-btn {
            width: auto;
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .mh-backdrop,
        .mh-card {
            animation: none;
        }
    }
</style>

<div class="mh-root" x-data="{
    colors() {
        return $store.dashboard.data.activeModal?.colors || {
            border: '#6366f1',
            text: '#818cf8',
            background: 'rgba(99, 102, 241, .18)'
        };
    },
    title() {
        return $store.dashboard.data.activeModal?.modalTitle || 'Attention';
    },
    isDismissible() {
        return $store.dashboard.data.activeModal?.dismissible !== false;
    },
    dismiss() {
        $store.dashboard.data.activeModal = null;
    },
    isSecondary(button) {
        return button.style === 'secondary' || button.action === 'closeModal';
    },
    buttonClass(button) {
        return this.isSecondary(button) ? 'mh-btn mh-btn-secondary' : 'mh-btn mh-btn-primary';
    }
}" x-id="['mh-modal-title', 'wp-title']">

    {{-- ======================== MAIN POP-UP ========================= --}}
    <template x-if="$store.dashboard.data.activeModal">
        <div x-cloak x-on:keydown.escape.window="isDismissible() && dismiss()">

            {{-- Backdrop --}}
            <div class="mh-backdrop" @click="isDismissible() && dismiss()"></div>

            {{-- Centering stage (bottom-sheet on mobile) --}}
            <div class="mh-stage">
                <div class="mh-card">
                    <div class="mh-panel" role="dialog" aria-modal="true" :aria-labelledby="$id('mh-modal-title')"
                        @click.stop>

                        {{-- Ambient accent glow --}}
                        <div class="mh-glow mh-glow-tr" :style="`background: ${colors().border}`"></div>
                        <div class="mh-glow mh-glow-bl" :style="`background: ${colors().border}`"></div>

                        {{-- Top highlight --}}
                        <div class="mh-hairline"></div>

                        <div style="position: relative">
                            {{-- Header --}}
                            <div class="mh-head">
                                <span class="mh-badge"
                                    :style="`background: ${colors().background}; color: ${colors().text}`">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M9.401 3.003c1.155-2 4.043-2 5.197 0l6.607 11.443c1.154 2-.29 4.5-2.599 4.5H5.395c-2.309 0-3.753-2.5-2.599-4.5L9.4 3.003ZM12 8.25a.75.75 0 0 1 .75.75v3.5a.75.75 0 0 1-1.5 0V9a.75.75 0 0 1 .75-.75Zm0 8.25a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </span>

                                <div class="mh-headtext">
                                    <h2 class="mh-title" :id="$id('mh-modal-title')" x-text="title()"></h2>
                                    <p class="mh-sub">Important account notice</p>
                                </div>

                                <template x-if="isDismissible()">
                                    <button type="button" class="mh-close" @click="dismiss()" aria-label="Dismiss">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path
                                                d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" />
                                        </svg>
                                    </button>
                                </template>
                            </div>

                            {{-- Body --}}
                            <div class="mh-body">
                                <div class="mh-prose" x-html="$store.dashboard.data.activeModal.modalText"></div>
                            </div>

                            {{-- Footer --}}
                            <div class="mh-foot">
                                <div class="mh-foot-secure">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M10 1a4.5 4.5 0 0 0-4.5 4.5V9H5a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2h-.5V5.5A4.5 4.5 0 0 0 10 1Zm3 8V5.5a3 3 0 1 0-6 0V9h6Z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    Secure · {{ config('app.name') }}
                                </div>

                                <div class="mh-actions">
                                    <template x-for="(button, index) in ($store.dashboard.data.activeModal.buttons || [])"
                                        :key="index">
                                        <a :href="button.url || '#'" x-text="button.label" :class="buttonClass(button)"
                                            @click="if (!button.url) { $event.preventDefault(); dismiss(); }"></a>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </template>

    {{-- ==================== COUNTDOWN TICKER (shared) ==================== --}}
    <script>
        (() => {
            const formatCountdown = seconds => {
                const safeSeconds = Math.max(0, Math.floor(seconds));
                const hours = Math.floor(safeSeconds / 3600);
                const minutes = Math.floor((safeSeconds % 3600) / 60);
                const secs = safeSeconds % 60;
                const pad = value => String(value).padStart(2, '0');

                return `${pad(hours)}H ${pad(minutes)}M ${pad(secs)}S`;
            };

            const tickCountdowns = () => {
                document.querySelectorAll('[data-countdown]').forEach(element => {
                    const target = new Date(element.dataset.countdown).getTime();

                    if (!target) return;

                    const seconds = (target - Date.now()) / 1000;
                    element.textContent = formatCountdown(seconds);

                    if (seconds <= 0 && element.dataset.countdownReload === '1' && !element.dataset.reloading) {
                        element.dataset.reloading = '1';
                        window.location.reload();
                    }
                });
            };

            tickCountdowns();
            setInterval(tickCountdowns, 1000);
        })();
    </script>

    {{-- ========================= WEB PUSH POP-UP ========================= --}}
    @if (!$data['hasWebPush'])
        <div x-show="$store.dashboard.webPushModal" x-cloak x-transition.opacity
            @keydown.window.escape="$store.dashboard.webPushModal=false">
            <div class="mh-backdrop" @click="$store.dashboard.webPushModal=false"></div>

            <div class="mh-stage">
                <div class="mh-card" style="max-width: 28rem">
                    <div class="mh-panel" role="dialog" aria-modal="true" :aria-labelledby="$id('wp-title')" @click.stop
                        x-init="$watch('$store.dashboard.webPushModal', v => v && $nextTick(() => $refs.enableBtn?.focus()))">

                        <div class="mh-glow mh-glow-tr" style="background: #06b6d4"></div>
                        <div class="mh-glow mh-glow-bl" style="background: #6366f1"></div>
                        <div class="mh-hairline"></div>

                        <div style="position: relative">
                            <div class="mh-head">
                                <span class="mh-badge mh-badge-cyan">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                        <path
                                            d="M12 2.25A6.75 6.75 0 0 0 5.25 9v.75a8.217 8.217 0 0 1-2.119 5.52.75.75 0 0 0 .298 1.206c1.544.57 3.16.99 4.831 1.243a3.75 3.75 0 1 0 7.48 0 24.583 24.583 0 0 0 4.83-1.244.75.75 0 0 0 .298-1.205 8.217 8.217 0 0 1-2.118-5.52V9A6.75 6.75 0 0 0 12 2.25ZM9.75 18c0-.034 0-.067.002-.1a25.05 25.05 0 0 0 4.496 0l.002.1a2.25 2.25 0 1 1-4.5 0Z" />
                                    </svg>
                                </span>

                                <div class="mh-headtext">
                                    <h2 class="mh-title" :id="$id('wp-title')">Enable Notifications</h2>
                                    <p class="mh-sub">Stay in the loop</p>
                                </div>
                            </div>

                            <div class="mh-body">
                                <p class="mh-prose" style="margin: 0">
                                    Get instant updates, offers, and important news right in your browser.
                                    <strong style="color: #ffffff">Enable notifications</strong> to never miss a thing.
                                </p>
                            </div>

                            <div class="mh-foot">
                                <div class="mh-foot-secure">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M10 1a4.5 4.5 0 0 0-4.5 4.5V9H5a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2h-.5V5.5A4.5 4.5 0 0 0 10 1Zm3 8V5.5a3 3 0 1 0-6 0V9h6Z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    You can turn this off anytime
                                </div>

                                <div class="mh-actions">
                                    <button type="button" class="mh-btn mh-btn-secondary"
                                        x-on:click="$store.dashboard.webPushModal=false">
                                        Not now
                                    </button>

                                    <button type="button" x-ref="enableBtn" class="mh-btn mh-btn-cyan"
                                        @click="$store.dashboard.webPushModal=false; subscribeUser()">
                                        Enable notifications
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
