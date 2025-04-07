{{-- <div x-data>

    <div x-show="$store.dashboard.dashboardModal" x-transition>
        <div class=" min-h-screen w-full bg-gray-950 opacity-60 z-50 fixed">
        </div>
        <div class=" justify-between items-center    flex text-white  mx-auto p-4 rounded-md fixed h-screen w-full z-50">
            <div class=" tab-content  bg-gray-600 rounded-md  mx-auto w-full p-4 space-y-4 opacity-100  max-w-[500px]">
                <div class=" font-semibold">

                </div>

            </div>
        </div>
    </div>
</div> --}}



<div x-data>
    <template x-if="$store.dashboard.data.activeModal">
        <div class="p-4 border  mb-5 font-serif   shadow-lg "
            :style="`border-bottom: 2px solid; border-top: 2px solid;
                                                                                                              --tw-shadow-color: ${$store.dashboard.data.activeModal.colors.border};
                                                                                                    --tw-shadow: var(--tw-shadow-colored);
            
                                                                                                            border-color: ${$store.dashboard.data.activeModal.colors.border} ; color: ${$store.dashboard.data.activeModal.colors.text}; background:${$store.dashboard.data.activeModal.colors.background}`">
            <pre style="white-space: pre-wrap; word-wrap: break-word; " class="    font-serif "><div x-html="$store.dashboard.data.activeModal.modalText"></div></pre>
        </div>
    </template>
</div>




{{--
<div x-data>
    <template x-if="$store.dashboard.data.activeModal">

        <div class="    p-4 border  mb-5 font-serif"
            :style="`border-bottom: 2px solid; border-top: 2px solid;
                            border-color: ${$store.dashboard.data.activeModal.colors.border} ; color: ${$store.dashboard.data.activeModal.colors.text}; background:${$store.dashboard.data.activeModal.colors.background}`">
            <pre style="white-space: pre-wrap; word-wrap: break-word; " class="    font-serif "><div x-html="$store.dashboard.data.activeModal.modalText"></div></pre>
        </div>
    </template>
</div> --}}
