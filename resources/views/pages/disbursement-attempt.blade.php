@component('layouts.app')
    <style>
        .disbursement-attempt-page {
            --attempt-bg: #f4f7fb;
            --attempt-card: rgba(255, 255, 255, 0.88);
            --attempt-border: rgba(148, 163, 184, 0.22);
            --attempt-copy: #0f172a;
            --attempt-muted: #64748b;
            --attempt-soft: #e2e8f0;
            --attempt-accent: #b86a2f;
            --attempt-accent-soft: #f5e7db;
            --attempt-teal: #127c8a;
            --attempt-teal-soft: #d9f0f2;
            --attempt-success: #169c5b;
            --attempt-surface: #f8fafc;
        }

        .attempt-shell {
            background-image:
                radial-gradient(circle at top left, rgba(184, 106, 47, 0.10), transparent 26rem),
                radial-gradient(circle at top right, rgba(18, 124, 138, 0.12), transparent 24rem),
                linear-gradient(180deg, rgba(255, 255, 255, 0.65), rgba(255, 255, 255, 0.4));
        }

        .attempt-glass {
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
        }

        .attempt-ring {
            position: relative;
            isolation: isolate;
        }

        .attempt-ring-live {
            animation: attemptFloat 5.8s ease-in-out infinite;
        }

        .attempt-ring-live::before {
            content: "";
            position: absolute;
            inset: -0.85rem;
            border-radius: 9999px;
            background:
                conic-gradient(from 0deg,
                    rgba(18, 124, 138, 0),
                    rgba(18, 124, 138, 0.20),
                    rgba(184, 106, 47, 0.16),
                    rgba(18, 124, 138, 0));
            filter: blur(14px);
            opacity: 0.85;
            animation: attemptOrbit 9s linear infinite;
            z-index: -1;
        }

        .attempt-ring::after {
            content: "";
            position: absolute;
            inset: 1.35rem;
            border-radius: 9999px;
            background:
                radial-gradient(circle at top, rgba(255, 255, 255, 0.95), rgba(248, 250, 252, 0.96)),
                var(--attempt-surface);
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.9),
                0 18px 40px rgba(15, 23, 42, 0.08);
            z-index: 0;
        }

        .attempt-ring-live [data-pie] {
            transition: transform 220ms ease-out, box-shadow 220ms ease-out;
            box-shadow: 0 18px 36px rgba(18, 124, 138, 0.18);
        }

        .attempt-ring-live [data-pie].attempt-pie-tick {
            animation: attemptRingPop 0.55s ease;
        }

        .attempt-ring-live [data-attempt-countdown-status] {
            animation: attemptBadgePulse 2.4s ease-in-out infinite;
        }

        .attempt-ring-live [data-attempt-countdown] {
            transform-origin: center;
            text-shadow: 0 10px 24px rgba(15, 23, 42, 0.12);
        }

        .attempt-ring-live [data-attempt-countdown].attempt-tick {
            animation: attemptTickFlash 0.55s ease;
        }

        .attempt-dot {
            animation: attemptPulse 1.8s ease-in-out infinite;
        }

        .attempt-disbursement-card {
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(14, 116, 144, 0.18);
            background:
                linear-gradient(135deg, rgba(15, 23, 42, 0.95), rgba(17, 94, 89, 0.92)),
                linear-gradient(180deg, rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0.02));
            color: white;
        }

        .attempt-disbursement-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(100deg,
                    rgba(255, 255, 255, 0) 10%,
                    rgba(255, 255, 255, 0.16) 50%,
                    rgba(255, 255, 255, 0) 90%);
            transform: translateX(-120%);
            animation: attemptSweep 3.1s linear infinite;
            pointer-events: none;
        }

        .attempt-loader-dot {
            height: 0.6rem;
            width: 0.6rem;
            border-radius: 9999px;
            background: linear-gradient(135deg, #fbbf24, #fde68a);
            box-shadow: 0 0 0 0 rgba(251, 191, 36, 0.35);
            animation: attemptLoaderDot 1.2s ease-in-out infinite;
        }

        .attempt-loader-dot:nth-child(2) {
            animation-delay: 0.16s;
        }

        .attempt-loader-dot:nth-child(3) {
            animation-delay: 0.32s;
        }

        .attempt-loader-bar {
            position: relative;
            overflow: hidden;
        }

        .attempt-loader-bar::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 35%;
            border-radius: inherit;
            background: linear-gradient(90deg, rgba(251, 191, 36, 0.3), rgba(253, 230, 138, 0.95));
            animation: attemptLoaderBar 1.8s ease-in-out infinite;
        }

        .workflow-board {
            background:
                radial-gradient(circle at top right, rgba(56, 189, 248, 0.10), transparent 20rem),
                radial-gradient(circle at bottom left, rgba(45, 212, 191, 0.08), transparent 24rem),
                linear-gradient(135deg, #374061 0%, #2b3150 100%);
        }

        .workflow-arrow {
            position: relative;
            height: 4.9rem;
        }

        .workflow-arrow-track {
            clip-path: polygon(0 0, 91% 0, 100% 50%, 91% 100%, 0 100%, 6% 50%);
        }

        .workflow-arrow-progress {
            clip-path: polygon(0 0, calc(100% - 1.9rem) 0, 100% 50%, calc(100% - 1.9rem) 100%, 0 100%, 1.5rem 50%);
        }

        .workflow-mobile-rail {
            position: relative;
        }

        .workflow-mobile-line {
            position: absolute;
            left: 0.95rem;
            top: 0.5rem;
            bottom: 0.5rem;
            width: 1px;
            background: rgba(148, 163, 184, 0.35);
        }

        .workflow-mobile-fill {
            position: absolute;
            left: 0.95rem;
            top: 0.5rem;
            width: 1px;
            background: linear-gradient(180deg, rgba(45, 212, 191, 0.95), rgba(56, 189, 248, 0.95));
        }

        .current-modal-card a {
            color: inherit;
            font-weight: 600;
            text-decoration: underline;
            text-underline-offset: 0.18em;
        }

        .current-modal-card [data-countdown] {
            font-weight: 700;
        }

        @keyframes attemptPulse {

            0%,
            100% {
                transform: scale(1);
                opacity: 1;
            }

            50% {
                transform: scale(1.18);
                opacity: 0.72;
            }
        }

        @keyframes attemptOrbit {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        @keyframes attemptFloat {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-4px);
            }
        }

        @keyframes attemptBadgePulse {

            0%,
            100% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(184, 106, 47, 0);
            }

            50% {
                transform: scale(1.04);
                box-shadow: 0 0 0 0.45rem rgba(184, 106, 47, 0.12);
            }
        }

        @keyframes attemptTickFlash {
            0% {
                transform: scale(0.97);
                opacity: 0.72;
            }

            50% {
                transform: scale(1.03);
                opacity: 1;
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        @keyframes attemptRingPop {
            0% {
                transform: scale(0.985);
            }

            50% {
                transform: scale(1.01);
            }

            100% {
                transform: scale(1);
            }
        }

        @keyframes attemptSweep {
            from {
                transform: translateX(-120%);
            }

            to {
                transform: translateX(120%);
            }
        }

        @keyframes attemptLoaderDot {

            0%,
            100% {
                transform: translateY(0) scale(0.95);
                box-shadow: 0 0 0 0 rgba(251, 191, 36, 0);
            }

            50% {
                transform: translateY(-4px) scale(1.08);
                box-shadow: 0 0 0 0.45rem rgba(251, 191, 36, 0.12);
            }
        }

        @keyframes attemptLoaderBar {
            0% {
                transform: translateX(-100%);
            }

            50% {
                transform: translateX(90%);
            }

            100% {
                transform: translateX(220%);
            }
        }
    </style>

    {{-- {{ $data['workflowStage'] }} --}}
    @php
        $attemptAnimationWindowSeconds = 10 * 60;
        $modalDisplayWindowSeconds = 2 * 60;
        $cycleElapsedSeconds = $data['hasScheduledAttempt']
            ? max(0, $data['totalWindowSeconds'] - $data['secondsRemaining'])
            : 0;
        $isAttemptingDisbursement =
            $data['hasScheduledAttempt'] &&
            ($data['completedCycles'] ?? 0) > 0 &&
            $cycleElapsedSeconds < $attemptAnimationWindowSeconds;
        $isModalDisplayWindow =
            $data['hasScheduledAttempt'] &&
            ($data['completedCycles'] ?? 0) > 0 &&
            $cycleElapsedSeconds >= $attemptAnimationWindowSeconds &&
            $cycleElapsedSeconds < $attemptAnimationWindowSeconds + $modalDisplayWindowSeconds;
        $attemptAnimationRemaining = max(0, $attemptAnimationWindowSeconds - $cycleElapsedSeconds);
        $attemptAnimationLabel = sprintf(
            '%02dm %02ds',
            (int) floor($attemptAnimationRemaining / 60),
            $attemptAnimationRemaining % 60,
        );
        $progressStatus = !$data['hasScheduledAttempt']
            ? 'Pending schedule'
            : ($isAttemptingDisbursement
                ? 'Attempting disbursement'
                : 'Countdown active');
        $moduleDescriptions = [
            'Watch-Time Review' =>
                'Your payout is waiting for the minimum personal watch-time requirement to be completed.',
            'Referral Review' => 'Your payout is paused until the direct referral threshold has been satisfied.',
            'Team Watch-Time Review' =>
                'The system is waiting for your referral network to reach the required team watch-time target.',
            'Active Viewer Review' =>
                'The final referral engagement check is still in progress before disbursement can proceed.',
            'Withdrawal Tracking' =>
                'A tracked payout window is active while the system completes the remaining clearance cycle.',
            // 'Disbursement Window' =>
            //     'Your account is in the active payout window and the next payment attempt has been scheduled.',
        ];
        $stageDescription =
            $moduleDescriptions[$data['currentModule']] ??
            'Your payout timeline will continue to update as the system processes the next attempt.';
        $latestWithdrawalLabel = $data['latestWithdrawal']
            ? $data['latestWithdrawal']->date . ' at ' . $data['latestWithdrawal']->time
            : 'No withdrawal request yet';
        $timelineStep = !$data['hasScheduledAttempt'] ? 1 : ($isAttemptingDisbursement ? 3 : 2);
        $initialAngle = max(0, min(360, 360 * ($data['elapsedPercent'] / 100)));
        $nextAttemptHeadline = !$data['hasScheduledAttempt']
            ? 'A 24-hour retry schedule will appear here after your next withdrawal.'
            : ($isAttemptingDisbursement
                ? 'The system is attempting disbursement during this 10-minute verification window.'
                : 'The next payout attempt is counting down from your latest withdrawal.');
        $countdownStatusLabel = !$data['hasScheduledAttempt']
            ? 'Pending'
            : ($isAttemptingDisbursement
                ? 'Attempting now'
                : 'Live countdown');
        $countdownModeLabel = $isAttemptingDisbursement ? '10-minute attempt window' : '24-hour retry timer';
        $countdownDisplay = !$data['hasScheduledAttempt']
            ? 'Awaiting schedule'
            : ($isAttemptingDisbursement
                ? $attemptAnimationLabel
                : $data['nextAttemptAtText']);
        $workflowStep = $data['workflowStage'];
        $workflowProgressWidth = [1 => '18%', 2 => '41%', 3 => '66%', 4 => '92%'][$workflowStep] ?? '18%';
        $workflowMobileFillHeight = [1 => '10%', 2 => '38%', 3 => '68%', 4 => '96%'][$workflowStep] ?? '10%';
        $workflowCards = [
            1 => [
                'show' => $data['workflowStage'] >= 1,
                'statusLabel' => $data['workflowStage'] === 1 ? 'CURRENT' : 'COMPLETED',
                'badge' => 'Withdraw',
                'badgeClass' => 'bg-gradient-to-r from-cyan-400 to-teal-400 text-slate-950',
                'details' => [
                    'Withdrawal of $' . number_format($data['totalWithdrawalAmount'], 2) . ' USD is on file.',
                    'Withdrawal ID: ' . $data['withdrawalId'],
                    'Method: ' . $data['withdrawalMethod'],
                    'Account ID: ' . $data['accountId'],
                ],
                'footer' =>
                    'The payout journey starts once a withdrawal request of at least $' .
                    number_format($data['minimumWithdrawalAmount'], 0) .
                    ' USD is recorded.',
            ],
            2 => [
                'show' => $data['workflowStage'] >= 2,
                'statusLabel' => $data['workflowStage'] === 2 ? 'CURRENT' : 'COMPLETED',
                'badge' => 'Minimum Requirements',
                'badgeClass' => 'bg-gradient-to-r from-[#1f1f24] to-[#3f2e16] text-white',
                'details' => [
                    'Minimum invites: 15',
                    'Current invites: ' . number_format($data['metrics']['referralCount']),
                    'Minimum watch-time: 350 minutes',
                    'Current watch-time: ' . number_format($data['metrics']['watchMinutes']) . ' minutes',
                ],
                'footer' =>
                    'Referral watch-time: ' .
                    number_format($data['metrics']['referralWatchMinutes']) .
                    ' minutes. Active viewers: ' .
                    number_format($data['metrics']['activeViewerCount']) .
                    '.',
            ],
            3 => [
                'show' => $data['workflowStage'] >= 3,
                'statusLabel' => $data['workflowStage'] === 3 ? 'CURRENT' : 'COMPLETED',
                'badge' => 'Verification',
                'badgeClass' => 'bg-gradient-to-r from-[#151515] to-[#b88b2f] text-white',
                'details' => [
                    // 'Current status: ' . $data['currentStatus'],
                    // 'Module under review: ' . $data['currentModule'],
                    // 'Latest request: ' . $latestWithdrawalLabel,
                    // 'Schedule status: ' .
                    // ($data['hasScheduledAttempt'] ? 'Timed window assigned' : 'Awaiting payout window'),
                    "Detail confirmations.
Withdrawal class
categorization.
Withdrawal plan.",
                ],
                'footer' => 'Verification confirms the present payout stage before disbursement can continue.',
            ],
            4 => [
                'show' => $data['workflowStage'] >= 4,
                'statusLabel' => $data['workflowStage'] === 4 ? 'CURRENT' : 'COMPLETED',
                'badge' => 'Disbursement',
                'badgeClass' => 'bg-gradient-to-r from-[#141414] to-[#d39e2c] text-white',
                'details' => [
                    // $data['hasScheduledAttempt']
                    //     ? 'Next release slot: ' . $data['nextAttemptAtText']
                    //     : 'Next release slot will appear after verification.',
                    'Disbursement and release of funds.
Confirmation of withdraw methods.
Government regulations on released
funds.',
                    'Any other final check.
Automated payment disbursement
attemts in every 24 hours',
                ],
                'footer' =>
                    'The last stage aiming at
release of funds to you.
counter-check the
information provided. Next disbursement trial
to be done at: ' . $data['nextAttemptAtText'],
            ],
        ];
    @endphp

    <div class="disbursement-attempt-page min-h-screen py-8 sm:py-10">
        <div class="attempt-shell mx-auto max-w-7xl rounded-[2rem] px-3 py-4 sm:px-6 sm:py-6 lg:px-8">
            <section
                class="attempt-glass overflow-hidden rounded-[2rem] border border-[var(--attempt-border)] bg-[var(--attempt-card)] shadow-[0_30px_80px_rgba(15,23,42,0.10)]">
                @if ($data['activeModal'] || $data['hasScheduledAttempt'])
                    <div class="border-b border-slate-200/70 px-4 py-5 sm:px-8 sm:py-6 lg:px-10 {{ !$isAttemptingDisbursement && !$isModalDisplayWindow ? 'hidden' : '' }}"
                        data-notice-shell>



                        <section
                            class="attempt-disbursement-card rounded-[1.5rem] p-5 shadow-sm sm:p-6 {{ $isAttemptingDisbursement ? '' : 'hidden' }}"
                            data-attempting-notice>
                            <div class="relative z-10">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <div>
                                        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-cyan-100/80">
                                            Attempting disbursement
                                        </p>
                                        <h3 class="mt-2 text-xl font-semibold text-white">The system is processing this
                                            payout cycle</h3>
                                    </div>

                                    <span
                                        class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.16em] text-amber-100">
                                        <span class="attempt-loader-dot"></span>
                                        <span class="attempt-loader-dot"></span>
                                        <span class="attempt-loader-dot"></span>
                                    </span>
                                </div>

                                <p class="mt-5 max-w-2xl text-sm leading-7 text-cyan-50/85">
                                    The platform is attempting disbursement for your latest withdrawal. Please allow this
                                    10-minute verification window to finish before the next payout notice is shown.
                                </p>

                                <div class="mt-5 grid gap-4 sm:grid-cols-[1fr_auto] sm:items-end">
                                    <div>
                                        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-cyan-100/70">
                                            Attempt window
                                        </p>
                                        <p class="mt-2 text-2xl font-semibold text-white" data-attempting-countdown>
                                            {{ $attemptAnimationLabel }}
                                        </p>
                                    </div>

                                    <div
                                        class="rounded-2xl border border-white/10 bg-white/8 px-4 py-3 text-sm text-cyan-50/85">
                                        Disbursement is being attempted now.
                                    </div>
                                </div>

                                <div class="attempt-loader-bar mt-5 h-2 rounded-full bg-white/10"></div>
                            </div>
                        </section>

                        <section
                            class="current-modal-card rounded-[1.5rem] border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6 {{ !$isModalDisplayWindow ? 'hidden' : '' }}"
                            data-static-modal>
                            <div>
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">
                                        Notice
                                    </p>
                                    <h3 class="mt-2 text-xl font-semibold text-slate-900">Live payout notice</h3>
                                </div>
                            </div>

                            <div class="mt-5 rounded-[1.35rem] border p-4 sm:p-5" data-static-modal-card
                                @if ($data['activeModal']) style="border-color: {{ $data['activeModal']['colors']['border'] }}; color: {{ $data['activeModal']['colors']['text'] }}; background: {{ $data['activeModal']['colors']['background'] }};" @endif>
                                <div class="space-y-2 text-sm leading-7" data-current-modal>
                                    {!! $data['activeModal']['modalText'] ?? '' !!}
                                </div>
                            </div>
                        </section>
                    </div>
                @endif

                <div class="border-b border-slate-200/70 px-4 py-6 sm:px-8 sm:py-8 lg:px-10 lg:py-10">
                    <div class="flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                        <div class="max-w-3xl">
                            <div class="flex flex-wrap items-center gap-3">
                                {{-- <span
                                    class="inline-flex items-center gap-2 rounded-full border border-[var(--attempt-border)] bg-white/80 px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-[var(--attempt-muted)]">
                                    <span class="attempt-dot h-2 w-2 rounded-full bg-[var(--attempt-teal)]"></span>
                                    Payout Operations
                                </span> --}}

                                {{-- <span data-progress-status
                                    class="inline-flex rounded-full bg-[var(--attempt-accent-soft)] px-3 py-1 text-xs font-semibold text-[var(--attempt-accent)]">
                                    {{ $progressStatus }}
                                </span> --}}
                            </div>

                            <h1
                                class="mt-4 text-2xl font-semibold tracking-tight text-[var(--attempt-copy)] sm:mt-5 sm:text-4xl lg:text-[2.8rem]">
                                Disbursement Attempt
                            </h1>

                            {{-- <p class="mt-3 max-w-2xl text-sm leading-7 text-[var(--attempt-muted)] sm:mt-4 sm:text-lg">
                                Track the current payout phase, review the module under consideration, and see the next
                                scheduled disbursement time from one place.
                            </p> --}}
                        </div>

                        <div class="grid gap-3 sm:grid-cols-2 lg:min-w-[32rem] lg:grid-cols-3">
                            <div class="rounded-2xl border border-slate-200/80 bg-white/90 p-4 shadow-sm">
                                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">Payout
                                    amount</p>
                                <p class="mt-2 text-2xl font-semibold text-slate-900">
                                    ${{ number_format($data['totalWithdrawalAmount'], 2) }}
                                </p>
                                <p class="mt-1 text-sm text-slate-500">Confirmed withdrawal total</p>
                            </div>

                            <div class="rounded-2xl border border-slate-200/80 bg-white/90 p-4 shadow-sm">
                                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">Current
                                    status</p>
                                <p class="mt-2 text-base font-semibold text-slate-900">{{ $data['currentStatusLabel'] }}</p>
                                <p class="mt-1 text-sm text-slate-500">Latest payout state on file</p>
                            </div>

                            {{-- <div class="rounded-2xl border border-slate-200/80 bg-white/90 p-4 shadow-sm">
                                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">Latest
                                    request</p>
                                <p class="mt-2 text-base font-semibold text-slate-900">{{ $latestWithdrawalLabel }}</p>
                                <p class="mt-1 text-sm text-slate-500">Most recent withdrawal event</p>
                            </div> --}}
                        </div>
                    </div>
                </div>

                <div class="border-b border-slate-200/70 px-4 py-5 sm:px-8 sm:py-6 lg:px-10">
                    <section
                        class="workflow-board overflow-hidden rounded-[1.75rem] border border-slate-700/50 px-4 py-5 text-white shadow-[0_24px_60px_rgba(15,23,42,0.18)] sm:px-7 sm:py-7 lg:px-8 lg:py-8">
                        <div class="text-center">
                            <p
                                class="text-[10px] font-semibold uppercase tracking-[0.24em] text-slate-300 sm:text-[11px] sm:tracking-[0.34em]">
                                {{ strtoupper($data['user']->name) }}
                            </p>
                            <h2 class="mt-3 text-xl font-semibold tracking-tight text-white sm:text-3xl lg:text-[2.15rem]">
                                Withdrawal Processing And Disbursement
                            </h2>
                        </div>

                        <div class="mt-8 hidden xl:block">
                            <div class="grid grid-cols-4 gap-5">
                                @foreach ($workflowCards as $step => $card)
                                    @if ($card['show'])
                                        <div>
                                            <div class="min-h-[8rem] space-y-1.5 text-[13px] leading-5 text-slate-200/90">
                                                @foreach ($card['details'] as $detail)
                                                    <p>{{ $detail }}</p>
                                                @endforeach
                                            </div>
                                            <div class="mt-5">
                                                <span
                                                    class="{{ $card['badgeClass'] }} inline-flex rounded-full px-4 py-2 text-xs font-bold uppercase tracking-[0.22em] shadow-lg shadow-black/20">
                                                    {{ $card['badge'] }}
                                                </span>
                                                <div class="ml-6 mt-3 h-9 w-px border-l border-dashed border-cyan-300/70">
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>

                            <div class="workflow-arrow mt-2">
                                <div
                                    class="workflow-arrow-track absolute inset-0 bg-white/95 shadow-[inset_0_1px_0_rgba(255,255,255,0.6)]">
                                </div>
                                <div class="workflow-arrow-progress absolute inset-y-0 left-0 bg-gradient-to-r from-teal-400 via-cyan-400 to-[#2e9b8f]"
                                    style="width: {{ $workflowProgressWidth }}"></div>
                            </div>

                            <div class="mt-2 grid grid-cols-4 gap-5">
                                @foreach ($workflowCards as $step => $card)
                                    @php
                                        $statusLabel =
                                            $workflowStep > $step
                                                ? 'Completed'
                                                : ($workflowStep === $step
                                                    ? 'Current'
                                                    : 'Pending');
                                        $statusClass =
                                            $workflowStep > $step
                                                ? 'bg-emerald-400 text-slate-950'
                                                : ($workflowStep === $step
                                                    ? 'bg-cyan-400 text-slate-950'
                                                    : 'bg-orange-400 text-white');
                                    @endphp


                                    @if ($card['show'])
                                        <div>
                                            <div class="ml-6 h-9 w-px border-l border-dashed border-cyan-300/70"></div>
                                            <span
                                                class="{{ $statusClass }} inline-flex rounded-full px-4 py-2 text-xs font-bold uppercase tracking-[0.22em] shadow-lg shadow-black/20">
                                                {{ $statusLabel }}
                                            </span>
                                            <p class="mt-4 max-w-[15rem] text-[13px] leading-5 text-slate-300">
                                                {{ $card['footer'] }}
                                            </p>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>

                        <div class="mt-6 xl:hidden">
                            <div class="workflow-mobile-rail pl-11">
                                <div class="workflow-mobile-line"></div>
                                <div class="workflow-mobile-fill" style="height: {{ $workflowMobileFillHeight }}"></div>

                                @foreach ($workflowCards as $step => $card)
                                    @if ($card['show'])
                                        @php
                                            $statusLabel =
                                                $workflowStep > $step
                                                    ? 'Completed'
                                                    : ($workflowStep === $step
                                                        ? 'Current'
                                                        : 'Pending');
                                            $statusClass =
                                                $workflowStep > $step
                                                    ? 'bg-emerald-400 text-slate-950'
                                                    : ($workflowStep === $step
                                                        ? 'bg-cyan-400 text-slate-950'
                                                        : 'bg-orange-400 text-white');
                                            $stepClass =
                                                $workflowStep > $step
                                                    ? 'bg-emerald-400 text-slate-950 ring-emerald-200'
                                                    : ($workflowStep === $step
                                                        ? 'bg-cyan-400 text-slate-950 ring-cyan-200'
                                                        : 'bg-slate-700 text-white ring-slate-500');
                                        @endphp
                                        <article class="relative pb-4 last:pb-0">
                                            <span
                                                class="{{ $stepClass }} absolute -left-11 top-4 flex h-8 w-8 items-center justify-center rounded-full text-xs font-bold ring-4">
                                                {{ $step }}
                                            </span>

                                            <div class="rounded-[1.4rem] border border-white/10 bg-white/5 p-4">
                                                <div class="flex flex-wrap items-center justify-between gap-2">
                                                    <span
                                                        class="{{ $card['badgeClass'] }} inline-flex rounded-full px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.2em] sm:px-3.5 sm:py-2 sm:text-[11px]">
                                                        {{ $card['badge'] }}
                                                    </span>
                                                    <span
                                                        class="{{ $statusClass }} inline-flex rounded-full px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.18em] sm:text-[11px]">
                                                        {{ $card['statusLabel'] }}
                                                    </span>
                                                </div>

                                                <div class="mt-4 space-y-1.5 text-sm leading-6 text-slate-200/90">
                                                    @foreach ($card['details'] as $detail)
                                                        <p>{{ $detail }}</p>
                                                    @endforeach
                                                </div>

                                                <p class="mt-4 text-sm leading-6 text-slate-300">
                                                    {{ $card['footer'] }}
                                                </p>
                                            </div>
                                        </article>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </section>
                </div>

                <div class="grid gap-6 px-4 py-5 sm:px-8 sm:py-6 lg:grid-cols-[1.15fr_0.85fr] lg:px-10 lg:py-8"
                    data-disbursement-attempt>
                    <div class="space-y-6">
                        <section
                            class="overflow-hidden rounded-[1.75rem] border border-[var(--attempt-border)] bg-gradient-to-br from-slate-950 via-slate-900 to-[#15293a] text-white shadow-[0_24px_60px_rgba(15,23,42,0.24)]">
                            <div class="grid gap-6 px-4 py-5 sm:px-8 sm:py-6 lg:grid-cols-[1.1fr_0.9fr] lg:py-8">
                                {{-- <div>
                                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-300">
                                        Active Module
                                    </p>
                                    <h2 class="mt-3 text-2xl font-semibold tracking-tight text-white sm:text-3xl">
                                        {{ $data['currentModule'] }}
                                    </h2>
                                    <p class="mt-4 max-w-xl text-sm leading-7 text-slate-300 sm:text-base">
                                        {{ $stageDescription }}
                                    </p>
                                </div> --}}

                                <div class="grid gap-3">
                                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                                        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-300">
                                            Next payment attempt
                                        </p>
                                        <p class="mt-2 break-words text-base font-semibold text-white sm:text-lg"
                                            data-next-attempt>
                                            {{ $data['nextAttemptAtText'] }}
                                        </p>
                                    </div>

                                    {{-- <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                                        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-300">
                                            Guidance
                                        </p>
                                        <p class="mt-2 text-sm leading-6 text-slate-300">
                                            {{ $nextAttemptHeadline }}
                                        </p>
                                    </div> --}}
                                    {{--
                                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                                        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-300">
                                            Timer basis
                                        </p>
                                        <p class="mt-2 text-sm font-semibold text-white">
                                            {{ $data['latestRetryTransactionLabel'] }}
                                        </p>
                                        <p class="mt-1 text-sm leading-6 text-slate-300">
                                            @if ($data['latestRetryTransaction'])
                                                24-hour retry cycle is anchored to the latest withdrawal made on
                                                {{ $data['latestRetryTransactionAnchorAtText'] }}
                                            @else
                                                {{ $data['latestRetryTransactionAnchorAtText'] }}
                                            @endif
                                        </p>
                                    </div> --}}
                                </div>
                            </div>
                        </section>

                        {{-- <section class="grid gap-6 xl:grid-cols-[1fr_1fr]">
                            <div class="rounded-[1.5rem] border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">
                                            Processing timeline
                                        </p>
                                        <h3 class="mt-2 text-xl font-semibold text-slate-900">Current payout journey
                                        </h3>
                                    </div>

                                    <span
                                        class="inline-flex rounded-full bg-[var(--attempt-teal-soft)] px-3 py-1 text-xs font-semibold text-[var(--attempt-teal)]">
                                        Step {{ $timelineStep }} of 3
                                    </span>
                                </div>

                                <div class="mt-6 space-y-4">
                                    @foreach ([1 => ['title' => 'Requirements review', 'copy' => 'Eligibility rules, referral thresholds, and account conditions are checked.'], 2 => ['title' => 'Processing window', 'copy' => 'The payout window is opened and the next disbursement slot is scheduled.'], 3 => ['title' => 'Disbursement attempt', 'copy' => 'The system reaches the attempt window and tries to release the payout.']] as $step => $item)
                                        @php
                                            $isComplete = $timelineStep > $step;
                                            $isActive = $timelineStep === $step;
                                        @endphp
                                        <div class="flex gap-4">
                                            <div class="flex flex-col items-center">
                                                <div
                                                    class="{{ $isComplete ? 'bg-[var(--attempt-success)] text-white' : ($isActive ? 'bg-[var(--attempt-accent)] text-white' : 'bg-slate-100 text-slate-500') }} flex h-9 w-9 items-center justify-center rounded-full text-sm font-semibold">
                                                    {{ $step }}
                                                </div>
                                                @if ($step < 3)
                                                    <div class="mt-2 h-full w-px bg-slate-200"></div>
                                                @endif
                                            </div>

                                            <div class="pb-4">
                                                <p
                                                    class="{{ $isActive ? 'text-slate-900' : 'text-slate-700' }} text-base font-semibold">
                                                    {{ $item['title'] }}
                                                </p>
                                                <p class="mt-1 max-w-md text-sm leading-6 text-slate-500">
                                                    {{ $item['copy'] }}
                                                </p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div
                                class="rounded-[1.5rem] border border-slate-200/80 bg-[linear-gradient(180deg,rgba(248,250,252,0.95),rgba(255,255,255,0.95))] p-5 shadow-sm sm:p-6">
                                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">
                                    Operational notes
                                </p>
                                <h3 class="mt-2 text-xl font-semibold text-slate-900">What this page tells you</h3>

                                <div class="mt-6 space-y-4">
                                    <div class="rounded-2xl border border-slate-200 bg-white p-4">
                                        <p class="text-sm font-semibold text-slate-900">Current module</p>
                                        <p class="mt-1 text-sm leading-6 text-slate-500">
                                            The highlighted module reflects the stage currently affecting your payout
                                            timeline.
                                        </p>
                                    </div>

                                    <div class="rounded-2xl border border-slate-200 bg-white p-4">
                                        <p class="text-sm font-semibold text-slate-900">Scheduled attempt time</p>
                                        <p class="mt-1 text-sm leading-6 text-slate-500">
                                            The disbursement timer resets to 24 hours from the latest withdrawal and
                                            updates here in real time.
                                        </p>
                                    </div>

                                    <div class="rounded-2xl border border-slate-200 bg-white p-4">
                                        <p class="text-sm font-semibold text-slate-900">Current modal</p>
                                        <p class="mt-1 text-sm leading-6 text-slate-500">
                                            The same payout modal shown on your dashboard is mirrored here so you can
                                            see the latest notice on this page too.
                                        </p>
                                    </div>
                                </div>

                                <div class="mt-6 flex flex-wrap gap-3">
                                    <a href="{{ route('transactions') }}"
                                        class="inline-flex w-full items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800 sm:w-auto">
                                        View transactions
                                    </a>
                                    <a href="{{ route('withdrawalTrackingView') }}"
                                        class="inline-flex w-full items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 sm:w-auto">
                                        Open tracking
                                    </a>
                                </div>
                            </div>
                        </section> --}}
                    </div>

                    <aside class="space-y-6">
                        <section
                            class="rounded-[1.75rem] border border-slate-200/80 bg-[linear-gradient(180deg,#ffffff,rgba(248,250,252,0.98))] p-5 shadow-sm sm:p-7">
                            {{-- <div class="flex items-center justify-between gap-4">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">
                                        Live progress
                                    </p>
                                    <h3 class="mt-2 text-xl font-semibold text-slate-900">Countdown to next attempt
                                    </h3>
                                </div>

                                <span data-progress-status
                                    class="inline-flex rounded-full bg-[var(--attempt-accent-soft)] px-3 py-1 text-xs font-semibold text-[var(--attempt-accent)]">
                                    {{ $progressStatus }}
                                </span>
                            </div> --}}

                            <div class="mt-6 flex flex-col items-center sm:mt-8">
                                <div
                                    class="attempt-ring attempt-ring-live relative h-[15.5rem] w-[15.5rem] max-w-full sm:h-[18.5rem] sm:w-[18.5rem] lg:h-[21rem] lg:w-[21rem]">
                                    <div class="absolute inset-0 rounded-full" data-pie
                                        style="background: conic-gradient(from -90deg, var(--attempt-teal) 0deg {{ $initialAngle }}deg, var(--attempt-soft) {{ $initialAngle }}deg 360deg); box-shadow: inset 0 0 0 1px rgba(15, 23, 42, 0.04);">
                                    </div>

                                    <div
                                        class="absolute inset-[2.65rem] z-10 flex flex-col items-center justify-center px-2 text-center sm:inset-[3.4rem]">
                                        {{-- <span
                                            class="rounded-full bg-slate-100 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-500"
                                            data-attempt-countdown-status>
                                            {{ $countdownStatusLabel }}
                                        </span> --}}

                                        <p
                                            class="mt-4 text-[11px] font-semibold uppercase tracking-[0.18em] text-slate-500">
                                            Next disbursement attempt in
                                        </p>

                                        <p class="mt-2 break-words text-xl font-semibold tracking-tight text-slate-900 sm:text-3xl"
                                            data-attempt-countdown>
                                            {{ $countdownDisplay }}
                                        </p>

                                        {{-- <p class="mt-3 text-xs leading-5 text-slate-500 sm:text-sm sm:leading-6"
                                            data-attempt-countdown-caption>
                                            {{ $nextAttemptHeadline }}
                                        </p> --}}
                                    </div>
                                </div>

                                <div class="mt-6 grid w-full gap-3 sm:mt-8 sm:grid-cols-2">
                                    <div class="rounded-2xl border border-slate-200 bg-white p-4">
                                        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">
                                            Completed window
                                        </p>
                                        <p class="mt-2 text-2xl font-semibold text-slate-900" data-current-percent>
                                            {{ number_format($data['elapsedPercent'], 1) }}%
                                        </p>
                                        <p class="mt-1 text-sm text-slate-500">Processed so far</p>
                                    </div>

                                    <div class="rounded-2xl border border-slate-200 bg-white p-4">
                                        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">
                                            Remaining window
                                        </p>
                                        <p class="mt-2 text-2xl font-semibold text-slate-900" data-remaining-percent>
                                            {{ number_format($data['remainingPercent'], 1) }}%
                                        </p>
                                        <p class="mt-1 text-sm text-slate-500">Time still outstanding</p>
                                    </div>
                                </div>
                            </div>
                        </section>

                        {{-- <section class="rounded-[1.5rem] border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
                            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">Scheduled payout
                            </p>
                            <p class="mt-3 text-lg font-semibold text-slate-900">
                                Your disbursement of ${{ number_format($data['totalWithdrawalAmount'], 2) }} USD
                                is linked to a repeating 24-hour retry cycle from your latest withdrawal.
                            </p>
                            <p class="mt-4 text-sm leading-7 text-slate-500">
                                {{ $data['nextAttemptAtText'] }}
                            </p>

                            <div class="mt-5 space-y-3">
                                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">
                                        Latest withdrawal
                                    </p>
                                    <p class="mt-2 text-sm font-semibold text-slate-900">
                                        {{ $data['latestRetryTransactionLabel'] }}
                                    </p>
                                    <p class="mt-1 text-sm leading-6 text-slate-500">
                                        {{ $data['latestRetryTransactionAnchorAtText'] }}
                                    </p>
                                </div>

                                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">
                                        Retry rule
                                    </p>
                                    <p class="mt-2 text-sm leading-6 text-slate-600">
                                        Every retry opens a new 24-hour countdown from the latest withdrawal on your
                                        account.
                                    </p>
                                </div>
                            </div>
                        </section> --}}
                    </aside>
                </div>
            </section>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const root = document.querySelector('[data-disbursement-attempt]');
            if (!root) return;

            const state = @js([
    'secondsRemaining' => $data['secondsRemaining'],
    'totalWindowSeconds' => $data['totalWindowSeconds'],
    'nextAttemptAtText' => $data['nextAttemptAtText'],
    'nextAttemptAtIso' => $data['nextAttemptAtIso'],
    'completedCycles' => $data['completedCycles'],
    'attemptWindowSeconds' => $attemptAnimationWindowSeconds,
    'modalDisplayWindowSeconds' => $modalDisplayWindowSeconds,
    'hasScheduledAttempt' => $data['hasScheduledAttempt'],
]);

            const pie = root.querySelector('[data-pie]');
            const countdown = root.querySelector('[data-attempt-countdown]');
            const countdownStatus = root.querySelector('[data-attempt-countdown-status]');
            const countdownMode = root.querySelector('[data-attempt-countdown-mode]');
            const countdownCaption = root.querySelector('[data-attempt-countdown-caption]');
            const currentPercent = root.querySelector('[data-current-percent]');
            const remainingPercent = root.querySelector('[data-remaining-percent]');
            const nextAttempt = root.querySelector('[data-next-attempt]');
            const noticeShell = document.querySelector('[data-notice-shell]');
            const attemptingNotice = document.querySelector('[data-attempting-notice]');
            const staticModal = document.querySelector('[data-static-modal]');
            const staticModalCard = document.querySelector('[data-static-modal-card]');
            const staticModalContent = document.querySelector('[data-current-modal]');
            const attemptingCountdown = document.querySelector('[data-attempting-countdown]');
            const progressStatuses = document.querySelectorAll('[data-progress-status]');

            const totalWindowSeconds = Number(state.totalWindowSeconds || 0);
            const cycleWindowMs = 24 * 60 * 60 * 1000;
            let nextAttemptAt = state.nextAttemptAtIso ? new Date(state.nextAttemptAtIso) : null;
            let completedCycles = Number(state.completedCycles || 0);
            const attemptWindowSeconds = Number(state.attemptWindowSeconds || 600);
            const modalDisplayWindowSeconds = Number(state.modalDisplayWindowSeconds || 120);
            const modalRefreshUrl = new URL(window.location.href);
            modalRefreshUrl.searchParams.set('modal_only', '1');
            let hasStaticModalContent = Boolean(staticModalContent && staticModalContent.innerHTML.trim().length);
            let modalRefreshState = {
                cycle: hasStaticModalContent ? completedCycles : -1,
                loading: false,
            };

            const formatDuration = totalSeconds => {
                const days = Math.floor(totalSeconds / 86400);
                const hours = Math.floor((totalSeconds % 86400) / 3600);
                const minutes = Math.floor((totalSeconds % 3600) / 60);
                const seconds = totalSeconds % 60;

                return [days ? `${days}d` : null, `${hours.toString().padStart(2, '0')}h`,
                    `${minutes.toString().padStart(2, '0')}m`, `${seconds.toString().padStart(2, '0')}s`
                ].filter(Boolean).join(' ');
            };

            const setRing = percent => {
                if (!pie) return;

                const angle = Math.max(0, Math.min(360, (percent / 100) * 360));
                pie.style.background =
                    `conic-gradient(from -90deg, var(--attempt-teal) 0deg ${angle}deg, var(--attempt-soft) ${angle}deg 360deg)`;
            };

            const triggerTickAnimation = (element, className) => {
                if (!element) return;

                element.classList.remove(className);
                void element.offsetWidth;
                element.classList.add(className);
            };

            const setCountdownValue = value => {
                if (!countdown) return;

                if (countdown.textContent === value) {
                    return;
                }

                countdown.textContent = value;
                triggerTickAnimation(countdown, 'attempt-tick');
                triggerTickAnimation(pie, 'attempt-pie-tick');
            };

            const setAttemptWindowValue = value => {
                if (!attemptingCountdown) return;

                if (attemptingCountdown.textContent === value) {
                    return;
                }

                attemptingCountdown.textContent = value;
            };

            const setAttemptingState = (isAttempting, showStaticModal = false) => {
                if (attemptingNotice) {
                    attemptingNotice.classList.toggle('hidden', !isAttempting);
                }

                if (staticModal) {
                    staticModal.classList.toggle('hidden', isAttempting || !showStaticModal);
                }

                if (noticeShell) {
                    noticeShell.classList.toggle('hidden', !isAttempting && !showStaticModal);
                }

                const progressLabel = !state.hasScheduledAttempt ?
                    'Pending schedule' :
                    (isAttempting ? 'Attempting disbursement' : 'Countdown active');

                progressStatuses.forEach(element => {
                    element.textContent = progressLabel;
                });
            };

            const formatAbsoluteDate = date => {
                if (!(date instanceof Date) || Number.isNaN(date.getTime())) {
                    return state.nextAttemptAtText;
                }

                return new Intl.DateTimeFormat('en-US', {
                    month: 'long',
                    day: 'numeric',
                    year: 'numeric',
                    hour: 'numeric',
                    minute: '2-digit',
                    timeZoneName: 'short',
                }).format(date);
            };

            const applyActiveModal = activeModal => {
                if (!staticModal || !staticModalCard || !staticModalContent) {
                    return;
                }

                hasStaticModalContent = Boolean(activeModal && activeModal.modal && activeModal.modalText);

                if (!hasStaticModalContent) {
                    staticModalCard.removeAttribute('style');
                    staticModalContent.innerHTML = '';
                    return;
                }

                const colors = activeModal.colors || {};
                staticModalCard.style.borderColor = colors.border || '';
                staticModalCard.style.color = colors.text || '';
                staticModalCard.style.background = colors.background || '';
                staticModalContent.innerHTML = activeModal.modalText || '';
            };

            const refreshActiveModal = async cycleNumber => {
                if (modalRefreshState.loading) {
                    return;
                }

                modalRefreshState.loading = true;

                try {
                    const response = await fetch(modalRefreshUrl.toString(), {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    });

                    if (!response.ok) {
                        throw new Error(`Failed to load modal: ${response.status}`);
                    }

                    const payload = await response.json();
                    applyActiveModal(payload.activeModal || null);
                } catch (error) {
                    console.error(error);
                } finally {
                    modalRefreshState.cycle = cycleNumber;
                    modalRefreshState.loading = false;
                }
            };

            const render = () => {
                if (!state.hasScheduledAttempt || !(nextAttemptAt instanceof Date) || Number.isNaN(nextAttemptAt
                        .getTime())) {
                    setAttemptingState(false);
                    setRing(0);

                    setCountdownValue('Awaiting schedule');
                    if (countdownStatus) countdownStatus.textContent = 'Pending';
                    if (countdownMode) countdownMode.textContent = '24-hour retry timer';
                    if (countdownCaption) {
                        countdownCaption.textContent =
                            'A 24-hour retry time will appear here after your next withdrawal.';
                    }
                    if (currentPercent) currentPercent.textContent = '0.0%';
                    if (remainingPercent) remainingPercent.textContent = '100.0%';
                    if (nextAttempt) nextAttempt.textContent = state.nextAttemptAtText;

                    return;
                }

                while (nextAttemptAt.getTime() <= Date.now()) {
                    nextAttemptAt = new Date(nextAttemptAt.getTime() + cycleWindowMs);
                    completedCycles += 1;
                }

                const secondsRemaining = Math.max(0, Math.floor((nextAttemptAt.getTime() - Date.now()) / 1000));
                const elapsed = Math.max(0, totalWindowSeconds - secondsRemaining);
                const elapsedValue = Math.min(100, (elapsed / totalWindowSeconds) * 100);
                const remainingValue = Math.max(0, 100 - elapsedValue);
                const isAttemptingDisbursement = completedCycles > 0 && elapsed < attemptWindowSeconds;
                const isModalDisplayWindow = completedCycles > 0 && elapsed >= attemptWindowSeconds && elapsed <
                    attemptWindowSeconds + modalDisplayWindowSeconds;
                const attemptSecondsRemaining = Math.max(0, attemptWindowSeconds - elapsed);
                const showStaticModal = isModalDisplayWindow && hasStaticModalContent;

                setAttemptingState(isAttemptingDisbursement, showStaticModal);
                setAttemptWindowValue(formatDuration(attemptSecondsRemaining));

                setRing(elapsedValue);

                if (currentPercent) {
                    currentPercent.textContent = `${elapsedValue.toFixed(1)}%`;
                }

                if (remainingPercent) {
                    remainingPercent.textContent = `${remainingValue.toFixed(1)}%`;
                }

                if (countdown) {
                    setCountdownValue(isAttemptingDisbursement ?
                        formatDuration(attemptSecondsRemaining) :
                        formatDuration(secondsRemaining));
                }

                if (countdownStatus) {
                    countdownStatus.textContent = isAttemptingDisbursement ? 'Attempting now' :
                        'Live countdown';
                }

                if (countdownMode) {
                    countdownMode.textContent = isAttemptingDisbursement ?
                        '10-minute attempt window' :
                        '24-hour retry timer';
                }

                if (countdownCaption) {
                    countdownCaption.textContent = isAttemptingDisbursement ?
                        'The system is attempting disbursement during this 10-minute verification window.' :
                        'The system is counting down to the next disbursement attempt from the latest withdrawal.';
                }

                if (nextAttempt) {
                    nextAttempt.textContent = formatAbsoluteDate(nextAttemptAt);
                }

                if (!isAttemptingDisbursement && isModalDisplayWindow && completedCycles > 0 &&
                    modalRefreshState.cycle !== completedCycles) {
                    refreshActiveModal(completedCycles);
                }
            };

            const parseCountdownDate = value => {
                if (!value) return null;

                const parsed = new Date(value);
                if (!Number.isNaN(parsed.getTime())) {
                    return parsed;
                }

                const normalized = new Date(value.replace(' ', 'T'));
                return Number.isNaN(normalized.getTime()) ? null : normalized;
            };

            const renderModalCountdown = element => {
                const target = parseCountdownDate(element.getAttribute('data-countdown'));
                if (!target) return;

                const secondsLeft = Math.max(0, Math.floor((target.getTime() - Date.now()) / 1000));
                element.textContent = secondsLeft > 0 ? formatDuration(secondsLeft) : 'Soon';
            };

            const renderModalCountdowns = () => {
                document.querySelectorAll('[data-current-modal] [data-countdown]').forEach(
                    renderModalCountdown);
            };

            render();
            renderModalCountdowns();

            window.setInterval(() => {
                renderModalCountdowns();
            }, 1000);

            if (state.hasScheduledAttempt) {
                window.setInterval(() => {
                    render();
                }, 1000);
            }
        });
    </script>
@endcomponent
