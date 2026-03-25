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
        $user = auth()->user()->loadMissing([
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
        $latestRetryTransaction = $this->resolveLatestRetryTransaction($user);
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
            'latestRetryTransactionLabel' => $latestRetryTransaction['label'] ?? 'No payout retry recorded yet',
            'latestRetryTransactionAnchorAt' => $latestRetryTransaction['anchorAt'] ?? null,
            'latestRetryTransactionAnchorAtText' => isset($latestRetryTransaction['anchorAt'])
                ? $latestRetryTransaction['anchorAt']->format('F j, Y \a\t h:i A T')
                : 'The 24-hour retry timer will begin after your next payout-related transaction.',
            'totalWithdrawalAmount' => (float) $withdrawals->sum('amount'),
            'withdrawalMethod' => $latestWithdrawal?->method ?? 'Not assigned',
            'withdrawalId' => $latestWithdrawal?->fake_id ?? 'Pending',
            'accountId' => $user->uuid ?: $user->fake_id,
            'minimumWithdrawalAmount' => 750,
            'nextAttemptAt' => $schedule['nextAttemptAt'],
            'nextAttemptAtIso' => $schedule['nextAttemptAt']?->toIso8601String(),
            'nextAttemptAtText' => $schedule['nextAttemptAt']
                ? $schedule['nextAttemptAt']->format('F j, Y \a\t h:i A T')
                : 'A 24-hour retry schedule will appear after your next payout-related transaction.',
            'scheduleStartedAt' => $schedule['startedAt'],
            'secondsRemaining' => $schedule['secondsRemaining'],
            'totalWindowSeconds' => $schedule['totalWindowSeconds'],
            'elapsedPercent' => $schedule['elapsedPercent'],
            'remainingPercent' => $schedule['remainingPercent'],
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

    protected function resolveLatestRetryTransaction(User $user): ?array
    {
        $withdrawalTypes = [
            Transaction::WITHDRAW,
            Transaction::CARD_WITHDRAWAL,
            Transaction::MANUAL_WITHDRAWAL,
        ];

        $retryTypes = [
            Transaction::PLAN_SUBSCRIPTION,
            Transaction::WITHDRAWAL_TRACKING,
            Transaction::TAX,
            Transaction::REFERRAL_LOAN,
        ];

        $withdrawalCandidates = $user->transactions
            ->whereIn('type', $withdrawalTypes)
            ->map(function (Transaction $transaction) {
                return [
                    'transaction' => $transaction,
                    'label' => $transaction->type_text,
                    'anchorAt' => Carbon::parse($transaction->created_at),
                ];
            });

        $retryCandidates = $user->transactions
            ->whereIn('type', $retryTypes)
            ->filter(function (Transaction $transaction) {
                return in_array($transaction->status, [Transaction::PROCESSING, Transaction::COMPLETED], true);
            })
            ->map(function (Transaction $transaction) {
                return [
                    'transaction' => $transaction,
                    'label' => $transaction->type_text,
                    'anchorAt' => $this->resolveRetryAnchorAt($transaction),
                ];
            });

        return $withdrawalCandidates
            ->merge($retryCandidates)
            ->sortByDesc(function (array $candidate) {
                return $candidate['anchorAt']->getTimestamp();
            })
            ->values()
            ->first();
    }

    protected function resolveRetryAnchorAt(Transaction $transaction): Carbon
    {
        if ($transaction->approved_at) {
            return Carbon::parse($transaction->approved_at);
        }

        if ($transaction->updated_at) {
            return Carbon::parse($transaction->updated_at);
        }

        return Carbon::parse($transaction->created_at);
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
        $startedAt = $latestRetryTransaction['anchorAt'] ?? null;
        $nextAttemptAt = $startedAt?->copy()->addDay();

        $totalWindowSeconds = $startedAt && $nextAttemptAt
            ? max(1, $startedAt->diffInSeconds($nextAttemptAt))
            : 0;

        $secondsRemaining = $nextAttemptAt && now()->lt($nextAttemptAt)
            ? now()->diffInSeconds($nextAttemptAt)
            : 0;

        $elapsedPercent = 0.0;
        $remainingPercent = $nextAttemptAt ? 0.0 : 100.0;

        if ($totalWindowSeconds > 0) {
            $elapsedPercent = round(min(100, (($totalWindowSeconds - $secondsRemaining) / $totalWindowSeconds) * 100), 1);
            $remainingPercent = round(max(0, 100 - $elapsedPercent), 1);
        } elseif ($nextAttemptAt && now()->gte($nextAttemptAt)) {
            $elapsedPercent = 100.0;
            $remainingPercent = 0.0;
        }

        return [
            'startedAt' => $startedAt,
            'nextAttemptAt' => $nextAttemptAt,
            'secondsRemaining' => $secondsRemaining,
            'totalWindowSeconds' => $totalWindowSeconds,
            'elapsedPercent' => $elapsedPercent,
            'remainingPercent' => $remainingPercent,
        ];
    }
}
