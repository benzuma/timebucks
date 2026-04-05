<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Helpers\ModalsHelper;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;

class DisbursementAttemptController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        if (request()->boolean('modal_only')) {
            return response()->json([
                'activeModal' => ModalsHelper::activeDashboardModal($user),
            ]);
        }

        $user->loadMissing([
            'account',
            'withdrawTracking',
            'transactions',
            'referrees.user.account',
        ]);

        $metrics = $this->resolveMetrics($user);
        $withdrawals = $user->transactions
            ->whereIn('type', [Transaction::WITHDRAW, Transaction::CARD_WITHDRAWAL])
            ->sortByDesc('created_at')
            ->values();

        $latestWithdrawal = $withdrawals->first();
        $latestRetryTransaction = $this->resolveLatestRetryTransaction($latestWithdrawal);
        $schedule = $this->resolveSchedule($latestRetryTransaction);
        $currentModule = $this->resolveCurrentModule($metrics, $user);
        $currentStatus = $latestWithdrawal?->status_text ?? 'Awaiting request';

        $data = [
            'user' => $user,
            'metrics' => $metrics,
            'activeModal' => ModalsHelper::activeDashboardModal($user),
            'currentModule' => $currentModule,
            'currentStatus' => $currentStatus,
            'latestWithdrawal' => $latestWithdrawal,
            'latestRetryTransaction' => $latestRetryTransaction['transaction'] ?? null,
            'latestRetryTransactionLabel' => $latestRetryTransaction['label'] ?? 'No withdrawal recorded yet',
            'latestRetryTransactionAnchorAt' => $latestRetryTransaction['anchorAt'] ?? null,
            'latestRetryTransactionAnchorAtText' => isset($latestRetryTransaction['anchorAt'])
                ? $latestRetryTransaction['anchorAt']->format('F j, Y \a\t h:i A T')
                : 'The 24-hour retry timer will begin after your next withdrawal.',
            'totalWithdrawalAmount' => (float) $withdrawals->sum('amount'),
            'withdrawalMethod' => $latestWithdrawal?->method ?? 'Not assigned',
            'withdrawalId' => $latestWithdrawal?->fake_id ?? 'Pending',
            'accountId' => $user->uuid ?: $user->fake_id,
            'minimumWithdrawalAmount' => 750,
            'nextAttemptAt' => $schedule['nextAttemptAt'],
            'nextAttemptAtIso' => $schedule['nextAttemptAt']?->toIso8601String(),
            'nextAttemptAtText' => $schedule['nextAttemptAt']
                ? $schedule['nextAttemptAt']->format('F j, Y \a\t h:i A T')
                : 'A 24-hour retry schedule will appear after your next withdrawal.',
            'scheduleStartedAt' => $schedule['startedAt'],
            'secondsRemaining' => $schedule['secondsRemaining'],
            'totalWindowSeconds' => $schedule['totalWindowSeconds'],
            'elapsedPercent' => $schedule['elapsedPercent'],
            'remainingPercent' => $schedule['remainingPercent'],
            'completedCycles' => $schedule['completedCycles'],
            'hasScheduledAttempt' => (bool) $schedule['nextAttemptAt'],
            'workflowStage' => $this->resolveWorkflowStage($latestWithdrawal, $currentModule, $schedule['nextAttemptAt']),
        ];

        return view('pages.disbursement-attempt', compact('data'));
    }

    protected function resolveMetrics(User $user): array
    {
        $watchMinutes = (int) floor(((int) optional($user->account)->watch_time) / 60);
        $referrals = $user->referrees ?? collect();
        $referralCount = $referrals->count();
        $referralWatchMinutes = (int) floor($referrals->sum(function ($referral) {
            return (int) optional(optional($referral->user)->account)->watch_time;
        }) / 60);
        $activeViewers = $referrals->where('completed', true)->count();

        return [
            'watchMinutes' => $watchMinutes,
            'referralCount' => $referralCount,
            'referralWatchMinutes' => $referralWatchMinutes,
            'activeViewerCount' => $activeViewers,
        ];
    }

    protected function resolveLatestRetryTransaction(?Transaction $latestWithdrawal): ?array
    {
        if (!$latestWithdrawal) {
            return null;
        }

        return [
            'transaction' => $latestWithdrawal,
            'label' => $latestWithdrawal->type_text,
            'anchorAt' => Carbon::parse($latestWithdrawal->created_at),
        ];
    }

    protected function resolveCurrentModule(array $metrics, User $user): string
    {
        $watchMinutes = $metrics['watchMinutes'];
        $referralCount = $metrics['referralCount'];
        $referralWatchMinutes = $metrics['referralWatchMinutes'];
        $activeViewers = $metrics['activeViewerCount'];

        if ($watchMinutes < 350) {
            return 'Watch-Time Review';
        }

        if ($referralCount < 15) {
            return 'Referral Review';
        }

        if ($referralWatchMinutes < 1500) {
            return 'Team Watch-Time Review';
        }

        if ($activeViewers < 10) {
            return 'Active Viewer Review';
        }

        if ($user->withdrawTracking && (float) $user->withdrawTracking->cleared_error < 100) {
            return 'Withdrawal Tracking';
        }

        return 'Disbursement Window';
    }

    protected function resolveWorkflowStage(?Transaction $latestWithdrawal, string $currentModule, ?Carbon $nextAttemptAt): int
    {
        if (!$latestWithdrawal) {
            return 1;
        }

        if (in_array($currentModule, ['Watch-Time Review', 'Referral Review', 'Team Watch-Time Review', 'Active Viewer Review'], true)) {
            return 2;
        }

        if ($currentModule === 'Withdrawal Tracking' || !$nextAttemptAt) {
            return 3;
        }

        return 4;
    }

    protected function resolveSchedule(?array $latestRetryTransaction): array
    {
        $anchorAt = $latestRetryTransaction['anchorAt'] ?? null;
        $cycleSeconds = 60 * 60 * 24;

        if (!$anchorAt) {
            return [
                'startedAt' => null,
                'nextAttemptAt' => null,
                'secondsRemaining' => 0,
                'totalWindowSeconds' => 0,
                'elapsedPercent' => 0.0,
                'remainingPercent' => 100.0,
                'completedCycles' => 0,
            ];
        }

        $now = now();
        $elapsedSinceAnchor = max(0, $now->getTimestamp() - $anchorAt->getTimestamp());
        $completedCycles = intdiv($elapsedSinceAnchor, $cycleSeconds);
        $startedAt = $anchorAt->copy()->addSeconds($completedCycles * $cycleSeconds);
        $nextAttemptAt = $startedAt->copy()->addSeconds($cycleSeconds);
        $secondsRemaining = max(0, $nextAttemptAt->getTimestamp() - $now->getTimestamp());
        $elapsedInWindow = max(0, $cycleSeconds - $secondsRemaining);
        $elapsedPercent = round(min(100, ($elapsedInWindow / $cycleSeconds) * 100), 1);
        $remainingPercent = round(max(0, 100 - $elapsedPercent), 1);

        return [
            'startedAt' => $startedAt,
            'nextAttemptAt' => $nextAttemptAt,
            'secondsRemaining' => $secondsRemaining,
            'totalWindowSeconds' => $cycleSeconds,
            'elapsedPercent' => $elapsedPercent,
            'remainingPercent' => $remainingPercent,
            'completedCycles' => $completedCycles,
        ];
    }
}
