@component('layouts.app')
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-indigo-50/30">

        {{-- Hero --}}
        <section class="relative overflow-hidden bg-gradient-to-br from-indigo-900 via-indigo-600 to-violet-600 text-white">
            <div class="mx-auto max-w-4xl px-4 py-14 sm:px-6">
                <div class="flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.2em] text-white/90">
                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-full border-2 border-white/80 text-sm font-extrabold">&#9678;</span>
                    {{ config('app.name') }} &middot; Member Guide
                </div>
                <h1 class="mt-4 text-3xl font-bold tracking-tight sm:text-4xl">TimeBucks Summary &mdash; How It Works</h1>
                <p class="mt-3 max-w-2xl text-white/90">
                    Everything a member needs to know: how to register, how to watch and earn, how pause/resume
                    works, and the exact minimum requirements to withdraw.
                </p>
            </div>
        </section>

        <div class="mx-auto max-w-4xl space-y-10 px-4 py-10 sm:px-6">

            {{-- 1. REGISTRATION --}}
            <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
                <h2 class="flex flex-col border-l-4 border-violet-500 pl-3">
                    <span class="text-[11px] font-bold uppercase tracking-[0.16em] text-gray-400">Step 1</span>
                    <span class="text-lg font-bold text-indigo-700">Creating your account (Registration)</span>
                </h2>
                <ol class="mt-4 space-y-2">
                    @foreach ([
                        'Go to the website and click <strong>Register / Sign up</strong>.',
                        'Fill in the short form: <strong>Full name</strong>, <strong>Email address</strong>, <strong>Password</strong> (at least 8 characters) and <strong>Confirm password</strong>.',
                        'Tick the <strong>Terms &amp; Privacy</strong> box.',
                        'If a friend sent you an invite link (it ends with <code class="rounded bg-gray-900 px-1.5 py-0.5 text-xs text-white">?ref=…</code>), the <strong>referral code is filled in for you automatically</strong>. Otherwise you can leave it blank.',
                        'Click <strong>Create account</strong>.',
                    ] as $i => $step)
                        <li class="flex gap-3">
                            <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-indigo-600 to-violet-600 text-xs font-bold text-white">{{ $i + 1 }}</span>
                            <span class="text-sm text-gray-700">{!! $step !!}</span>
                        </li>
                    @endforeach
                </ol>

                <div class="mt-5 rounded-xl border border-indigo-200 bg-gradient-to-br from-indigo-50 to-violet-50 p-4">
                    <p class="text-sm font-semibold text-gray-900">What happens right after you register</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-gray-700">
                        <li>You are <strong>logged in immediately</strong> &mdash; no waiting for an email.</li>
                        <li>You are taken <strong>straight to a video</strong> so you can start earning right away.</li>
                        <li>You get your own <strong>8-digit invite code</strong> for referrals.</li>
                        <li>Your <strong>country and language</strong> are detected automatically from your connection/browser.</li>
                    </ul>
                </div>

                <p class="mt-4 text-xs text-gray-500">
                    <strong>No email verification and no ID/KYC is required</strong> to use the site. The only required
                    fields are name, email and password.
                </p>
            </section>

            {{-- 2. LOGIN --}}
            <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
                <h2 class="flex flex-col border-l-4 border-violet-500 pl-3">
                    <span class="text-[11px] font-bold uppercase tracking-[0.16em] text-gray-400">Step 2</span>
                    <span class="text-lg font-bold text-indigo-700">Signing in</span>
                </h2>
                <ul class="mt-4 list-disc space-y-1.5 pl-5 text-sm text-gray-700">
                    <li>Log in with your <strong>email</strong> and <strong>password</strong> (tick &ldquo;Remember me&rdquo; to stay signed in).</li>
                    <li>Forgot it? Use the <strong>Forgot password</strong> link to reset by email.</li>
                    <li>For security, after <strong>5 wrong attempts</strong> the login is temporarily locked.</li>
                </ul>
            </section>

            {{-- 3. WATCHING --}}
            <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
                <h2 class="flex flex-col border-l-4 border-violet-500 pl-3">
                    <span class="text-[11px] font-bold uppercase tracking-[0.16em] text-gray-400">Step 3</span>
                    <span class="text-lg font-bold text-indigo-700">Watching videos</span>
                </h2>
                <p class="mt-4 text-sm text-gray-700">
                    Open any video &mdash; after you register you are dropped onto one, and you can pick any video from the
                    site thereafter. Videos play in the page like a normal embedded player.
                </p>

                <div class="mt-4 rounded-xl border border-green-200 bg-gradient-to-br from-green-50 to-lime-50 p-4">
                    <p class="text-sm text-gray-800">
                        <strong>You earn $0.75 for every minute you watch.</strong> The counter starts the moment the video
                        plays. Every watched second counts &mdash; there is <strong>no minimum watch time</strong> per video
                        and <strong>no cooldown</strong> between videos.
                    </p>
                </div>

                <h3 class="mt-6 text-sm font-semibold text-gray-900">Pausing and resuming</h3>
                <ul class="mt-2 list-disc space-y-1.5 pl-5 text-sm text-gray-700">
                    <li><strong>To pause:</strong> press the player&rsquo;s pause button (or the <code class="rounded bg-gray-900 px-1.5 py-0.5 text-xs text-white">Space</code> / <code class="rounded bg-gray-900 px-1.5 py-0.5 text-xs text-white">K</code> key). A dark overlay appears with a <strong>&ldquo;Continue&rdquo;</strong> button.</li>
                    <li><strong>While paused the timer stops</strong> &mdash; no earnings are added while a video is paused.</li>
                    <li><strong>To resume:</strong> click <strong>&ldquo;Continue&rdquo;</strong> or <strong>anywhere on the overlay</strong>. The video plays on and the timer restarts immediately.</li>
                    <li>You can pause and resume as often as you like &mdash; your earned time is kept.</li>
                </ul>

                <h3 class="mt-6 text-sm font-semibold text-gray-900">How earnings are saved</h3>
                <ul class="mt-2 list-disc space-y-1.5 pl-5 text-sm text-gray-700">
                    <li>Your watch time is sent to your account <strong>every 30 seconds</strong> and again when the video ends, so your balance updates live on screen.</li>
                </ul>
            </section>

            {{-- 4. EARN / REFER --}}
            <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
                <h2 class="flex flex-col border-l-4 border-violet-500 pl-3">
                    <span class="text-[11px] font-bold uppercase tracking-[0.16em] text-gray-400">Step 4</span>
                    <span class="text-lg font-bold text-indigo-700">How you earn &amp; invite friends</span>
                </h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-xl border border-gray-200 p-4">
                        <h3 class="text-sm font-semibold text-gray-900">Earning</h3>
                        <ul class="mt-2 list-disc space-y-1.5 pl-5 text-sm text-gray-700">
                            <li><strong>$0.75 per minute</strong> of video watched.</li>
                            <li>Balance builds up live and can be withdrawn once you meet the requirements below.</li>
                        </ul>
                    </div>
                    <div class="rounded-xl border border-gray-200 p-4">
                        <h3 class="text-sm font-semibold text-gray-900">Referrals (invites)</h3>
                        <ul class="mt-2 list-disc space-y-1.5 pl-5 text-sm text-gray-700">
                            <li>Share your invite link: <code class="rounded bg-gray-900 px-1.5 py-0.5 text-xs text-white">…/register?ref=YOURCODE</code>.</li>
                            <li>You earn <strong>20% of everything your referrals earn</strong> from watching &mdash; passive income.</li>
                            <li>A referral counts as <strong>completed</strong> as soon as the person you invited watches any video.</li>
                        </ul>
                    </div>
                </div>
            </section>

            {{-- 5. WITHDRAW --}}
            <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
                <h2 class="flex flex-col border-l-4 border-violet-500 pl-3">
                    <span class="text-[11px] font-bold uppercase tracking-[0.16em] text-gray-400">Step 5</span>
                    <span class="text-lg font-bold text-indigo-700">Minimum requirements to withdraw</span>
                </h2>
                <div class="mt-4 rounded-xl border border-amber-300 bg-gradient-to-br from-amber-50 to-yellow-50 p-4">
                    <p class="text-sm text-gray-800">
                        <span class="text-2xl font-extrabold text-indigo-700">$750</span> is the minimum withdrawal. You must meet
                        <strong>all three</strong> targets below (all are shown live on your dashboard):
                    </p>
                    <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-gray-700">
                        <li><strong>750 minutes</strong> of your own watch time</li>
                        <li><strong>15 direct referrals</strong> (people you invited)</li>
                        <li><strong>1,500 minutes</strong> of combined watch time from your team</li>
                    </ul>
                    <p class="mt-2 text-xs text-gray-500">In addition, at least <strong>10 of your referrals must be active viewers</strong> (people who have actually watched).</p>
                </div>

                <h3 class="mt-6 text-sm font-semibold text-gray-900">Amount limits</h3>
                <ul class="mt-2 list-disc space-y-1.5 pl-5 text-sm text-gray-700">
                    <li><strong>Minimum:</strong> $750 USD &nbsp;&middot;&nbsp; <strong>Maximum per withdrawal:</strong> $3,000 USD</li>
                    <li>Every payout method uses the $750 minimum. Some methods have a lower ceiling of their own (see below).</li>
                    <li>There is <strong>no separate daily or weekly limit</strong> &mdash; the $3,000 cap applies per withdrawal.</li>
                </ul>

                <h3 class="mt-6 text-sm font-semibold text-gray-900">Payout methods &amp; their limits (USD)</h3>
                <div class="mt-3 overflow-x-auto">
                    <table class="w-full border-collapse text-sm">
                        <thead>
                            <tr class="bg-gray-50 text-[11px] uppercase tracking-wide text-gray-500">
                                <th class="border-b border-gray-200 px-3 py-2.5 text-left font-semibold">Method / family</th>
                                <th class="border-b border-gray-200 px-3 py-2.5 text-right font-semibold">Minimum</th>
                                <th class="border-b border-gray-200 px-3 py-2.5 text-right font-semibold">Maximum</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700">
                            @foreach ([
                                ['Bank Transfer', '750', '3,000'],
                                ['Card (incl. credit card)', '750', '3,000'],
                                ['Cryptocurrency (13 coins)', '750', '3,000'],
                                ['Wallet', '750', '3,000'],
                                ['Mobile money (general)', '750', '1,000'],
                                ['M-PESA / M-Paisa', '750', '1,900'],
                                ['Paytm', '750', '2,500'],
                                ['Easypaisa', '750', '1,800'],
                                ['Yape', '750', '1,300'],
                                ['Chipper', '750', '1,200'],
                                ['Whish Money / Vodacom', '750', '1,000'],
                                ['bKash (special rail)', '378–420', '420'],
                                ['eZcash (special rail)', '77–85', '85'],
                            ] as [$method, $min, $max])
                                <tr class="even:bg-slate-50/60">
                                    <td class="border-b border-gray-100 px-3 py-2">{{ $method }}</td>
                                    <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ $min }}</td>
                                    <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ $max }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <p class="mt-4 text-sm text-gray-700">
                    Popular payout options include
                    @foreach (['Bank Transfer', 'GCash', 'PayPal', 'Binance', 'USDT (Tron)', 'Bitcoin', 'Airtel Money', 'M-PESA', 'MTN', 'EcoCash', 'bKash', 'eSewa'] as $tag)
                        <span class="mr-1 mb-1 inline-block rounded-full border border-indigo-200 bg-indigo-50 px-2.5 py-0.5 text-[11px] font-semibold text-indigo-700">{{ $tag }}</span>
                    @endforeach
                    &mdash; over 40 methods in total, paid out in your local currency where available.
                </p>

                <p class="mt-4 text-xs text-gray-500">
                    Tip: your dashboard shows your progress toward the three targets (watch minutes, invites, team
                    minutes) so you always know how close you are to withdrawing.
                </p>
            </section>

            {{-- 6. OTHER --}}
            <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
                <h2 class="flex flex-col border-l-4 border-violet-500 pl-3">
                    <span class="text-[11px] font-bold uppercase tracking-[0.16em] text-gray-400">Also</span>
                    <span class="text-lg font-bold text-indigo-700">Other features</span>
                </h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-xl border border-gray-200 p-4">
                        <h3 class="text-sm font-semibold text-gray-900">Community chat</h3>
                        <ul class="mt-2 list-disc space-y-1.5 pl-5 text-sm text-gray-700">
                            <li>A live chatroom where you talk with other members and on-duty support.</li>
                            <li>Messages are <strong>automatically translated</strong> into your language &mdash; use the <em>Original</em> toggle to see the source text.</li>
                        </ul>
                    </div>
                    <div class="rounded-xl border border-gray-200 p-4">
                        <h3 class="text-sm font-semibold text-gray-900">Comments</h3>
                        <ul class="mt-2 list-disc space-y-1.5 pl-5 text-sm text-gray-700">
                            <li>Leave a comment under any video (your first name is shown).</li>
                            <li>Your comment appears immediately alongside others.</li>
                        </ul>
                    </div>
                    <div class="rounded-xl border border-gray-200 p-4">
                        <h3 class="text-sm font-semibold text-gray-900">Support desk</h3>
                        <ul class="mt-2 list-disc space-y-1.5 pl-5 text-sm text-gray-700">
                            <li>Open a ticket with a subject and message; attach up to <strong>10 files</strong> (5MB each; jpg/png/pdf/mp4).</li>
                            <li>Only <strong>one open ticket</strong> at a time, and up to <strong>3 messages</strong> before support replies.</li>
                        </ul>
                    </div>
                    <div class="rounded-xl border border-gray-200 p-4">
                        <h3 class="text-sm font-semibold text-gray-900">Language &amp; currency</h3>
                        <ul class="mt-2 list-disc space-y-1.5 pl-5 text-sm text-gray-700">
                            <li><strong>38 languages</strong>, detected from your browser and changeable in Profile.</li>
                            <li>Amounts are held in <strong>USD</strong> and shown in your <strong>local currency</strong> where available.</li>
                        </ul>
                    </div>
                </div>
            </section>

            <p class="text-xs text-gray-500">
                This guide reflects how TimeBucks works for members and is kept for support reference. Figures such as
                earning rate, minimums and limits are the site&rsquo;s live rules.
            </p>
        </div>
    </div>
@endcomponent
