<x-guest-layout>
    <section class="mx-auto w-full max-w-md px-4 py-8">
        <h1 class="text-xl font-semibold text-slate-900">
            {{ __('Reset your password') }}
        </h1>
        <p class="mt-1 text-sm text-slate-600">
            {{ __('Use the same email you used when registering your account.') }}
        </p>

        <!-- Session Status -->
        <x-auth-session-status class="mt-4" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-5">
            @csrf

            <!-- Email -->
            <div>
                <x-input-label for="email" :value="__('Email address')" class="text-slate-700" />
                <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus
                    class="mt-1 block w-full rounded-lg border-slate-300 placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500"
                    placeholder="you@example.com" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Actions (no flex) -->
            <div class="space-y-3">
                <p class="text-sm text-slate-600">
                    {{ __('Remembered your password?') }}
                    <a href="{{ route('login') }}"
                        class="ml-1 font-medium text-indigo-600 hover:text-indigo-700 underline decoration-2 underline-offset-2">
                        {{ __('Log in') }}
                    </a>
                </p>

                <button type="submit"
                    class="btn-primary w-full bg-indigo-600 text-white font-semibold rounded-lg py-2.5 px-4 shadow hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    {{ __('Send reset link') }}
                </button>
            </div>
        </form>
    </section>
</x-guest-layout>
