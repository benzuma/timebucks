@php
    $selectedCountry = old('country_id', $user->country_id);
    $selectedLanguage = old('language', $user->language ?? 'en');
    $timezones = [
        'UTC' => 'UTC',
        'Africa/Nairobi' => 'Africa/Nairobi',
        'Africa/Lagos' => 'Africa/Lagos',
        'Africa/Johannesburg' => 'Africa/Johannesburg',
        'Africa/Cairo' => 'Africa/Cairo',
        'Europe/London' => 'Europe/London',
        'Europe/Paris' => 'Europe/Paris',
        'Europe/Berlin' => 'Europe/Berlin',
        'America/New_York' => 'America/New_York',
        'America/Chicago' => 'America/Chicago',
        'America/Los_Angeles' => 'America/Los_Angeles',
        'Asia/Dubai' => 'Asia/Dubai',
        'Asia/Kolkata' => 'Asia/Kolkata',
        'Asia/Shanghai' => 'Asia/Shanghai',
        'Asia/Tokyo' => 'Asia/Tokyo',
        'Australia/Sydney' => 'Australia/Sydney',
    ];
@endphp

<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Country, Language & Contact') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Manage your regional settings. Your language controls how support replies are shown to you.') }}
        </p>
    </header>

    <form method="post" action="{{ route('profile.details.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div class="grid gap-6 sm:grid-cols-2">
            <div>
                <x-input-label for="country_id" :value="__('Country')" />
                <select id="country_id" name="country_id"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">{{ __('Select a country') }}</option>
                    @foreach ($countries as $country)
                        <option value="{{ $country->id }}" @selected((string) $selectedCountry === (string) $country->id)>
                            {{ $country->name }}
                        </option>
                    @endforeach
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('country_id')" />
            </div>

            <div>
                <x-input-label for="language" :value="__('Language')" />
                <select id="language" name="language"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @foreach ($languages as $code => $label)
                        <option value="{{ $code }}" @selected($selectedLanguage === $code)>{{ $label }}</option>
                    @endforeach
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('language')" />
            </div>

            <div>
                <x-input-label for="phone" :value="__('Phone number')" />
                <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full"
                    :value="old('phone', $user->phone)" autocomplete="tel" />
                <x-input-error class="mt-2" :messages="$errors->get('phone')" />
            </div>

            <div>
                <x-input-label for="timezone" :value="__('Timezone')" />
                <select id="timezone" name="timezone"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @foreach ($timezones as $tz => $label)
                        <option value="{{ $tz }}" @selected(old('timezone', $user->timezone) === $tz)>{{ $label }}
                        </option>
                    @endforeach
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('timezone')" />
            </div>
        </div>

        <div>
            <x-input-label for="bio" :value="__('About you')" />
            <textarea id="bio" name="bio" rows="3"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('bio', $user->bio) }}</textarea>
            <x-input-error class="mt-2" :messages="$errors->get('bio')" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-details-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
