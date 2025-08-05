@component('layouts.app')
    {{-- Promo Banner --}}
    <section x-data="{ show: true }" x-show="show" x-cloak class="bg-slate-900 text-slate-100">
        <div class="mx-auto max-w-7xl px-3 sm:px-4 py-2.5 flex items-center justify-between">
            <p class="text-sm"><strong>Earn $0.75</strong> for every minute you watch our content</p>
            <button @click="show=false" class="rounded p-1 hover:bg-white/10" aria-label="Close">✕</button>
        </div>
    </section>

    {{-- Hero --}}
    <section class="relative">
        {{-- Background video --}}
        <div class="absolute inset-0 overflow-hidden">
            <video class="h-full w-full object-cover" preload="auto" muted loop autoplay playsinline aria-hidden="true">
                <source src="https://c.pond5.com/stock_videos_thats_not_stocky_1ad6d5a2f6.mp4" type="video/mp4">
            </video>
            <div class="absolute inset-0 bg-gradient-to-b from-white via-white/80 to-white/40"></div>
        </div>

        <div class="relative mx-auto max-w-7xl px-3 sm:px-4 pt-14 pb-20">
            <div class="mx-auto max-w-3xl text-center">
                <h1 class="text-3xl sm:text-5xl font-bold tracking-tight text-gray-900">
                    Explore our paid content, widen our sponsor view capacity and network.
                </h1>
                <p class="mt-3 text-gray-700">
                    Discover authentic, high-quality content you can’t find anywhere else.
                </p>

                <form action="{{ route('search-results') }}"
                    class="mx-auto mt-6 flex max-w-2xl overflow-hidden rounded-2xl border border-gray-300 bg-white shadow-sm focus-within:ring-2 focus-within:ring-cyan-500">
                    <label for="welcome-search" class="sr-only">Search your favourite</label>
                    <input id="welcome-search" name="search" type="search" placeholder="Search my favourite"
                        class="w-full px-4 py-3 text-sm outline-none" />
                    <button
                        class="inline-flex items-center justify-center bg-gray-900 px-4 py-3 text-sm font-semibold text-white hover:bg-gray-800">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m21 21-4.35-4.35M11 19a8 8 0 1 1 0-16 8 8 0 0 1 0 16z" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>

        {{-- Decorative arc (subtle) --}}
        <div class="pointer-events-none select-none">
            <div class="h-12 w-full rounded-t-[100%] bg-gradient-to-r from-slate-900/60 via-indigo-700/50 to-indigo-600/60">
            </div>
        </div>
    </section>

    {{-- Video Groups --}}
    @include('components.video-groups', ['data' => $data])
@endcomponent
