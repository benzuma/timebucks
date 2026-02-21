@php
    /**  Expected shape:
     *  $data = [
     *      'categories' => Illuminate\Support\Collection[
     *          (object) ['name' => string, 'description' => ?string, 'videos' => Collection[
     *              (object) ['id', 'title', 'author'?, 'image'?, 'code'?, 'duration_hms'?, 'views'?]
     *          ]]
     *      ]
     *  ]
     */
    $categories = collect($data['categories'] ?? []);
@endphp

{{-- Alpine store: define once per page to avoid re-initializing --}}
<script>
    window.__watchLaterInit = window.__watchLaterInit || false;
    document.addEventListener('alpine:init', () => {
        if (!window.__watchLaterInit) {
            Alpine.store('watchLater', {
                set: new Set(JSON.parse(localStorage.getItem('watchLater') || '[]')),
                has(id) {
                    return this.set.has(String(id))
                },
                toggle(id) {
                    id = String(id);
                    this.set.has(id) ? this.set.delete(id) : this.set.add(id);
                    localStorage.setItem('watchLater', JSON.stringify([...this.set]));
                }
            });
            window.__watchLaterInit = true;
        }

        Alpine.data('videoCard', (id) => ({
            id,
            menu: false,
            get saved() {
                return Alpine.store('watchLater').has(this.id)
            },
            toggleSaved() {
                Alpine.store('watchLater').toggle(this.id)
            }
        }));
    });
</script>

<section class="mx-auto max-w-7xl px-3 sm:px-4 py-10 space-y-12">
    @forelse ($categories as $category)
        @php
            /** @var \Illuminate\Database\Eloquent\Collection $videos */
            $videos = collect($category->videos ?? []);
        @endphp

        @continue($videos->isEmpty())

        <div>
            {{-- Header (no “view all” link) --}}
            <div class="mb-5">
                <div class="flex items-end justify-between">
                    <h2 class="text-xl font-bold tracking-tight text-gray-900">
                        {{ $category->name }}
                    </h2>
                    <span class="text-xs text-gray-500">
                        {{ $videos->count() }} {{ \Illuminate\Support\Str::plural('video', $videos->count()) }}
                    </span>
                </div>

                @if (!empty($category->description))
                    <p class="mt-1 max-w-3xl text-sm leading-6 text-gray-600">
                        {{ $category->description }}
                    </p>
                @endif
            </div>

            {{-- Grid --}}
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($videos as $v)
                    @php
                        // Thumbnail fallback: accessor $v->image first, else YouTube, else placeholder
                        $thumb =
                            $v->image ??
                            (isset($v->code)
                                ? "https://i.ytimg.com/vi/{$v->code}/hqdefault.jpg"
                                : asset('placeholder-video.jpg'));

                        // TODO: Replace with your actual player route, e.g. route('videos.show', $v->id)
                        $watchRoute = route('watch-video', ['id' => $v->code]);
                    @endphp

                    <article x-data="videoCard('{{ $v->id }}')"
                        class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg">
                        {{-- Clickable card (thumb + meta). Keep buttons separate so they’re clickable. --}}
                        <a href="{{ $watchRoute }}"
                            class="block focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-400/60 rounded-2xl">
                            <div class="relative">
                                {{-- Aspect box to prevent layout shift --}}
                                <div class="aspect-video bg-gray-100"></div>

                                {{-- Non-flicker image: fade in via onload; never hide with Alpine --}}
                                <img src="{{ $thumb }}" alt="{{ $v->title ?? 'Video' }}" loading="lazy"
                                    class="absolute inset-0 h-full w-full object-cover opacity-0 transition-opacity duration-300"
                                    onload="this.style.opacity=1"
                                    onerror="this.style.display='none'; this.previousElementSibling.classList.add('bg-gray-200')">

                                {{-- Top/Bottom overlays for contrast --}}
                                <div
                                    class="pointer-events-none absolute inset-x-0 top-0 h-20 bg-gradient-to-b from-black/25 to-transparent">
                                </div>
                                <div
                                    class="pointer-events-none absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-black/40 to-transparent">
                                </div>

                                {{-- Hover play indicator (desktop) --}}
                                <div
                                    class="pointer-events-none absolute inset-0 hidden items-center justify-center md:flex">
                                    <div
                                        class="scale-90 opacity-0 transition duration-150 group-hover:scale-100 group-hover:opacity-100">
                                        <div
                                            class="flex h-12 w-12 items-center justify-center rounded-full bg-black/70 ring-1 ring-white/20 backdrop-blur-sm">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white"
                                                viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M8 5.14v14l11-7-11-7z" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>

                                {{-- Duration badge --}}
                                @if (!empty($v->duration_hms))
                                    <span
                                        class="absolute bottom-2 right-2 rounded bg-black/80 px-1.5 py-0.5 text-[10px] font-semibold text-white">
                                        {{ $v->duration_hms }}
                                    </span>
                                @endif
                            </div>

                            <div class="p-3">
                                <h3 class="line-clamp-2 text-sm font-semibold text-gray-900 group-hover:text-gray-700">
                                    {{ \Illuminate\Support\Str::limit($v->title ?? 'Untitled', 100) }}
                                </h3>

                                <div class="mt-1 flex items-center gap-2 text-xs text-gray-500">
                                    @if (!empty($v->author))
                                        <span class="truncate">{{ $v->author }}</span>
                                        <span class="h-1 w-1 rounded-full bg-gray-300"></span>
                                    @endif
                                    @if (isset($v->views))
                                        <span>{{ number_format($v->views) }} views</span>
                                    @endif
                                </div>
                            </div>
                        </a>

                        {{-- Actions (outside the link) --}}
                        <div class="flex items-center justify-between px-3 pb-3">
                            <button type="button" @click.stop.prevent="toggleSaved()"
                                :class="saved ? 'bg-emerald-50 text-emerald-700 ring-emerald-200' :
                                    'bg-gray-50 text-gray-700 ring-gray-200'"
                                class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-xs font-medium ring-1 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5"
                                    :class="saved ? 'fill-current' : 'fill-transparent stroke-current'"
                                    viewBox="0 0 24 24" stroke-width="1.6">
                                    <path d="M6 2h12a2 2 0 0 1 2 2v18l-8-4-8 4V4a2 2 0 0 1 2-2z" />
                                </svg>
                                <span x-text="saved ? 'Saved' : 'Watch later'"></span>
                            </button>

                            <div class="relative" @keydown.escape.window="menu=false">
                                <button type="button" @click.stop="menu = !menu"
                                    class="rounded-lg p-1.5 text-gray-500 hover:bg-gray-100 hover:text-gray-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-400/60">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                        fill="currentColor">
                                        <circle cx="5" cy="12" r="2" />
                                        <circle cx="12" cy="12" r="2" />
                                        <circle cx="19" cy="12" r="2" />
                                    </svg>
                                </button>

                                <div x-show="menu" x-transition @click.outside="menu=false" x-cloak
                                    class="absolute right-0 z-10 mt-2 w-44 overflow-hidden rounded-xl border border-gray-200 bg-white p-1 text-sm shadow-lg">
                                    <a href="{{ $watchRoute }}"
                                        class="flex items-center gap-2 rounded-lg px-2.5 py-2 text-gray-700 hover:bg-gray-50">
                                        ▶️ <span>Play now</span>
                                    </a>
                                    <button type="button" @click.stop="toggleSaved(); menu=false"
                                        class="flex w-full items-center gap-2 rounded-lg px-2.5 py-2 text-left text-gray-700 hover:bg-gray-50">
                                        ⭐ <span>Save to list</span>
                                    </button>
                                    <a href="{{ route('home') }}"
                                        class="flex items-center gap-2 rounded-lg px-2.5 py-2 text-gray-700 hover:bg-gray-50">
                                        ↗️ <span>Share</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- Optional earn chip --}}
                        @if ($v->duration)
                            <div
                                class="pointer-events-none absolute left-2 top-2 hidden rounded-full bg-white/90 px-2 py-0.5 text-[10px] font-semibold text-emerald-700 ring-1 ring-emerald-200 md:block">
                                Earn ${{ number_format(($v->duration * 0.75) / 60, 2) }}
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    @empty
        <div class="rounded-2xl border border-gray-200 bg-white p-8 text-center text-sm text-gray-600">
            No categories found.
        </div>
    @endforelse
</section>
