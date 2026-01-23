@component('layouts.app')
    <div class=" w-full bg-gray-50 px-4 py-10 text-gray-900 lg:px-10" x-data="watchPage" x-init="startPlayer();
    submitWatchTime();
    $watch('formTime', () => { if (formTime === 300) submitWatchTime() })">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-8 md:grid-cols-12">

            <!-- ========== Player ========== -->
            <section class="md:col-span-8">
                <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                    <!-- Make the aspect box the parent, and put #player as an absolute child -->
                    <div class="relative w-full  h-[280px]">
                        <div id="player" class="w-full h-[280px]"></div>

                        <!-- Pause overlay (only after user started) -->
                        <div x-show="hasStarted && uiStatus === 'paused'" x-transition.opacity
                            class="absolute inset-0 grid place-items-center bg-black/50" @click="resume()">
                            <div class="text-center space-y-3">
                                <button type="button" @click.stop="resume()"
                                    class="inline-flex items-center gap-2 rounded-full bg-white/90 px-4 py-2 text-sm font-semibold text-gray-900 shadow">
                                    <!-- play icon -->
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24"
                                        fill="currentColor">
                                        <path d="M8 5v14l11-7z" />
                                    </svg>
                                    Continue
                                </button>
                                <p class="text-white/90 text-xs">Click anywhere to resume</p>
                            </div>
                        </div>
                    </div>

                </div>
            </section>



            <style>
                /* Force the YouTube iframe to fill the responsive box */
                #player,
                #player iframe {
                    width: 100% !important;
                    height: 100% !important;
                    display: block;
                }
            </style>

            <!-- ========== Sidebar ========== -->
            <aside class="md:col-span-4">
                <div class="md:sticky md:top-24 space-y-5">

                    <!-- Title / meta -->
                    <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm">
                        <h1 class="text-xl font-bold leading-tight">
                            {{ $data['video']->title }}
                        </h1>
                        <p class="mt-1 text-xs text-gray-500">
                            VIDEO ID: <span class="text-gray-700">{{ $data['video']->code }}</span>
                        </p>

                        <div class="mt-3 flex items-center justify-between">
                            <p class="text-sm text-gray-700">
                                Sponsored by:
                                <span class="font-medium text-blue-600">
                                    {{ $data['video']->author ?? 'Our Partner' }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <!-- Rate / earnings -->
                    <div class="rounded-2xl border border-blue-200 bg-blue-50 p-4 shadow-sm">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-xs uppercase tracking-wide text-blue-700/80">Earning rate</p>
                                <p class="text-sm font-medium">$0.75 per minute</p>
                            </div>
                            <div class="text-right">
                                <p class="text-xs uppercase tracking-wide text-blue-700/80">Watched</p>
                                <p class="font-mono text-sm" x-text="formattedTime || '00D 00H 00M 00S'"></p>
                            </div>
                        </div>

                        <div class="mt-3 rounded-lg bg-white p-3 ring-1 ring-blue-200">
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-700">Estimated earnings</span>
                                <span class="font-semibold" x-text="`$${(watchTime * 0.75 / 60).toFixed(2)}`"></span>
                            </div>
                            <template x-if="currency !== 'USD'">
                                <div class="mt-1 text-right text-xs text-gray-600">
                                    <span x-text="`≈ ${(watchTime * 0.75 * conversion / 60).toFixed(2)} ${currency}`">
                                    </span>
                                </div>
                            </template>
                        </div>

                        <div class="mt-4">
                            <a href="{{ route('withdraw') }}"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm ring-1 ring-blue-600/20 transition hover:bg-blue-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-400">
                                Cash out
                            </a>
                        </div>
                    </div>

                    <!-- “Quality” (visual only) -->
                    <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm">
                        <p class="mb-2 text-xs uppercase tracking-wide text-gray-500">Quality</p>
                        <fieldset class="space-y-2 text-sm">
                            <label class="flex items-center justify-between gap-3">
                                <span class="flex items-center gap-2">
                                    <input type="radio" name="resolution" class="h-4 w-4 text-blue-600" checked>
                                    <span>HD</span>
                                </span>
                                <span class="text-gray-500">1920 × 1080</span>
                            </label>
                            <label class="flex items-center justify-between gap-3">
                                <span class="flex items-center gap-2">
                                    <input type="radio" name="resolution" class="h-4 w-4 text-blue-600">
                                    <span>4K</span>
                                </span>
                                <span class="text-gray-500">3840 × 2160</span>
                            </label>
                        </fieldset>
                    </div>
                </div>
            </aside>
        </div>

        <!-- ========== Comments ========== -->
        <section x-data="commentSection" x-init="init()" class="mx-auto mt-10 max-w-7xl">
            <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm">
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-700">
                        Comments
                    </h2>
                    <span class="text-xs text-gray-500">{{ $data['comments']->count() }} total</span>
                </div>

                <!-- New comment -->
                <div class="mb-4">
                    <div class="flex items-start gap-3">
                        <img src="https://ui-avatars.com/api/?bold=true&name={{ str_replace(' ', '+', auth()->user()->name) }}&background=E5E7EB&color=111827"
                            class="h-10 w-10 rounded-full ring-1 ring-gray-200" alt="Your avatar">
                        <div class="flex-1">
                            <textarea x-model="commentData.content" @keydown.enter.prevent="submitIfEnter($event)" @keydown.enter.shift.stop
                                rows="2" placeholder="Write a public comment… (Enter to post, Shift+Enter for new line)"
                                class="w-full resize-none rounded-lg border border-gray-300 bg-white p-3 text-sm text-gray-900 placeholder-gray-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-200"></textarea>

                            <div class="mt-2 flex items-center justify-end gap-2">
                                <button @click="pushComment()" :disabled="processing || !commentData.content.trim()"
                                    class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white shadow-sm transition hover:bg-blue-500 disabled:cursor-not-allowed disabled:opacity-50">
                                    <svg x-show="processing" class="h-4 w-4 animate-spin" viewBox="0 0 24 24"
                                        fill="none">
                                        <circle class="opacity-25" cx="12" cy="12" r="10"
                                            stroke="currentColor" stroke-width="3"></circle>
                                        <path class="opacity-75" fill="currentColor"
                                            d="M4 12a8 8 0 0 1 8-8v3a5 5 0 0 0-5 5H4z"></path>
                                    </svg>
                                    <span>Comment</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- List -->
                <div class="max-h-96 space-y-3 overflow-y-auto pr-1">
                    <template x-for="(comment, index) in comments" :key="index">
                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-3">
                            <div class="mb-1 flex items-center gap-2">
                                <p class="text-sm font-semibold" x-text="comment.name"></p>
                                <span class="text-xs text-gray-500" x-text="comment.date"></span>
                            </div>
                            <p class="text-sm text-gray-700" x-text="comment.content"></p>
                        </div>
                    </template>
                </div>

                <!-- Controls -->
                <div class="mt-3 flex items-center justify-end gap-2">
                    <button x-show="canLoadMore" @click="showMore()"
                        class="rounded-full bg-white px-3 py-1 text-xs font-semibold text-gray-900 ring-1 ring-gray-300 hover:bg-gray-50">
                        Load more
                    </button>
                    <button x-show="canCondense" @click="showLess()"
                        class="rounded-full bg-white px-3 py-1 text-xs font-semibold text-gray-900 ring-1 ring-gray-300 hover:bg-gray-50">
                        Condense
                    </button>
                </div>
            </div>
        </section>

        <!-- ========== More videos ========== -->
        <div class="mx-auto max-w-7xl">
            @include('components.video-groups', ['data' => $data])
        </div>
    </div>

    <!-- Keep your original player library and logic -->
    <script src="https://cdn.jsdelivr.net/npm/youtube-player@5.6.0/dist/index.min.js"></script>

    <script>
        document.addEventListener('alpine:init', () => {
            // ===== Comments (light UI, same endpoints) =====
            Alpine.data('commentSection', function() {
                return {
                    processing: false,
                    pageSize: 6,
                    comments: [],
                    allComments: [],
                    commentData: {
                        video: "{{ request()->id }}",
                        content: ''
                    },

                    get canLoadMore() {
                        return this.allComments.length > 0
                    },
                    get canCondense() {
                        return this.comments.length > this.pageSize
                    },

                    init() {
                        const all = @js($data['comments'] ?? []);
                        this.comments = all.slice(0, this.pageSize);
                        this.allComments = all.slice(this.pageSize);
                    },

                    showMore() {
                        this.comments.push(...this.allComments.slice(0, this.pageSize));
                        this.allComments = this.allComments.slice(this.pageSize);
                    },

                    showLess() {
                        if (this.comments.length <= this.pageSize) return;
                        const keep = this.comments.slice(0, this.pageSize);
                        this.allComments = this.comments.slice(this.pageSize).concat(this.allComments);
                        this.comments = keep;
                    },

                    submitIfEnter(e) {
                        // Enter to submit, Shift+Enter for newline
                        if (!e.shiftKey) this.pushComment();
                    },

                    pushComment() {
                        const content = (this.commentData.content || '').trim();
                        if (!content) return;

                        this.processing = true;
                        axios.post('/push-comment', this.commentData)
                            .then((res) => {
                                const list = res.data || [];
                                this.comments = list.slice(0, Math.max(this.comments.length, this
                                    .pageSize));
                                this.allComments = list.slice(this.comments.length);
                                this.commentData.content = '';
                            })
                            .finally(() => this.processing = false);
                    }
                }
            });

            // ===== Watch page (keep your original player logic) =====
            Alpine.data('watchPage', function() {
                return {
                    states: {
                        '-1': 'unstarted',
                        0: 'ended',
                        1: 'playing',
                        2: 'paused',
                        3: 'buffering',
                        5: 'video cued'
                    },

                    // --- NEW flags/UI state ---
                    hasStarted: false, // becomes true on first 'playing'
                    uiStatus: null, // null | 'playing' | 'paused' | 'ended'
                    nextUrl: @js($data['nextUrl'] ?? null), // pass a full URL for the next video in $data['nextUrl']

                    formattedTime: null,
                    watchTime: @js($data['watchTime']),
                    currency: @js(userCurrency()),
                    conversion: @js(userConversionRate()),
                    formTime: this.$persist(0),
                    interval: null,
                    isReady: false, // optional, useful to guard calls

                    submitWatchTime() {
                        const time = this.formTime;
                        this.formTime = 0;
                        axios.post('/watch-time', {
                            time,
                            videoId: "{{ request()->id }}"
                        });
                    },
                    resume() {
                        if (!this.player) return;
                        // user-initiated clicks are allowed to play on all browsers
                        this.player.playVideo()
                            .catch(() => {
                                /* ignore autoplay errors; user click should pass */
                            });
                    },
                    pause() {
                        if (!this.player) return;
                        this.player.pauseVideo();
                    },
                    togglePlay() {
                        if (this.uiStatus === 'playing') this.pause();
                        else this.resume();
                    },


                    startTimer() {
                        this.watchTime += 1;
                        this.formTime += 1;

                        let total = this.watchTime;
                        const days = Math.floor(total / 86400);
                        total %= 86400;
                        const hours = Math.floor(total / 3600);
                        total %= 3600;
                        const minutes = Math.floor(total / 60);
                        const seconds = total % 60;

                        const pad = (n) => String(n).padStart(2, '0');
                        this.formattedTime =
                            `${pad(days)}D ${pad(hours)}H ${pad(minutes)}M ${pad(seconds)}S`;

                        this.interval = setTimeout(() => this.startTimer(), 1000);
                    },

                    stopTimer() {
                        if (this.interval) {
                            clearTimeout(this.interval);
                            this.interval = null;
                        }
                    },

                    // Only show PAUSED after playback actually started.
                    isPausedOverlay: false, // <— define it

                    handleStates(state) {
                        const name = this.states[state];

                        if (name === 'playing') {
                            this.hasStarted = true;
                            this.uiStatus = 'playing';
                            this.isPausedOverlay = false; // <— hide on play
                            if (!this.interval) this.startTimer();
                            return;
                        }

                        if (name === 'paused') {
                            if (!this.hasStarted) {
                                this.uiStatus = null;
                                this.isPausedOverlay = false; // ignore pre-playback "pauses"
                                return;
                            }
                            this.uiStatus = 'paused';
                            this.isPausedOverlay = true; // <— show on pause
                            this.stopTimer();
                            return;
                        }

                        if (name === 'ended') {
                            this.uiStatus = 'ended';
                            this.isPausedOverlay = false; // <— clear on end
                            this.submitWatchTime();
                            this.stopTimer();
                            if (this.nextUrl) setTimeout(() => (window.location.href = this.nextUrl), 600);
                            return;
                        }

                        // unstarted / cued / buffering
                        this.uiStatus = null;
                        this.isPausedOverlay = false;
                    },

                    // === keep your original player flow ===
                    player: YouTubePlayer('player'),
                    startPlayer() {
                        this.player.loadVideoById('{{ request()->id }}');

                        // mark ready (optional)
                        this.player.on('ready', () => {
                            this.isReady = true;
                        });

                        this.player.on('stateChange', (event) => {
                            this.handleStates(event.data);
                        });

                        // OPTIONAL: keyboard shortcuts (Space or "k")
                        window.addEventListener('keydown', (e) => {
                            if (e.code === 'Space' || e.key === 'k') {
                                e.preventDefault();
                                this.togglePlay();
                            }
                        });
                    },
                }
            });

        });
    </script>
@endcomponent
