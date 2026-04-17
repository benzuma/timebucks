<footer class="border-t border-gray-200 bg-white">
    <div class="mx-auto max-w-7xl px-3 sm:px-4 py-10">
        <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-6">
            <div>
                <h4 class="text-sm font-semibold text-gray-900">Similar Websites</h4>
                <ul class="mt-3 space-y-2 text-sm text-gray-600">
                    <li><a href="https://videoperkstream.com/" class="hover:text-gray-900">Streamlabs</a></li>
                    {{-- <li><a href="{{ route('home') }}" class="hover:text-gray-900">Legal</a></li> --}}
                    {{-- <li><a href="{{ route('home') }}" class="hover:text-gray-900">Careers</a></li> --}}
                </ul>
            </div>

            <div>
                <h4 class="text-sm font-semibold text-gray-900">Help</h4>
                <ul class="mt-3 space-y-2 text-sm text-gray-600">
                    <li><a class="hover:text-gray-900">Livechat</a></li>
                    <li><a href="{{ route('home') }}" class="hover:text-gray-900">Help Center</a></li>
                    <li><a href="{{ route('home') }}" class="hover:text-gray-900">Accessibility</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-sm font-semibold text-gray-900">Media type</h4>
                <ul class="mt-3 space-y-2 text-sm text-gray-600">
                    <li><a href="{{ route('home') }}" class="hover:text-gray-900">Footage</a></li>
                    <li><a href="{{ route('home') }}" class="hover:text-gray-900">Music</a></li>
                    <li><a href="{{ route('home') }}" class="hover:text-gray-900">After Effects</a></li>
                    <li><a href="{{ route('home') }}" class="hover:text-gray-900">Sound Effects</a></li>
                    <li><a href="{{ route('home') }}" class="hover:text-gray-900">Photos</a></li>
                    <li><a href="{{ route('home') }}" class="hover:text-gray-900">Illustrations</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-sm font-semibold text-gray-900">Finance</h4>
                <ul class="mt-3 space-y-2 text-sm text-gray-600">
                    <li><a href="{{ route('withdraw') }}" class="hover:text-gray-900">Withdraw</a></li>
                    <li><a href="{{ route('home') }}" class="hover:text-gray-900">Editorial</a></li>
                    <li><a href="{{ route('home') }}" class="hover:text-gray-900">Archival</a></li>
                    <li><a href="{{ route('home') }}" class="hover:text-gray-900">Free Media</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-sm font-semibold text-gray-900">Buyer Resources</h4>
                <ul class="mt-3 space-y-2 text-sm text-gray-600">
                    <li><a href="{{ route('sponsored-referrals') }}" class="hover:text-gray-900">Hire a marketer</a>
                    </li>
                    <li><a href="{{ route('home') }}" class="hover:text-gray-900">Best price guarantee</a></li>
                    <li><a href="{{ route('home') }}" class="hover:text-gray-900">Our Licenses</a></li>
                    <li><a href="{{ route('home') }}" class="hover:text-gray-900">Credit packs</a></li>
                    <li><a href="{{ route('home') }}" class="hover:text-gray-900">Subscriptions</a></li>
                    <li><a href="{{ route('home') }}" class="hover:text-gray-900">Enterprise</a></li>
                    <li><a href="{{ route('home') }}" class="hover:text-gray-900">Free project help</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-sm font-semibold text-gray-900">Community</h4>
                <ul class="mt-3 space-y-2 text-sm text-gray-600">
                    <li><a href="{{ route('team') }}" class="hover:text-gray-900">Refer & Earn</a></li>
                    <li><a href="{{ route('home') }}" target="_blank" class="hover:text-gray-900">Blog</a></li>
                    <li><a href="{{ route('home') }}" target="_blank" class="hover:text-gray-900">Facebook</a></li>
                    <li><a href="{{ route('home') }}" target="_blank" class="hover:text-gray-900">Instagram</a></li>
                    <li><a href="{{ route('home') }}" target="_blank" class="hover:text-gray-900">Twitter</a></li>
                    <li><a href="{{ route('home') }}" target="_blank" class="hover:text-gray-900">Youtube</a></li>
                    <li><a href="{{ route('home') }}" target="_blank" class="hover:text-gray-900">LinkedIn</a></li>
                </ul>
            </div>
        </div>

        <div
            class="mt-10 flex flex-col gap-3 border-t border-gray-200 pt-6 text-sm text-gray-600 md:flex-row md:items-center md:justify-between">
            <p>© {{ now()->year }} {{ config('app.name') }} Inc.</p>
            <div class="flex items-center gap-3">
                <a class="hover:text-gray-900" href="{{ route('home') }}">Your Privacy Rights</a>
                <span class="text-gray-300">•</span>
                <span>{{ config('app.name') }} is a Shutterstock brand</span>
            </div>
        </div>
    </div>
</footer>
