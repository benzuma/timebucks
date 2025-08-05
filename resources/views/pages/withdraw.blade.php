@component('layouts.app')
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

                    // ✅ Always return an array of methods (works for arrays or keyed objects)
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
                        return inputs; // already a map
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
                            if (saved) this.selectedPaymentMethodId = JSON.parse(saved);
                        }
                        if (!this.selectedPaymentMethodId) this.selectedPaymentMethodId = this.firstAvailableId();
                        if (this.selectedPaymentMethodId) this.applySelection(this.selectedPaymentMethodId);
                    },

                    onSelectMethod(id) {
                        this.applySelection(id);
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
                            <strong>350 minutes</strong>.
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
                            <label class="text-sm text-gray-700">First name</label>
                            <input type="text" name="firstname" value="{{ old('firstname') }}" placeholder="e.g., Jane"
                                autocomplete="given-name"
                                class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <x-input-error :messages="$errors->get('firstname')" class="mt-1" />
                        </div>

                        <div>
                            <label class="text-sm text-gray-700">Last name</label>
                            <input type="text" name="lastname" value="{{ old('lastname') }}" placeholder="e.g., Doe"
                                autocomplete="family-name"
                                class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <x-input-error :messages="$errors->get('lastname')" class="mt-1" />
                        </div>

                        <div class="md:col-span-2">
                            <label class="text-sm text-gray-700">Address</label>
                            <input type="text" name="address" value="{{ old('address') }}"
                                placeholder="Street, City, State/Province, ZIP/Postal Code" autocomplete="street-address"
                                class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <x-input-error :messages="$errors->get('address')" class="mt-1" />
                        </div>

                        <div>
                            <label class="text-sm text-gray-700">Phone no</label>
                            <input type="tel" name="phone_number" value="{{ old('phone_number') }}"
                                placeholder="e.g., +1 555 123 4567" autocomplete="tel" inputmode="tel"
                                class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <x-input-error :messages="$errors->get('phone_number')" class="mt-1" />
                        </div>

                        <div>
                            <label class="text-sm text-gray-700">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                placeholder="e.g., jane@example.com" autocomplete="email"
                                class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <x-input-error :messages="$errors->get('email')" class="mt-1" />
                        </div>

                        <p class="md:col-span-2 text-xs text-gray-500">
                            Enter the amount in <span class="font-medium">USD</span>. (It may be converted to
                            {{ userCurrency() }} when withdrawing via local methods.)
                        </p>

                        <div class="md:col-span-2">
                            <label class="text-sm text-gray-700">Amount (USD)</label>
                            <input type="number" step="0.01" min="1" name="amount"
                                value="{{ old('amount') }}" placeholder="e.g., 50.00" inputmode="decimal"
                                autocomplete="off"
                                class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <x-input-error :messages="$errors->get('amount')" class="mt-1" />
                        </div>
                    </div>
                </div>
            </section>

            <!-- Payment methods -->
            <div class="mx-auto max-w-4xl px-3 sm:px-4">
                {{-- header, meta, checks, contact, amount ... (unchanged) --}}

                {{-- Payment methods --}}
                <section class="mb-8">
                    <h2 class="text-sm font-semibold text-gray-900">Select Payment Method</h2>
                    <x-input-error :messages="$errors->get('method')" class="mt-2" />

                    <!-- Payment methods list -->
                    <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <template x-for="item in methods" :key="item.id">
                            <label
                                class="group relative flex cursor-pointer items-start gap-3 capitalize rounded-xl border border-gray-200 bg-white p-4 shadow-sm ring-indigo-500 transition hover:shadow-md"
                                :class="selectedPaymentMethodId == item.id ? 'ring-2' : ''">
                                <input type="radio" class="sr-only" name="method_choice" :value="item.id"
                                    :checked="selectedPaymentMethodId == item.id" @change="onSelectMethod(item.id)">
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-semibold text-gray-900" x-text="item.name"></p>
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


                <!-- Dynamic inputs -->
                <template x-if="selectedPaymentMethod && Object.keys(selectedPaymentMethod.inputs || {}).length">
                    <section class="mb-8">
                        <h2 class="rounded-t-xl bg-indigo-600 px-3 py-2 text-sm font-semibold text-white">
                            Enter Payment Details
                        </h2>
                        <div class="rounded-b-xl border border-t-0 border-gray-200 bg-white p-4 shadow-sm">
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <template x-for="(type, label) in selectedPaymentMethod.inputs" :key="label">
                                    <div>
                                        <label class="text-sm text-gray-700 capitalize" x-text="label"></label>
                                        <input :type="type || 'text'" :name="slugify(label)" :placeholder="`Enter ${label}`"
                                            :value="oldValues[slugify(label)]" autocomplete="off"
                                            class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                        <template x-if="errors[slugify(label)]">
                                            <div class="mt-1 space-y-1">
                                                <template x-for="(msg, i) in errors[slugify(label)]"
                                                    :key="i">
                                                    <p class="text-sm text-red-600" x-text="msg"></p>
                                                </template>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                            </div>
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
