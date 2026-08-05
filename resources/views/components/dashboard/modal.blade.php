{{-- <div x-data>

    <div x-show="$store.dashboard.dashboardModal" x-transition>
        <div class=" min-h-screen w-full bg-gray-950 opacity-60 z-50 fixed">
        </div>
        <div
            class=" justify-between items-center    flex text-white  mx-auto p-4 rounded-md fixed h-screen w-full z-50">
            <div class=" tab-content  bg-gray-600 rounded-md  mx-auto w-full p-4 space-y-4 opacity-100  max-w-[500px]">
                <div class=" font-semibold">

                </div>

            </div>
        </div>
    </div>
</div> --}}

@php
    $data['hasWebPush'] = hasWebPush();
@endphp

<div x-data x-id="['wp-title']">
    <template
        x-if="$store.dashboard.data.activeModal && $store.dashboard.data.activeModal.modalPresentation === 'dialog'">
        <div x-cloak>
            <div class="fixed inset-0 z-50 bg-black/60"></div>

            <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div class="w-full max-w-lg rounded-xl bg-white shadow-2xl ring-1 ring-black/10" role="dialog"
                    aria-modal="true" @click.stop>
                    <div class="border-b border-slate-200 px-5 py-4">
                        <h2 class="text-base font-semibold text-slate-950">Attention</h2>
                    </div>

                    <div class="px-5 py-4 text-sm leading-6 text-slate-700"
                        x-html="$store.dashboard.data.activeModal.modalText"></div>

                    <div class="flex flex-col gap-2 border-t border-slate-200 px-5 py-4 sm:flex-row sm:justify-end">
                        <template x-for="button in ($store.dashboard.data.activeModal.buttons || [])"
                            :key="button.label">
                            <a :href="button.url" x-text="button.label"
                                :class="button.style === 'primary'
                                    ?
                                    'inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-400' :
                                    'inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-300'">
                            </a>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </template>

    <template
        x-if="$store.dashboard.data.activeModal && $store.dashboard.data.activeModal.modalPresentation !== 'dialog'">
        <div class="mb-6 rounded-xl border p-4 shadow-sm"
            :style="`
                                                                --tw-shadow-color: ${$store.dashboard.data.activeModal.colors.border};
                                                                --tw-shadow: var(--tw-shadow-colored);
                                                                border-color: ${$store.dashboard.data.activeModal.colors.border};
                                                                color: ${$store.dashboard.data.activeModal.colors.text};
                                                                background: ${$store.dashboard.data.activeModal.colors.background};
                                                            `">
            <div class="text-sm leading-6 space-y-2" x-html="$store.dashboard.data.activeModal.modalText"></div>
        </div>
    </template>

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

    @if (!$data['hasWebPush'])
        {{-- Web Push Modal --}}
        <div x-show="$store.dashboard.webPushModal" x-cloak x-transition.opacity
            @keydown.window.escape="$store.dashboard.webPushModal=false">
            {{-- Backdrop --}}
            <div class="fixed inset-0 bg-black/50 z-50" @click="$store.dashboard.webPushModal=false"></div>

            {{-- Dialog container (centers the panel) --}}
            <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
                {{-- Panel --}}
                <div class="w-full max-w-md rounded-2xl bg-white shadow-xl ring-1 ring-black/5" role="dialog"
                    :aria-labelledby="$id('wp-title')" aria-modal="true" @click.stop x-init="$watch('$store.dashboard.webPushModal', v => v && $nextTick(() => $refs.enableBtn?.focus()))">
                    <div class="px-5 pt-5 pb-4">
                        <h2 class="text-base font-semibold text-gray-900" :id="$id('wp-title')">
                            Enable Notifications
                        </h2>
                        <p class="mt-1 text-sm text-gray-600">
                            Stay in the loop get instant updates, offers, and important news right in your browser.
                            <span class="font-medium text-gray-900">Enable notifications</span> to never miss a thing.
                        </p>
                    </div>

                    <div class="flex items-center justify-end gap-2 border-t border-gray-200 px-5 py-3">
                        <button type="button"
                            class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50"
                            x-on:click="$store.dashboard.webPushModal=false">
                            Not now
                        </button>

                        <button type="button" x-ref="enableBtn"
                            class="inline-flex items-center rounded-lg border border-cyan-500/40 bg-cyan-50 px-3 py-1.5 text-sm font-semibold text-cyan-700 hover:bg-cyan-100"
                            @click="$store.dashboard.webPushModal=false; subscribeUser()">
                            Enable
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>


{{--
<div x-data>
    <template x-if="$store.dashboard.data.activeModal">

        <div class="    p-4 border  mb-5 font-serif"
            :style="`border-bottom: 2px solid; border-top: 2px solid;
                            border-color: ${$store.dashboard.data.activeModal.colors.border} ; color: ${$store.dashboard.data.activeModal.colors.text}; background:${$store.dashboard.data.activeModal.colors.background}`">
            <pre style="white-space: pre-wrap; word-wrap: break-word; "
                class="    font-serif "><div x-html="$store.dashboard.data.activeModal.modalText"></div></pre>
        </div>
    </template>
</div> --}}
