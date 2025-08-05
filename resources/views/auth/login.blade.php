@component('layouts.guest')
    @section('title', __('Log in'))

    <div class="mb-6 text-center">
        <h2 class="text-2xl font-semibold tracking-tight text-gray-900">
            {{ __('Log in to start earning or manage your campaign') }}
        </h2>
        <p class="mt-1 text-sm text-gray-600">
            {{ __('Viewers earn $0.75/min. Creators launch viewing campaigns that grow watch time.') }}
        </p>
    </div>

    <form action="{{ route('login.post') }}" method="POST" x-data="{ show: false, loading: false }" x-on:submit="loading = true"
        class="space-y-5" novalidate>
        @csrf

        <div>
            <label for="login_identity" class="block text-sm font-medium text-gray-700">
                {{ __('Email or Username') }}
            </label>
            <input id="login_identity" name="email" type="text" inputmode="email" autocomplete="username"
                placeholder="{{ __('e.g. jane@doe.com or janedoe') }}" value="{{ old('email') }}"
                class="mt-1 block w-full rounded-xl border border-gray-300 bg-white/90 text-gray-900 placeholder:text-gray-400
                       focus:border-cyan-500 focus:ring-cyan-500"
                required />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="relative">
            <label for="password" class="block text-sm font-medium text-gray-700">
                {{ __('Password') }}
            </label>
            <div class="mt-1 relative">
                <input :type="show ? 'text' : 'password'" id="password" name="password" autocomplete="current-password"
                    placeholder="{{ __('Enter your password') }}"
                    class="block w-full rounded-xl border border-gray-300 bg-white/90 text-gray-900 placeholder:text-gray-400
                           focus:border-cyan-500 focus:ring-cyan-500 pr-10"
                    required />
                <button type="button"
                    class="absolute inset-y-0 right-0 mr-2 inline-flex items-center rounded-md px-2 text-gray-500 hover:text-gray-700 focus:outline-none"
                    @click="show = !show" :aria-label="show ? '{{ __('Hide password') }}' : '{{ __('Show password') }}'">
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
        </div>

        <div class="flex items-center justify-between">
            <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="remember"
                    class="h-4 w-4 rounded border-gray-300 text-cyan-600 focus:ring-cyan-500"
                    {{ old('remember') ? 'checked' : '' }} />
                <span>{{ __('Keep me signed in') }}</span>
            </label>

            <a href="{{ route('password.request') }}" class="text-sm font-medium text-cyan-700 hover:text-cyan-800">
                {{ __('Forgot password?') }}
            </a>
        </div>

        <div class="pt-2">
            <button type="submit" :disabled="loading"
                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-cyan-600 px-4 py-2.5 text-sm font-semibold text-white
                       shadow-lg shadow-cyan-600/20 hover:bg-cyan-700 focus:outline-none focus:ring-2 focus:ring-cyan-600 focus:ring-offset-2
                       disabled:opacity-70 disabled:cursor-not-allowed">
                <svg x-show="loading" class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="white" stroke-width="3">
                    </circle>
                    <path class="opacity-75" fill="white" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                </svg>
                <span>{{ __('Log in') }}</span>
            </button>
        </div>

        <p class="mt-4 text-center text-sm text-gray-700">
            {{ __("Don't have an account?") }}
            <a href="{{ route('register') }}" class="font-semibold text-cyan-700 hover:text-cyan-800">
                {{ __('Create account') }}
            </a>
        </p>
    </form>
@endcomponent
