@component('layouts.app')
    <div class="mx-auto max-w-3xl px-4 py-10">
        <form action="{{ route('support.ticket.user.create') }}" method="post" enctype="multipart/form-data"
            class="rounded-2xl border border-gray-200 bg-white shadow-sm">
            @csrf

            {{-- Header --}}
            <div class="border-b border-gray-200 px-5 py-4">
                <h1 class="text-lg font-semibold text-gray-900">Contact support</h1>
                <p class="mt-1 text-sm text-gray-600">
                    Tell us what’s going on. For faster resolution, keep your message focused on a single issue and
                    (if possible) include proof or screenshots in the upload area below.
                </p>
            </div>

            {{-- Alerts --}}
            <div class="px-5 pt-4">
                @session('fail')
                    <div class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700 ring-1 ring-red-200">
                        {{ session()->get('fail') }}
                    </div>
                @endsession
            </div>

            {{-- Form body --}}
            <div class="space-y-5 px-5 pb-6">
                {{-- Subject --}}
                <div>
                    <label for="subject" class="block text-sm font-medium text-gray-900">Title</label>
                    <input id="subject" type="text" name="subject" placeholder="e.g., Problem withdrawing funds"
                        value="{{ old('subject') }}"
                        class="mt-1 block w-full rounded-lg border-gray-300 text-gray-900 placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500">
                    <x-input-error :messages="$errors->get('subject')" class="mt-2" />
                </div>

                {{-- Message --}}
                <div>
                    <label for="content" class="block text-sm font-medium text-gray-900">Message</label>
                    <textarea id="content" name="content" rows="6"
                        placeholder="Describe the issue, what you expected to happen, and any steps to reproduce it…"
                        class="mt-1 block w-full rounded-lg border-gray-300 text-gray-900 placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500">{{ old('content') }}</textarea>
                    <x-input-error :messages="$errors->get('content')" class="mt-2" />
                </div>

                {{-- Attachments --}}
                <div>
                    <label for="attachments" class="block text-sm font-medium text-gray-900">
                        Upload proof (optional)
                    </label>
                    <div class="mt-1">
                        <input id="attachments" type="file" name="attachments[]" multiple
                            class="block w-full cursor-pointer rounded-lg border border-dashed border-gray-300 bg-white p-3 text-sm text-gray-700 file:mr-4 file:rounded-md file:border-0 file:bg-indigo-600 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-indigo-500 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <p class="mt-1 text-xs text-gray-500">You can attach screenshots, PDFs, or other relevant files.</p>
                    <x-input-error :messages="$errors->get('attachments[]')" class="mt-2" />
                </div>
            </div>

            {{-- Footer --}}
            <div class="flex items-center justify-end gap-3 border-t border-gray-200 px-5 py-4">
                <a href="{{ url()->previous() }}"
                    class="inline-flex items-center rounded-full px-4 py-2 text-sm font-semibold text-gray-700 ring-1 ring-gray-300 hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit"
                    class="inline-flex items-center rounded-full bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">
                    Submit ticket
                </button>
            </div>
        </form>
    </div>
@endcomponent
