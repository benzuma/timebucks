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


<div x-data>
    <template x-if="$store.dashboard.data.activeModal">
        <div class="p-4 border  mb-5 font-serif   shadow-lg "
            :style="`border-bottom: 2px solid; border-top: 2px solid; --tw-shadow-color: ${$store.dashboard.data.activeModal.colors.border}; --tw-shadow: var(--tw-shadow-colored); border-color: ${$store.dashboard.data.activeModal.colors.border} ; color: ${$store.dashboard.data.activeModal.colors.text}; background:${$store.dashboard.data.activeModal.colors.background}`">
            <pre style="white-space: pre-wrap; word-wrap: break-word; " class="    font-serif "><div x-html="$store.dashboard.data.activeModal.modalText"></div></pre>
        </div>
    </template>

    @if (!$data['hasWebPush'])
        <template x-if="true">
            <div x-show="$store.dashboard.webPushModal" x-cloak x-transition>
                <div
                    class=" min-h-screen w-full bg-gradient-to-l  from-[#202020]  via-gray-700 to-[#3329a8] opacity-60 z-50 top-0 fixed">
                </div>
                <div class="   flex text-white  mx-auto p-4 rounded-md fixed h-screen w-full z-50">
                    <div
                        class="   bg-gradient-to-r  from-[#202020]  via-gray-700 to-[#3329a8] border border-cyan-600  shadow-inner shadow-cyan-600 rounded-md h-fit   mx-auto w-full p-4 space-y-4 opacity-100  max-w-[500px]">
                        <div>
                            <div class="font-semibold"> Enable Notifications</div>
                            <div class=" text-sm pt-2">Stay in the loop! Get instant updates, offers, and important news
                                right in
                                your browser.
                                <b>
                                    Enable
                                </b>
                                notifications to never miss a thing.
                            </div>
                        </div>
                        <div class="inline-flex  gap-x-2 justify-end w-full">
                            <button
                                class="    border border-red-600 basic-border  shadow-inner shadow-red-600  px-1 text-red-600  rounded-sm"
                                x-on:click="$store.dashboard.webPushModal=false">
                                <span class="text-whie">
                                    CANCEL
                                </span>
                            </button>
                            <button
                                class="  border border-cyan-600 basic-border  shadow-inner shadow-cyan-600  px-4 text-cyan-600  rounded-sm"
                                @click="$store.dashboard.webPushModal=false;subscribeUser()">
                                <span class=" text-cyan-600">
                                    ENABLE
                                </span></button>
                        </div>
                    </div>
                </div>
            </div>
        </template>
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
