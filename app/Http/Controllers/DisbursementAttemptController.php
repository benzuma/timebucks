<?php

namespace App\Http\Controllers;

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
        $schedule = $this->resolveSchedule($user, $latestWithdrawal);
        $currentModule = $this->resolveCurrentModule($metrics, $user);
        $currentStatus = $latestWithdrawal?->status_text ?? 'Awaiting request';

        $data = [
            'user' => $user,
            'metrics' => $metrics,
            'currentModule' => $currentModule,
            'currentStatus' => $currentStatus,
            'latestWithdrawal' => $latestWithdrawal,
            'totalWithdrawalAmount' => (float) $withdrawals->sum('amount'),
            'withdrawalMethod' => $latestWithdrawal?->method ?? 'Not assigned',
            'withdrawalId' => $latestWithdrawal?->fake_id ?? 'Pending',
            'accountId' => $user->uuid ?: $user->fake_id,
            'minimumWithdrawalAmount' => 750,
            'nextAttemptAt' => $schedule['nextAttemptAt'],
            'nextAttemptAtIso' => $schedule['nextAttemptAt']?->toIso8601String(),
            'nextAttemptAtText' => $schedule['nextAttemptAt']
                ? $schedule['nextAttemptAt']->format('F j, Y \a\t h:i A T')
                : 'A payment schedule will appear after your next verified withdrawal request.',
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

    protected function resolveSchedule(User $user, ?Transaction $latestWithdrawal): array
    {
        $startedAt = null;
        $nextAttemptAt = null;

        if (
            $user->withdrawTracking?->countdown_date &&
            (!$user->withdrawTracking->countdown_date->isPast() || (float) $user->withdrawTracking->cleared_error < 100)
        ) {
            $nextAttemptAt = Carbon::parse($user->withdrawTracking->countdown_date);
            $windowHours = max(1, (int) ceil((float) ($user->withdrawTracking->clearance_speed ?: 24)));
            $startedAt = $nextAttemptAt->copy()->subHours($windowHours);
        } elseif (optional($user->account)->activated_at) {
            $startedAt = Carbon::parse($user->account->activated_at);
            $nextAttemptAt = $startedAt->copy()->addDay();
        } elseif ($latestWithdrawal) {
            $startedAt = Carbon::parse($latestWithdrawal->created_at);
            $nextAttemptAt = $startedAt->copy()->addDay();
        }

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
