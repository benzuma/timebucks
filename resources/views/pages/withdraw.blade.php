@component('layouts.app')
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    <form action="{{ route('withdraw.submit') }}" method="post" x-data="withdrawForm()"
        class="min-h-screen bg-gray-50 pt-12 pb-16">
        @csrf

        <script>
            function withdrawForm() {
                return {
                    data: @js($data),
                    errors: @js($errors->getMessages()),
                    oldValues: @js(old()),
                    selectedPaymentMethodId: @json(old('method')) || null,
                    selectedPaymentMethod: {},
                    persistKey: 'withdraw_selected_method',
                    amountUsd: @json(old('amount')) || '',
                    amountLocal: @json(old('local_amount')) || '',
                    cryptoCoin: @json(old('crypto_coin')) || '',
                    walletAddress: @json(old('wallet_address')) || '',

                    iconSet: {
                        bank: `<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75Z"/></svg>`,
                        mobile: `<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 0 0 6 3.75v16.5a2.25 2.25 0 0 0 2.25 2.25h7.5A2.25 2.25 0 0 0 18 20.25V3.75a2.25 2.25 0 0 0-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3"/></svg>`,
                        wallet: `<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a2.25 2.25 0 0 0-2.25-2.25H15a3 3 0 1 1-6 0H5.25A2.25 2.25 0 0 0 3 12m18 0v6a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 9m18 0V6a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 6v3"/></svg>`,
                        coin: `<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z"/></svg>`,
                        card: `<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z"/></svg>`,
                    },

                    get methods() {
                        const src = this.data?.paymentMethods ?? [];
                        return Array.isArray(src) ? src : Object.values(src);
                    },

                    normalizeInputs(inputs) {
                        if (!inputs) return {};
                        if (typeof inputs === 'string') {
                            try {
                                inputs = JSON.parse(inputs || '{}');
                            } catch {
                                inputs = {};
                            }
                        }
                        if (Array.isArray(inputs)) {
                            const obj = {};
                            inputs.forEach(f => {
                                if (typeof f === 'string') obj[f] = 'text';
                                else if (f && typeof f === 'object') obj[f.label || f.name || 'Field'] = f.type ||
                                    'text';
                            });
                            return obj;
                        }
                        return inputs;
                    },
                    slugify(label) {
                        return String(label).toLowerCase().trim().replace(/[^a-z0-9]+/g, '_').replace(/^_+|_+$/g, '');
                    },
                    findMethod(id) {
                        return this.methods.find(m => String(m.id) === String(id));
                    },
                    firstAvailableId() {
                        return this.methods[0]?.id ?? null;
                    },
                    coinIcon(key) {
                        return (this.data?.cryptoIconBase || '') + key + '.svg';
                    },
                    normalizeName(name) {
                        return String(name || '').toLowerCase().replace(/[^a-z0-9]/g, '');
                    },
                    brandIcon(name) {
                        const map = this.data?.brandIcons || {};
                        const slug = map[this.normalizeName(name)];
                        return slug ? (this.data?.brandIconBase || 'https://cdn.simpleicons.org/') + slug : null;
                    },
                    initials(name) {
                        const parts = String(name || '').trim().split(/[\s/\-]+/).filter(Boolean);
                        if (!parts.length) return '?';
                        if (parts.length === 1) return parts[0].slice(0, 2).toUpperCase();
                        return (parts[0][0] + parts[1][0]).toUpperCase();
                    },
                    colorFor(name) {
                        const palette = ['#6366f1', '#0ea5e9', '#f59e0b', '#10b981', '#ef4444', '#8b5cf6',
                            '#ec4899', '#14b8a6', '#f97316', '#3b82f6'
                        ];
                        const s = String(name || '');
                        let h = 0;
                        for (let i = 0; i < s.length; i++) h = (h * 31 + s.charCodeAt(i)) % 99991;
                        return palette[h % palette.length];
                    },
                    flagById(id) {
                        const c = (this.data?.countries || []).find(x => String(x.id) === String(id));
                        return c ? c.flag : null;
                    },
                    // Brand logo -> country flag -> family icon -> monogram badge.
                    methodIcon(item) {
                        const family = String(item?.family || '').toLowerCase();
                        const brand = this.brandIcon(item?.name);
                        if (brand) return { type: 'img', src: brand, contain: true };
                        if (family === 'coin') return { type: 'img', src: this.coinIcon('btc'), contain: true };
                        if (family === 'card') return { type: 'img', src: (this.data?.brandIconBase || '') + 'mastercard', contain: true };
                        if (family === 'bank' || family === 'mobile') {
                            const ids = Array.isArray(item?.countries) ? item.countries : [];
                            const flag = (ids.length && this.flagById(ids[0])) || this.data?.country?.flag || null;
                            if (flag) return { type: 'img', src: flag, flag: true };
                            return { type: 'html', html: this.iconSet[family] || this.iconSet.wallet };
                        }
                        return { type: 'monogram', text: this.initials(item?.name), color: this.colorFor(item?.name) };
                    },
                    coinPattern(coin) {
                        if (!coin || !coin.pattern) return null;
                        try {
                            return new RegExp(coin.pattern);
                        } catch (e) {
                            return null;
                        }
                    },
                    // Wallet-address sensor: live validation against the selected coin.
                    get addressValid() {
                        const coin = this.selectedCoin;
                        const addr = (this.walletAddress || '').trim();
                        if (!coin || !addr) return null;
                        const re = this.coinPattern(coin);
                        return re ? re.test(addr) : null;
                    },
                    // Auto-detect the coin from a pasted address.
                    senseAddress() {
                        const addr = (this.walletAddress || '').trim();
                        if (addr.length < 10) return;
                        const match = this.coins.find(c => {
                            const re = this.coinPattern(c);
                            return re && re.test(addr);
                        });
                        if (match && match.symbol !== this.cryptoCoin) {
                            this.cryptoCoin = match.symbol;
                        }
                    },

                    // --- country / currency helpers ---
                    get countryCurrency() {
                        return (this.data?.countryCurrency || 'USD').toUpperCase();
                    },
                    get localRate() {
                        const r = parseFloat(this.data?.localRate);
                        return r && r > 0 ? r : 1;
                    },
                    get countryName() {
                        return this.data?.country?.name || '';
                    },
                    get methodFamily() {
                        return String(this.selectedPaymentMethod?.family || '').toLowerCase();
                    },
                    get isLocal() {
                        const m = this.selectedPaymentMethod || {};
                        return m.is_local === true || m.is_local === 1 || m.is_local === '1';
                    },
                    get isCrypto() {
                        return this.methodFamily === 'coin';
                    },
                    get coins() {
                        return this.data?.cryptoCoins || [];
                    },
                    get selectedCoin() {
                        return this.coins.find(c => c.symbol === this.cryptoCoin) || null;
                    },
                    get methodCurrency() {
                        const c = this.selectedPaymentMethod?.currency;
                        return (c ? String(c).toUpperCase() : this.countryCurrency) || 'USD';
                    },

                    // --- limits ---
                    get globalMin() {
                        return Number(this.data?.minWithdrawalUsd || 750);
                    },
                    get globalMax() {
                        return Number(this.data?.maxWithdrawalUsd || 3000);
                    },
                    get specialRatio() {
                        return Number(this.data?.specialMinRatio || 0.9);
                    },
                    // A rail whose natural ceiling sits below the global minimum.
                    get isSpecial() {
                        const m = Number(this.selectedPaymentMethod?.max_usd || 0);
                        return m > 0 && m < this.globalMin;
                    },
                    get minUsd() {
                        const m = Number(this.selectedPaymentMethod?.max_usd || 0);
                        if (m > 0 && m < this.globalMin) {
                            return +(m * this.specialRatio).toFixed(2);
                        }
                        return Math.max(this.globalMin, Number(this.selectedPaymentMethod?.min_usd || 0));
                    },
                    get maxUsd() {
                        const m = Number(this.selectedPaymentMethod?.max_usd || 0);
                        return m > 0 ? Math.min(this.globalMax, m) : this.globalMax;
                    },
                    get minLocal() {
                        return this.minUsd * this.localRate;
                    },
                    get maxLocal() {
                        return this.maxUsd * this.localRate;
                    },

                    // The USD amount that will be debited from the balance.
                    get amountUsdValue() {
                        if (this.isLocal) {
                            const local = parseFloat(this.amountLocal) || 0;
                            return this.localRate > 0 ? local / this.localRate : local;
                        }
                        return parseFloat(this.amountUsd) || 0;
                    },
                    get amountLocalValue() {
                        return this.amountUsdValue * this.localRate;
                    },
                    fmt(n, digits = 2) {
                        const v = Number(n) || 0;
                        return v.toLocaleString(undefined, {
                            minimumFractionDigits: digits,
                            maximumFractionDigits: digits
                        });
                    },

                    applySelection(id) {
                        this.selectedPaymentMethodId = id;
                        localStorage.setItem(this.persistKey, JSON.stringify(id));
                        const found = this.findMethod(id) || {};
                        this.selectedPaymentMethod = {
                            ...found,
                            inputs: this.normalizeInputs(found.inputs),
                            summary: found.summary || '',
                            instructions: found.instructions || ''
                        };
                    },

                    init() {
                        if (!this.selectedPaymentMethodId) {
                            const saved = localStorage.getItem(this.persistKey);
                            if (saved) {
                                try {
                                    this.selectedPaymentMethodId = JSON.parse(saved);
                                } catch (e) {}
                            }
                        }
                        if (!this.selectedPaymentMethodId || !this.findMethod(this.selectedPaymentMethodId)) {
                            this.selectedPaymentMethodId = this.firstAvailableId();
                        }
                        if (this.selectedPaymentMethodId) this.applySelection(this.selectedPaymentMethodId);
                    },

                    onSelectMethod(id) {
                        this.applySelection(id);
                        this.amountUsd = '';
                        this.amountLocal = '';
                    },
                }
            }

            function countryPicker() {
                return {
                    open: false,
                    search: '',
                    countries: @js($data['countries']),
                    selectedId: @js($data['selectedCountryId']),

                    get selected() {
                        return this.countries.find(c => String(c.id) === String(this.selectedId)) || this.countries[0] || {};
                    },
                    get results() {
                        const q = this.search.trim().toLowerCase();
                        const list = q ?
                            this.countries.filter(c => (c.name || '').toLowerCase().includes(q) || (c.currency || '').toLowerCase().includes(q)) :
                            this.countries;
                        return list.slice(0, 80);
                    },
                    toggle() {
                        this.open = !this.open;
                        if (this.open) {
                            this.$nextTick(() => this.$refs.cpSearch && this.$refs.cpSearch.focus());
                        }
                    },
                    choose(id) {
                        this.open = false;
                        if (String(id) === String(this.selectedId)) return;
                        window.location.href = '{{ route('withdraw') }}?country=' + id;
                    },
                }
            }
        </script>


        <div class="mx-auto max-w-4xl px-3 sm:px-4">

            <header class="mb-6">
                <h1 class="text-2xl font-semibold text-gray-900">Withdrawal Request</h1>
                <p class="mt-1 text-sm text-gray-600">Provide your details and preferred payout method to submit a
                    withdrawal.</p>
            </header>

            @if (session('success'))
                <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-3 py-2 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session()->has('comment_requirement'))
                @php
                    $commentedSoFar = (int) ($commentedSoFar ?? (session('commented_so_far') ?? 0));
                    $required = 10;
                @endphp

                <div x-data="{
                    required: {{ $required }},
                    commented: {{ $commentedSoFar }},
                    get remaining() { return Math.max(0, this.required - this.commented) },
                    get done() { return this.commented >= this.required },
                    get progressLabel() { return `${Math.min(this.commented, this.required)}/${this.required}` },
                    dismiss: false,
                }" x-show="!dismiss" x-transition.opacity.duration.180ms role="alert"
                    class="mb-5 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex">
                        <div class="w-1.5 bg-gradient-to-b from-indigo-500 via-sky-500 to-fuchsia-500"></div>
                        <div class="flex-1 p-4 sm:p-5">
                            <div class="flex items-start gap-3">
                                <div
                                    class="mt-0.5 flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                        aria-hidden="true">
                                        <path d="M12 8v4" />
                                        <path d="M12 16h.01" />
                                        <path
                                            d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
                                    </svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <p class="text-sm font-semibold text-slate-900"
                                                x-text="done ? 'Requirement completed' : 'Action required'"></p>
                                            <p class="mt-0.5 text-xs text-slate-600"
                                                x-text="done
                                        ? 'Thanks! You can continue using all features normally.'
                                        : `Please comment on ${required} different videos to continue.`"></p>
                                        </div>
                                        <button type="button"
                                            class="rounded-lg px-2 py-1 text-xs font-semibold text-slate-500 hover:text-slate-800"
                                            @click="dismiss = true">Dismiss</button>
                                    </div>
                                    <div class="mt-3 rounded-xl border border-slate-200 bg-slate-50 p-3">
                                        <div class="flex flex-wrap items-center gap-x-6 gap-y-1 text-xs text-slate-700">
                                            <div>Progress: <span class="font-semibold text-slate-900"
                                                    x-text="progressLabel"></span></div>
                                            <template x-if="!done">
                                                <div>Remaining: <span class="font-semibold text-slate-900"
                                                        x-text="remaining"></span></div>
                                            </template>
                                        </div>
                                        <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-white">
                                            <div class="h-full rounded-full bg-gradient-to-r from-indigo-500 via-sky-500 to-fuchsia-500"
                                                :style="`width: ${Math.min(100, (commented / required) * 100)}%`"></div>
                                        </div>
                                    </div>
                                    <div class="mt-3 text-xs leading-5 text-slate-600">
                                        <p class="font-medium text-slate-800">Dear
                                            {{ explode(' ', auth()->user()->name)[0] }},</p>
                                        <p class="mt-1">To help maintain a high-quality community on
                                            {{ config('app.name') }}, please leave a genuine comment on at least
                                            <span class="font-semibold text-slate-900" x-text="required"></span>
                                            different videos.
                                        </p>
                                    </div>
                                    <div class="mt-4 flex flex-wrap items-center justify-between gap-2">
                                        <span class="text-[11px] text-slate-500">Tip: open any video and leave a
                                            meaningful comment.</span>
                                        <a href="{{ route('home') ?? '#' }}"
                                            class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-3 py-2 text-xs font-semibold text-white shadow-sm hover:bg-slate-800">
                                            Browse videos
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Meta -->
            <section class="mb-6 grid gap-4 md:grid-cols-2">
                <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                    <h2 class="text-sm font-semibold text-gray-900">Withdrawal Device IP</h2>
                    <p
                        class="mt-2 inline-flex items-center gap-2 rounded-md border border-gray-300 bg-gray-50 px-2 py-1 text-sm">
                        <span class="font-mono">{{ $data['ipAddress'] }}</span>
                    </p>
                    <input type="hidden" name="withdrawIp" value="{{ $data['ipAddress'] }}">
                </div>

                <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                    <div class="flex items-start justify-between gap-6">
                        <div class="min-w-0">
                            <h2 class="text-sm font-semibold text-gray-900">Order No.</h2>
                            <div class="mt-2 flex flex-wrap gap-1">
                                @foreach (str_split($data['orderNumber']) as $item)
                                    <span
                                        class="inline-flex h-7 w-6 items-center justify-center rounded border border-gray-300 bg-gray-50 text-sm font-medium">{{ $item }}</span>
                                @endforeach
                            </div>
                        </div>
                        <div class="min-w-0">
                            <h2 class="text-sm font-semibold text-gray-900">Date</h2>
                            <div class="mt-2 flex flex-wrap gap-1">
                                @foreach (explode('/', $data['date']) as $item)
                                    <span
                                        class="inline-flex h-7 items-center rounded border border-gray-300 bg-gray-50 px-1 text-sm font-medium">{{ $item }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="orderNumber" value="{{ $data['orderNumber'] }}">
                </div>
            </section>

            <!-- Requirements -->
            <section class="mb-8">
                <h2 class="mb-3 text-sm font-semibold text-gray-900">Eligibility Checks</h2>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div class="rounded-xl border border-orange-200 bg-orange-50 p-4">
                        <div class="flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-orange-500"></span>
                            <h3 class="text-sm font-semibold uppercase tracking-wide text-orange-900">Viewers Control</h3>
                        </div>
                        <p class="mt-2 text-sm text-orange-900/80">You should have invited at least <strong>15 direct
                                referrals</strong>.</p>
                    </div>
                    <div class="rounded-xl border border-orange-200 bg-orange-50 p-4">
                        <div class="flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-orange-500"></span>
                            <h3 class="text-sm font-semibold uppercase tracking-wide text-orange-900">Watch Hours Control
                            </h3>
                        </div>
                        <p class="mt-2 text-sm text-orange-900/80">Your referrals must have a combined watch time of at
                            least <strong>1500 minutes</strong>.</p>
                    </div>
                    <div class="rounded-xl border border-orange-200 bg-orange-50 p-4">
                        <div class="flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-orange-500"></span>
                            <h3 class="text-sm font-semibold uppercase tracking-wide text-orange-900">Deviation &amp;
                                Balancing</h3>
                        </div>
                        <p class="mt-2 text-sm text-orange-900/80">At least <strong>10 people</strong> must have actively
                            viewed our content.</p>
                    </div>
                    <div class="rounded-xl border border-orange-200 bg-orange-50 p-4">
                        <div class="flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-orange-500"></span>
                            <h3 class="text-sm font-semibold uppercase tracking-wide text-orange-900">Trust Score</h3>
                        </div>
                        <p class="mt-2 text-sm text-orange-900/80">Your personal total watch time should be at least
                            <strong>750 minutes</strong>.
                        </p>
                    </div>
                </div>
            </section>

            <!-- Contact + Amount -->
            <section class="mb-8">
                <h2 class="rounded-t-xl bg-indigo-600 px-3 py-2 text-sm font-semibold text-white">
                    Individual Member Contact Information
                </h2>

                <div class="rounded-b-xl border border-t-0 border-gray-200 bg-white p-4 shadow-sm">
                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <label class="text-sm font-medium text-gray-700">First name</label>
                            <input type="text" name="firstname" value="{{ old('firstname') }}" placeholder="e.g., Jane"
                                autocomplete="given-name"
                                class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <x-input-error :messages="$errors->get('firstname')" class="mt-1" />
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-700">Last name</label>
                            <input type="text" name="lastname" value="{{ old('lastname') }}" placeholder="e.g., Doe"
                                autocomplete="family-name"
                                class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <x-input-error :messages="$errors->get('lastname')" class="mt-1" />
                        </div>
                        <div class="md:col-span-2">
                            <label class="text-sm font-medium text-gray-700">Address</label>
                            <input type="text" name="address" value="{{ old('address') }}"
                                placeholder="Street, City, State/Province, ZIP/Postal Code" autocomplete="street-address"
                                class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <x-input-error :messages="$errors->get('address')" class="mt-1" />
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-700">Phone no</label>
                            <input type="tel" name="phone_number" value="{{ old('phone_number') }}"
                                placeholder="e.g., +1 555 123 4567" autocomplete="tel" inputmode="tel"
                                class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <x-input-error :messages="$errors->get('phone_number')" class="mt-1" />
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-700">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                placeholder="e.g., jane@example.com" autocomplete="email"
                                class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <x-input-error :messages="$errors->get('email')" class="mt-1" />
                        </div>

                        {{-- Professional country & currency picker --}}
                        <div class="md:col-span-2" x-data="countryPicker()" @click.outside="open = false">
                            <label class="text-sm font-medium text-gray-700">Country &amp; payout currency</label>
                            <div class="relative mt-1">
                                <button type="button" @click="toggle()"
                                    class="flex w-full items-center justify-between gap-3 rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-left text-sm shadow-sm transition hover:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                    <span class="flex min-w-0 items-center gap-2.5">
                                        <img :src="selected.flag" alt=""
                                            class="h-4 w-6 shrink-0 rounded-sm object-cover ring-1 ring-gray-200">
                                        <span class="truncate font-medium text-gray-900" x-text="selected.name"></span>
                                    </span>
                                    <span class="flex shrink-0 items-center gap-2">
                                        <span class="rounded-md bg-indigo-50 px-2 py-0.5 text-xs font-semibold text-indigo-700"
                                            x-text="selected.currency"></span>
                                        <svg class="h-4 w-4 text-gray-400 transition"
                                            :class="open ? 'rotate-180' : ''" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd"
                                                d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                </button>

                                <div x-show="open" x-cloak x-transition.opacity.duration.150ms
                                    class="absolute z-30 mt-2 w-full overflow-hidden rounded-xl border border-gray-200 bg-white shadow-xl">
                                    <div class="border-b border-gray-100 p-2">
                                        <div class="flex items-center gap-2 rounded-lg bg-gray-50 px-3 py-2">
                                            <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                            </svg>
                                            <input x-ref="cpSearch" x-model="search" type="text"
                                                placeholder="Search country or currency..."
                                                class="w-full border-0 bg-transparent p-0 text-sm focus:outline-none focus:ring-0">
                                        </div>
                                    </div>
                                    <ul class="max-h-72 overflow-y-auto py-1">
                                        <template x-for="c in results" :key="c.id">
                                            <li>
                                                <button type="button" @click="choose(c.id)"
                                                    class="flex w-full items-center justify-between gap-3 px-3 py-2 text-left text-sm hover:bg-indigo-50"
                                                    :class="String(c.id) === String(selectedId) ? 'bg-indigo-50/70' : ''">
                                                    <span class="flex min-w-0 items-center gap-2.5">
                                                        <img :src="c.flag" alt=""
                                                            class="h-4 w-6 shrink-0 rounded-sm object-cover ring-1 ring-gray-200">
                                                        <span class="truncate text-gray-800" x-text="c.name"></span>
                                                    </span>
                                                    <span class="flex shrink-0 items-center gap-2">
                                                        <span
                                                            class="rounded bg-gray-100 px-1.5 py-0.5 text-[11px] font-semibold text-gray-600"
                                                            x-text="c.currency"></span>
                                                        <svg x-show="String(c.id) === String(selectedId)"
                                                            class="h-4 w-4 text-indigo-600" viewBox="0 0 20 20"
                                                            fill="currentColor">
                                                            <path fill-rule="evenodd"
                                                                d="M16.704 5.29a1 1 0 0 1 .006 1.414l-7.5 7.6a1 1 0 0 1-1.42.006l-3.5-3.5a1 1 0 1 1 1.414-1.414l2.79 2.79 6.796-6.885a1 1 0 0 1 1.414-.006Z"
                                                                clip-rule="evenodd" />
                                                        </svg>
                                                    </span>
                                                </button>
                                            </li>
                                        </template>
                                        <li x-show="results.length === 0"
                                            class="px-3 py-6 text-center text-sm text-gray-500">No countries found</li>
                                    </ul>
                                </div>
                            </div>
                            <p class="mt-1.5 text-xs text-gray-500">
                                Payout methods below are tailored for
                                <span class="font-medium text-gray-700" x-text="selected.name"></span>.
                                Local methods pay out in
                                <span class="font-medium text-gray-700" x-text="selected.currency"></span>.
                            </p>
                        </div>

                        {{-- Country picker above; amount + method fields live in the Payment Details section below --}}
                    </div>
                </div>
            </section>

            <!-- Payment methods -->
            <section class="mb-8">
                <h2 class="text-sm font-semibold text-gray-900">Select Payment Method</h2>
                <p class="mt-1 text-xs text-gray-500">Methods available for
                    <span class="font-medium text-gray-700" x-text="countryName"></span>.
                </p>
                <x-input-error :messages="$errors->get('method')" class="mt-2" />

                <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <template x-for="item in methods" :key="item.id">
                        <label
                            class="group relative flex cursor-pointer items-start gap-3 rounded-xl border border-gray-200 bg-white p-4 shadow-sm ring-indigo-500 transition hover:shadow-md"
                            :class="selectedPaymentMethodId == item.id ? 'ring-2' : ''">
                            <input type="radio" class="sr-only" name="method_choice" :value="item.id"
                                :checked="selectedPaymentMethodId == item.id" @change="onSelectMethod(item.id)">
                            <div x-data="{ ic: methodIcon(item) }"
                                class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-white ring-1 ring-gray-100">
                                <template x-if="ic.type === 'img'">
                                    <img :src="ic.src" alt="" class="object-contain"
                                        :class="ic.flag ? 'h-6 w-8 rounded-sm object-cover shadow-sm' : 'h-7 w-7'">
                                </template>
                                <template x-if="ic.type === 'html'">
                                    <span class="text-indigo-600" x-html="ic.html"></span>
                                </template>
                                <template x-if="ic.type === 'monogram'">
                                    <span class="flex h-9 w-9 items-center justify-center rounded-lg text-xs font-bold text-white"
                                        :style="`background:${ic.color}`" x-text="ic.text"></span>
                                </template>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold capitalize text-gray-900" x-text="item.name"></p>
                                <p class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-gray-500">
                                    <span class="inline-flex items-center rounded-full bg-gray-100 px-2 py-0.5 font-medium"
                                        x-text="(item.is_local == 1 || item.is_local === true) ? ('Local · ' + (item.currency || countryCurrency)) : 'USD'"></span>
                                    <span x-show="Number(item.max_usd) > 0 && Number(item.max_usd) < globalMin"
                                        class="inline-flex items-center rounded-full bg-amber-100 px-2 py-0.5 font-semibold text-amber-700">Special</span>
                                    <span x-show="item.min_usd">&middot; $<span x-text="Number(item.min_usd).toLocaleString()"></span>&ndash;$<span
                                            x-text="Number(item.max_usd).toLocaleString()"></span></span>
                                </p>
                                <p class="mt-1 line-clamp-2 text-xs text-gray-600" x-show="item.summary"
                                    x-text="item.summary"></p>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0"
                                :class="selectedPaymentMethodId == item.id ? 'text-indigo-600' : 'text-gray-300'"
                                viewBox="0 0 24 24" fill="currentColor">
                                <path d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z" />
                            </svg>
                        </label>
                    </template>
                </div>
                <input type="hidden" name="method" :value="selectedPaymentMethodId">
            </section>

            <!-- Instructions -->
            <template x-if="selectedPaymentMethod && selectedPaymentMethod.instructions">
                <section class="mb-8">
                    <h3 class="text-sm font-semibold text-gray-900">Instructions</h3>
                    <div class="mt-2 rounded-xl border border-gray-200 bg-white p-4 text-sm text-gray-700 shadow-sm"
                        x-html="selectedPaymentMethod.instructions"></div>
                </section>
            </template>

            <!-- Enter Payment Details: amount + method-specific fields -->
            <template x-if="selectedPaymentMethod && selectedPaymentMethod.id">
                <section class="mb-8">
                    <h2 class="rounded-t-xl bg-indigo-600 px-3 py-2 text-sm font-semibold text-white">
                        Enter Payment Details
                    </h2>
                    <div class="rounded-b-xl border border-t-0 border-gray-200 bg-white p-4 shadow-sm">
                        {{-- Submitted values, kept in sync with the visible inputs --}}
                        <input type="hidden" name="amount"
                            :value="isLocal ? amountUsdValue.toFixed(2) : (amountUsd === '' ? '' : amountUsd)">
                        <input type="hidden" name="local_amount"
                            :value="isLocal ? (amountLocal === '' ? '' : amountLocal) : ''">
                        <input type="hidden" name="local_currency" :value="isLocal ? methodCurrency : ''">
                        <input type="hidden" name="crypto_coin" :value="cryptoCoin">
                        <input type="hidden" name="crypto_network" :value="selectedCoin ? selectedCoin.network : ''">

                        {{-- Amount & limits --}}
                        <div class="space-y-3">
                            <div
                                class="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-indigo-100 bg-indigo-50/70 px-3 py-2 text-xs text-indigo-900">
                                <span>Withdrawal limit for
                                    <span class="font-semibold capitalize"
                                        x-text="selectedPaymentMethod.name || 'this method'"></span>
                                    <span x-show="isSpecial"
                                        class="ml-1 rounded bg-amber-100 px-1.5 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-amber-700">Special</span></span>
                                <span class="font-semibold">
                                    $<span x-text="fmt(minUsd, 0)"></span>&nbsp;&ndash;&nbsp;$<span
                                        x-text="fmt(maxUsd, 0)"></span> USD
                                    <template x-if="isLocal">
                                        <span class="font-normal">(&asymp;
                                            <span x-text="fmt(minLocal, 0)"></span>&ndash;<span
                                                x-text="fmt(maxLocal, 0)"></span>
                                            <span x-text="methodCurrency"></span>)</span>
                                    </template>
                                </span>
                            </div>

                            <div x-show="!isLocal" x-cloak>
                                <label class="text-sm font-medium text-gray-700">Amount (USD)</label>
                                <div class="relative mt-1">
                                    <span
                                        class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">$</span>
                                    <input type="number" step="any" :min="minUsd" :max="maxUsd"
                                        x-model.number="amountUsd" placeholder="e.g., 800.00" inputmode="decimal"
                                        autocomplete="off"
                                        class="w-full rounded-md border border-gray-300 bg-white py-2 pl-7 pr-3 text-sm placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                </div>
                                <p class="mt-1 text-xs text-gray-500" x-show="amountUsd">
                                    &asymp; <span class="font-medium" x-text="fmt(amountLocalValue)"></span>
                                    <span x-text="countryCurrency"></span>
                                    &middot; 1 USD = <span x-text="fmt(localRate, 4)"></span> <span
                                        x-text="countryCurrency"></span>
                                </p>
                            </div>

                            <div x-show="isLocal" x-cloak>
                                <label class="text-sm font-medium text-gray-700">Amount (<span
                                        x-text="methodCurrency"></span>)</label>
                                <input type="number" step="any" :min="minLocal" :max="maxLocal"
                                    x-model.number="amountLocal" placeholder="e.g., 120000" inputmode="decimal"
                                    autocomplete="off"
                                    class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <p class="mt-1 text-xs text-gray-500" x-show="amountLocal">
                                    &asymp; $<span class="font-medium" x-text="fmt(amountUsdValue)"></span> USD
                                    &middot; 1 USD = <span x-text="fmt(localRate, 4)"></span> <span
                                        x-text="methodCurrency"></span>
                                </p>
                            </div>

                            <x-input-error :messages="$errors->get('amount')" class="mt-1" />
                        </div>

                        {{-- Cryptocurrency: coin picker + wallet address sensor --}}
                        <template x-if="isCrypto">
                            <div class="mt-6 border-t border-gray-100 pt-5">
                                <p class="text-sm font-semibold text-gray-900">Choose your coin &amp; wallet</p>
                                <div class="mt-3 grid grid-cols-2 gap-2 sm:grid-cols-4">
                                    <template x-for="coin in coins" :key="coin.symbol">
                                        <button type="button" @click="cryptoCoin = coin.symbol"
                                            class="flex items-center gap-2 rounded-xl border p-2.5 text-left transition"
                                            :class="cryptoCoin === coin.symbol ?
                                                'border-indigo-500 bg-indigo-50 ring-2 ring-indigo-500' :
                                                'border-gray-200 hover:border-indigo-300 hover:bg-gray-50'">
                                            <img :src="coinIcon(coin.key)" alt="" class="h-7 w-7 shrink-0">
                                            <span class="min-w-0">
                                                <span class="block text-sm font-semibold text-gray-900"
                                                    x-text="coin.symbol"></span>
                                                <span class="block truncate text-xs text-gray-500"
                                                    x-text="coin.name"></span>
                                            </span>
                                        </button>
                                    </template>
                                </div>

                                <template x-if="selectedCoin">
                                    <div class="mt-4">
                                        <label class="text-sm font-medium text-gray-700">Your <span
                                                x-text="selectedCoin.symbol"></span> wallet address</label>
                                        <div class="relative mt-1">
                                            <input type="text" name="wallet_address" x-model="walletAddress"
                                                @input="senseAddress()" @paste="setTimeout(() => senseAddress(), 30)"
                                                autocomplete="off" spellcheck="false"
                                                :placeholder="'Paste your ' + selectedCoin.name + ' (' + selectedCoin.network + ') address'"
                                                class="w-full rounded-md border bg-white px-3 py-2 pr-10 font-mono text-sm placeholder:font-sans placeholder:text-gray-400 focus:outline-none focus:ring-2"
                                                :class="addressValid === true ?
                                                    'border-green-400 focus:ring-green-500' :
                                                    addressValid === false ?
                                                    'border-red-400 focus:ring-red-500' :
                                                    'border-gray-300 focus:ring-indigo-500'">
                                            <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2"
                                                x-show="addressValid !== null">
                                                <svg x-show="addressValid === true" class="h-5 w-5 text-green-500"
                                                    viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd"
                                                        d="M16.704 5.29a1 1 0 0 1 .006 1.414l-7.5 7.6a1 1 0 0 1-1.42.006l-3.5-3.5a1 1 0 1 1 1.414-1.414l2.79 2.79 6.796-6.885a1 1 0 0 1 1.414-.006Z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                                <svg x-show="addressValid === false" class="h-5 w-5 text-red-500"
                                                    viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd"
                                                        d="M18 10A8 8 0 1 1 2 10a8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                            </span>
                                        </div>
                                        <p class="mt-1.5 text-xs font-medium text-green-600" x-show="addressValid === true">
                                            Valid <span x-text="selectedCoin.symbol"></span> address on <span
                                                x-text="selectedCoin.network"></span>.
                                        </p>
                                        <p class="mt-1.5 text-xs text-red-600" x-show="addressValid === false">
                                            That does not look like a <span class="font-medium"
                                                x-text="selectedCoin.symbol"></span> (<span
                                                x-text="selectedCoin.network"></span>) address. Double-check it.
                                        </p>
                                        <p class="mt-1.5 text-xs text-gray-500" x-show="addressValid === null">
                                            Network: <span class="font-medium text-gray-700"
                                                x-text="selectedCoin.network"></span>. Funds sent to the wrong network
                                            cannot be recovered.
                                        </p>
                                        <x-input-error :messages="$errors->get('wallet_address')" class="mt-1" />
                                    </div>
                                </template>

                                <p x-show="!selectedCoin" class="mt-3 text-xs text-gray-500">Select a coin to continue.</p>
                                <x-input-error :messages="$errors->get('crypto_coin')" class="mt-1" />
                            </div>
                        </template>

                        {{-- Method-specific fields (non-crypto) --}}
                        <template x-if="!isCrypto && Object.keys(selectedPaymentMethod.inputs || {}).length">
                            <div class="mt-6 border-t border-gray-100 pt-5">
                                <p class="text-sm font-semibold text-gray-900">Payment details</p>
                                <div class="mt-3 grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <template x-for="(type, label) in selectedPaymentMethod.inputs" :key="label">
                                        <div>
                                            <label class="text-sm font-medium capitalize text-gray-700"
                                                x-text="label"></label>
                                            <input :type="type || 'text'" :name="slugify(label)"
                                                :placeholder="`Enter ${label}`" :value="oldValues[slugify(label)]"
                                                autocomplete="off"
                                                class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                            <template x-if="errors[slugify(label)]">
                                                <div class="mt-1 space-y-1">
                                                    <template x-for="(msg, i) in errors[slugify(label)]" :key="i">
                                                        <p class="text-sm text-red-600" x-text="msg"></p>
                                                    </template>
                                                </div>
                                            </template>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                </section>
            </template>

            <!-- Review -->
            <template x-if="selectedPaymentMethod && selectedPaymentMethod.id">
                <section class="mb-8">
                    <h2 class="text-sm font-semibold text-gray-900">Review your payout</h2>
                    <div class="mt-2 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                        <dl class="divide-y divide-gray-100 text-sm">
                            <div class="flex justify-between gap-4 px-4 py-3">
                                <dt class="text-gray-500">Country</dt>
                                <dd class="font-medium text-gray-900" x-text="countryName"></dd>
                            </div>
                            <div class="flex justify-between gap-4 px-4 py-3">
                                <dt class="text-gray-500">Payout method</dt>
                                <dd class="font-medium capitalize text-gray-900" x-text="selectedPaymentMethod.name">
                                </dd>
                            </div>
                            <template x-if="isCrypto && selectedCoin">
                                <div class="flex justify-between gap-4 px-4 py-3">
                                    <dt class="text-gray-500">Coin / network</dt>
                                    <dd class="font-medium text-gray-900">
                                        <span x-text="selectedCoin.symbol"></span> &middot; <span
                                            x-text="selectedCoin.network"></span>
                                    </dd>
                                </div>
                            </template>
                            <template x-if="isLocal">
                                <div class="flex justify-between gap-4 px-4 py-3">
                                    <dt class="text-gray-500">You receive</dt>
                                    <dd class="font-medium text-gray-900">
                                        <span x-text="fmt(amountLocalValue)"></span>
                                        <span x-text="methodCurrency"></span>
                                    </dd>
                                </div>
                            </template>
                            <div class="flex justify-between gap-4 px-4 py-3">
                                <dt class="text-gray-500">Charged to balance</dt>
                                <dd class="font-medium text-gray-900">$<span x-text="fmt(amountUsdValue)"></span> USD</dd>
                            </div>
                            <div class="flex justify-between gap-4 px-4 py-3">
                                <dt class="text-gray-500">Exchange rate</dt>
                                <dd class="text-gray-700">1 USD =
                                    <span x-text="fmt(localRate, 4)"></span>
                                    <span x-text="countryCurrency"></span>
                                </dd>
                            </div>
                        </dl>
                    </div>
                </section>
            </template>

            <!-- Submit -->
            <div class="mt-8 flex w-full justify-center">
                <button
                    class="inline-flex items-center justify-center rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    Submit withdrawal request
                </button>
            </div>

        </div>
    </form>
@endcomponent
