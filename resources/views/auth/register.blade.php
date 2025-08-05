@component('layouts.guest')
    @section('title', __('Create your account'))

    <div class="mb-6 text-center">
        <h1 class="text-2xl font-semibold tracking-tight text-gray-900">
            {{ __('Create your account') }}
        </h1>
        <p class="mt-1 text-sm text-gray-600">
            {{ __('Viewers earn $0.75/min watching videos. Creators set up compliant viewing campaigns.') }}
        </p>
    </div>

    @if (session('error'))
        <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('register.post') }}" method="POST" x-data="{ show: false, show2: false, loading: false, agreed: false }"
        x-on:submit.prevent="if(!agreed){return} loading=true; $el.submit()" class="space-y-5" novalidate>
        @csrf

        {{-- Name --}}
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">
                {{ __('Full name') }}
            </label>
            <input id="name" name="name" type="text" autocomplete="name" placeholder="{{ __('e.g. Jane Doe') }}"
                value="{{ old('name') }}" required
                class="mt-1 block w-full rounded-xl border border-gray-300 bg-white/90 text-gray-900 placeholder:text-gray-400
                       focus:border-cyan-500 focus:ring-cyan-500" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        {{-- Email --}}
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">
                {{ __('Email') }}
            </label>
            <input id="email" name="email" type="email" inputmode="email" autocomplete="email"
                placeholder="{{ __('you@domain.com') }}" value="{{ old('email') }}" required
                class="mt-1 block w-full rounded-xl border border-gray-300 bg-white/90 text-gray-900 placeholder:text-gray-400
                       focus:border-cyan-500 focus:ring-cyan-500" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- Password --}}
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700">
                {{ __('Password') }}
            </label>
            <div class="mt-1 relative">
                <input :type="show ? 'text' : 'password'" id="password" name="password" autocomplete="new-password"
                    placeholder="{{ __('Create a strong password') }}" minlength="8" required
                    class="block w-full rounded-xl border border-gray-300 bg-white/90 text-gray-900 placeholder:text-gray-400
                           focus:border-cyan-500 focus:ring-cyan-500 pr-10" />
                <button type="button"
                    class="absolute inset-y-0 right-0 mr-2 inline-flex items-center rounded-md px-2 text-gray-500 hover:text-gray-700 focus:outline-none"
                    @click="show = !show">
                    <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M2.036 12.322a1.012 1.012 0 010-.644C3.423 7.51 7.36 5 12 5c4.64 0 8.577 2.51 9.964 6.678.07.205.07.436 0 .644C20.577 16.49 16.64 19 12 19s-8.577-2.51-9.964-6.678z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <svg x-show="show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M3.98 8.223A10.477 10.477 0 001.934 12c1.555 3.694 5.3 6.25 9.566 6.25 1.72 0 3.34-.39 4.784-1.086M6.228 6.228A10.45 10.45 0 011.5 5.75c4.265 0 8.01 2.556 9.566 6.25a10.493 10.493 0 01-4.284 4.58M6.228 6.228L3 3m3.228 3.228L21 21" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
            <p class="mt-1 text-[11px] text-gray-500">
                {{ __('Use at least 8 characters. Consider a mix of letters, numbers, and symbols.') }}
            </p>
        </div>

        {{-- Confirm Password --}}
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
                {{ __('Confirm password') }}
            </label>
            <div class="mt-1 relative">
                <input :type="show2 ? 'text' : 'password'" id="password_confirmation" name="password_confirmation"
                    autocomplete="new-password" placeholder="{{ __('Re-enter your password') }}" minlength="8" required
                    class="block w-full rounded-xl border border-gray-300 bg-white/90 text-gray-900 placeholder:text-gray-400
                           focus:border-cyan-500 focus:ring-cyan-500 pr-10" />
                <button type="button"
                    class="absolute inset-y-0 right-0 mr-2 inline-flex items-center rounded-md px-2 text-gray-500 hover:text-gray-700 focus:outline-none"
                    @click="show2 = !show2">
                    <svg x-show="!show2" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M2.036 12.322a1.012 1.012 0 010-.644C3.423 7.51 7.36 5 12 5c4.64 0 8.577 2.51 9.964 6.678.07.205.07.436 0 .644C20.577 16.49 16.64 19 12 19s-8.577-2.51-9.964-6.678z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <svg x-show="show2" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M3.98 8.223A10.477 10.477 0 001.934 12c1.555 3.694 5.3 6.25 9.566 6.25 1.72 0 3.34-.39 4.784-1.086M6.228 6.228A10.45 10.45 0 011.5 5.75c4.265 0 8.01 2.556 9.566 6.25a10.493 10.493 0 01-4.284 4.58M6.228 6.228L3 3m3.228 3.228L21 21" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Referral --}}
        <input type="hidden" name="referral_code" value="{{ request()->ref }}">
        @if (request()->filled('ref'))
            <div class="rounded-lg border border-cyan-200 bg-cyan-50 px-3 py-2 text-xs text-cyan-800">
                {{ __('You’re joining via referral') }}:
                <span class="font-medium">{{ request()->ref }}</span>
            </div>
        @endif

        {{-- Terms --}}
        <div class="flex items-start gap-3">
            <input id="agree" type="checkbox" x-model="agreed"
                class="mt-1 h-4 w-4 rounded border-gray-300 text-cyan-600 focus:ring-cyan-500" />
            <label for="agree" class="text-sm text-gray-700">
                {!! __('I agree to the :terms and :privacy.', [
                    'terms' =>
                        '<a class="font-medium text-cyan-700 hover:text-cyan-800" href="' .
                        (route('home') ?? '#') .
                        '" target="_blank">' .
                        __('Terms') .
                        '</a>',
                    'privacy' =>
                        '<a class="font-medium text-cyan-700 hover:text-cyan-800" href="' .
                        (route('home') ?? '#') .
                        '" target="_blank">' .
                        __('Privacy Policy') .
                        '</a>',
                ]) !!}
            </label>
        </div>

        {{-- Submit --}}
        <div class="pt-1">
            <button type="submit" :disabled="!agreed || loading"
                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-cyan-600 px-4 py-2.5 text-sm font-semibold text-white
                       shadow-lg shadow-cyan-600/20 hover:bg-cyan-700 focus:outline-none focus:ring-2 focus:ring-cyan-600 focus:ring-offset-2
                       disabled:opacity-60 disabled:cursor-not-allowed">
                <svg x-show="loading" class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="white" stroke-width="3">
                    </circle>
                    <path class="opacity-75" fill="white" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                </svg>
                <span>{{ __('Create account') }}</span>
            </button>
        </div>

        <p class="mt-3 text-center text-sm text-gray-700">
            {{ __('Already have an account?') }}
            <a href="{{ route('login') }}" class="font-semibold text-cyan-700 hover:text-cyan-800">
                {{ __('Log in') }}
            </a>
        </p>
    </form>
@endcomponent
