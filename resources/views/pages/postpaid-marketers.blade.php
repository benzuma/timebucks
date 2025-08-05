@component('layouts.app')
    <main x-data="{ showConfirmation: false }" class="mx-auto max-w-3xl px-4 py-10">
        {{-- Header --}}
        <header class="mb-6">
            <p class="text-sm font-medium text-gray-500">
                Borrow marketing services with
                <span class="font-semibold text-gray-900">{{ $data['plan']->name }}</span>
                and withdraw your earnings.
            </p>
            <h1 class="mt-1 text-2xl font-bold text-gray-900">Postpaid Service</h1>
        </header>

        {{-- Intro / Explainer --}}
        <section class="mb-6 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
            <div class="space-y-3 text-sm leading-relaxed">
                <p>
                    Need help promoting your referral link
                    <a href="{{ auth()->user()->referral->link }}"
                        class="font-medium text-indigo-600 hover:text-indigo-500 break-all">
                        {{ auth()->user()->referral->link }}
                    </a>
                    but short on funds? Hire <strong>{{ $data['plan']->name }}</strong> now and pay later after your
                    invites are successfully added to your account.
                </p>
                <p>
                    The entire job will be completed within <strong>48 hours</strong>. To verify your invites, simply
                    visit the
                    <span class="font-medium">Friends</span> page. Once the invites start engaging with content, you'll
                    meet the requirements for withdrawal.
                </p>
                <p>
                    By proceeding with this service, you agree to pay
                    <strong>${{ number_format($data['plan']->postpaid_amount) }} USD</strong>
                    after receiving your invites and withdrawing successfully. It's a quick and effective way to grow
                    your account and unlock more opportunities!
                </p>
            </div>
        </section>

        {{-- Plan specs + CTA --}}
        <section class="mb-8 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
            <h2 class="mb-4 text-sm font-semibold uppercase tracking-wide text-gray-700">
                What’s Included in {{ $data['plan']->name }}
            </h2>

            <ul class="space-y-3">
                @foreach (explode(',', $data['plan']->specs) as $key => $item)
                    <li class="flex items-start gap-3">
                        <div
                            class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-pink-600 text-sm font-semibold text-white">
                            {{ $key + 1 }}
                        </div>
                        <p class="pt-0.5 text-sm text-gray-800">{{ trim($item) }}</p>
                    </li>
                @endforeach
            </ul>

            <div
                class="mt-4 inline-flex items-center gap-2 rounded-full bg-pink-50 px-3 py-1 text-xs font-semibold text-pink-700 ring-1 ring-inset ring-pink-200">
                VERIFIED
            </div>

            <div class="mt-6">
                <button type="button" @click="showConfirmation = true"
                    class="inline-flex items-center rounded-lg bg-pink-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-pink-500 focus:outline-none focus:ring-2 focus:ring-pink-400/60">
                    Hire {{ strtoupper($data['plan']->name) }} — Pay
                    ${{ number_format($data['plan']->postpaid_amount) }} Later
                </button>
            </div>

            {{-- Confirmation Panel --}}
            <form action="{{ route('submit-postpaid-marketer') }}" method="post" class="mt-4">
                @csrf
                <input type="hidden" name="id" value="{{ $data['plan']->id }}">

                <div x-show="showConfirmation" x-transition class="rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                    <h3 class="text-sm font-semibold text-emerald-900">Confirm Your Request</h3>
                    <p class="mt-2 text-sm text-emerald-900/90">
                        Are you sure you want to hire a marketer and pay
                        <strong>${{ number_format($data['plan']->postpaid_amount) }} USD</strong> later
                        — after you have submitted your withdrawal but before it is successfully processed?
                    </p>
                    <p class="mt-2 text-sm text-emerald-900/90">
                        <strong>Note:</strong> Once you proceed with this service, it cannot be canceled.
                    </p>

                    <div class="mt-3 flex items-center justify-end gap-2">
                        <button type="button" @click="showConfirmation = false"
                            class="rounded-lg bg-red-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-red-500 focus:outline-none focus:ring-2 focus:ring-red-400/60">
                            Cancel
                        </button>
                        <button type="submit"
                            class="rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-400/60">
                            Proceed
                        </button>
                    </div>
                </div>
            </form>

            {{-- Flash messages --}}
            @if (session('success'))
                <div
                    class="mt-4 flex items-start gap-3 rounded-lg border border-blue-200 bg-blue-50 p-3 text-sm text-blue-800">
                    <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-4 w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12l2 2 4-4M12 22C6.48 22 2 17.52 2 12S6.48 2 12 2s10 4.48 10 10-4.48 10-10 10z" />
                    </svg>
                    <p>
                        You have successfully hired a marketer for a fee of
                        <strong>${{ number_format($data['plan']->postpaid_amount) }} USD</strong>. The task will be
                        completed within
                        <strong>48 hours</strong>. Monitor your referral section to confirm completion. After your
                        withdrawal, please make the
                        <strong>${{ number_format($data['plan']->postpaid_amount) }} USD</strong> payment.
                    </p>
                </div>
            @endif

            @if (session('failed'))
                <div
                    class="mt-4 flex items-start gap-3 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-800">
                    <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-4 w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v4m0 4h.01M12 22C6.48 22 2 17.52 2 12S6.48 2 12 2s10 4.48 10 10-4.48 10-10 10z" />
                    </svg>
                    <p>Failed — you already have a pending marketing request. Please wait for it to be processed.</p>
                </div>
            @endif

            @if (session('hasReferrals'))
                <div
                    class="mt-4 flex items-start gap-3 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-800">
                    <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-4 w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v4m0 4h.01M12 22C6.48 22 2 17.52 2 12S6.48 2 12 2s10 4.48 10 10-4.48 10-10 10z" />
                    </svg>
                    <p>Failed — you already have a pending marketing request. Please wait for it to be processed.</p>
                </div>
            @endif
        </section>

        {{-- Share link --}}
        <section class="mb-8 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
            <h2 class="text-sm font-semibold text-gray-900">Share Your Unique Link</h2>
            <div
                class="mt-3 flex items-center justify-between gap-2 rounded-lg border border-gray-300 bg-gray-50 px-3 py-2">
                <div class="min-w-0 break-all text-sm text-gray-700">
                    {{ auth()->user()->referral->link }}
                </div>
                <button type="button"
                    class="shrink-0 rounded-md bg-gray-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    onclick="navigator.clipboard.writeText(`{{ auth()->user()->referral->link }}`)"
                    aria-label="Copy referral link">
                    Copy
                </button>
            </div>
        </section>

        {{-- Testimonials --}}

        <section class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
            <h2 class="mb-3 text-sm font-semibold text-gray-900">Testimonials</h2>

            <div x-data="commentSection" class="space-y-5">
                <!-- Header -->
                <div class="flex items-center justify-between">
                    <p class="text-sm text-gray-600">
                        <span x-text="totalCount"></span> Comments
                    </p>
                </div>

                <!-- Composer -->
                <div class="flex gap-3">
                    <img src="https://ui-avatars.com/api/?bold=true&name={{ urlencode(auth()->user()->name) }}&background=E5E7EB&color=111827"
                        alt="Your avatar" class="h-10 w-10 rounded-full ring-1 ring-gray-200" />
                    <div class="flex-1">
                        <label for="newComment" class="sr-only">Add a comment</label>
                        <textarea id="newComment" x-model="commentData.content" @keydown.enter.prevent="submitIfEnter($event)"
                            @keydown.shift.enter.stop x-ref="composer" :disabled="processing" rows="2"
                            placeholder="Share your experience… (Shift+Enter for a new line)"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 placeholder:text-gray-400 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200 disabled:opacity-60"></textarea>

                        <div class="mt-2 flex items-center justify-between">
                            <span class="text-xs text-gray-500" x-text="`${charsLeft} characters left`"></span>

                            <button type="button" @click="pushComment()"
                                :disabled="processing || !commentData.content.trim().length"
                                class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white shadow-sm transition hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-400 disabled:cursor-not-allowed disabled:opacity-60">
                                <svg x-show="processing" class="-ml-0.5 mr-1 h-4 w-4 animate-spin" viewBox="0 0 24 24"
                                    fill="none">
                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                        stroke="currentColor" stroke-width="4" />
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8v2.5A5.5 5.5 0 006.5 12H4z" />
                                </svg>
                                Post
                            </button>
                        </div>

                        <p x-show="error" x-text="error" class="mt-2 text-xs font-medium text-red-600"></p>
                    </div>
                </div>

                <!-- Empty state -->
                <div x-show="!comments.length && !allComments.length"
                    class="rounded-lg border border-dashed border-gray-300 p-6 text-center">
                    <p class="text-sm text-gray-600">No comments yet. Be the first to share your experience.</p>
                </div>

                <!-- List -->
                <ul class="space-y-4">
                    <template x-for="(comment, idx) in comments" :key="idx">
                        <li class="flex gap-3">
                            <div
                                class="h-9 w-9 rounded-full bg-gray-100 ring-1 ring-gray-200 flex items-center justify-center text-[11px] font-semibold text-gray-700">
                                <span x-text="initials(comment.name)"></span>
                            </div>
                            <div class="flex-1">
                                <div class="flex flex-wrap items-center gap-x-2">
                                    <span class="text-sm font-semibold text-gray-900" x-text="comment.name"></span>
                                    <span class="text-xs text-gray-500" x-text="comment.date"></span>
                                </div>
                                <p class="mt-1 whitespace-pre-wrap text-sm text-gray-800" x-text="comment.content">
                                </p>
                            </div>
                        </li>
                    </template>
                </ul>

                <!-- Controls -->
                <div class="flex items-center justify-end gap-2">
                    <button x-show="canLoadMore" @click="showMore()"
                        class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700 hover:bg-gray-200">
                        Load more
                    </button>
                    <button x-show="canCondense" @click="showLess()"
                        class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700 hover:bg-gray-200">
                        Collapse
                    </button>
                </div>
            </div>
        </section>

        {{-- Alpine logic (plan-based, light theme) --}}
        <script>
            document.addEventListener('alpine:init', () => {
                Alpine.data('commentSection', function() {
                    return {
                        // config
                        pageSize: 6,
                        maxChars: 500,

                        // state
                        processing: false,
                        error: '',
                        comments: [],
                        allComments: [],
                        commentData: {
                            plan: "{{ $data['plan']->id }}", // <-- plan-based payload
                            content: ''
                        },

                        // derived
                        get totalCount() {
                            return this.comments.length + this.allComments.length;
                        },
                        get canLoadMore() {
                            return this.allComments.length > 0;
                        },
                        get canCondense() {
                            return this.comments.length > this.pageSize;
                        },
                        get charsLeft() {
                            const len = (this.commentData.content || '').length;
                            return Math.max(this.maxChars - len, 0);
                        },

                        // helpers
                        initials(name = '') {
                            return name.trim().split(/\s+/).slice(0, 2).map(n => n[0]?.toUpperCase() || '')
                                .join('');
                        },

                        submitIfEnter(e) {
                            // Enter = submit; Shift+Enter = newline
                            if (!e.shiftKey) this.pushComment();
                        },

                        // lifecycle
                        init() {
                            const all = @js($data['comments'] ?? []);
                            this.comments = all.slice(0, this.pageSize);
                            this.allComments = all.slice(this.pageSize);

                            // soft limit typing
                            this.$watch('commentData.content', (v) => {
                                if (!v) return;
                                if (v.length > this.maxChars) {
                                    this.commentData.content = v.slice(0, this.maxChars);
                                }
                            });
                        },

                        // pagination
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

                        // submit
                        pushComment() {
                            const content = (this.commentData.content || '').trim();
                            if (!content) return;

                            this.processing = true;
                            this.error = '';

                            axios.post('/push-postpaid-referral-comment', this
                                    .commentData) // <-- endpoint for postpaid plan
                                .then((res) => {
                                    const list = Array.isArray(res.data) ? res.data : [];
                                    // keep the same number currently visible (or at least pageSize)
                                    const target = Math.max(this.comments.length, this.pageSize);
                                    this.comments = list.slice(0, target);
                                    this.allComments = list.slice(this.comments.length);
                                    this.commentData.content = '';
                                    // refocus composer
                                    this.$nextTick(() => this.$refs.composer?.focus());
                                })
                                .catch(() => {
                                    this.error = 'Unable to post your comment. Please try again.';
                                })
                                .finally(() => {
                                    this.processing = false;
                                });
                        },
                    };
                });
            });
        </script>

    </main>
@endcomponent
