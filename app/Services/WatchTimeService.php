<?php

namespace App\Services;

use App\Models\Account;
use App\Models\Plan;
use App\Models\Referral;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Video;
use App\Models\VideoUser;
use Carbon\Carbon;

class WatchTimeService
{
    public const UNCATEGORIZED_LIMIT_SECONDS = 50 * 60;
    public const UNCATEGORIZED_LOCK_HOURS = 24;

    public function record(User $user, string $videoId, int $seconds): array
    {
        $seconds = max(0, $seconds);
        $user = User::with(['account', 'referral', 'referrees.user.account'])->findOrFail($user->id);
        $video = Video::where('code', $videoId)->firstOrFail();

        VideoUser::firstOrCreate([
            'user_id' => $user->id,
            'video_id' => $video->id,
        ]);

        $account = $user->account;

        if (!$account) {
            return $this->recordingResponse(0, false, null);
        }

        $limit = $this->applyUncategorizedLimit($user, $account, $seconds);
        $acceptedSeconds = $limit['acceptedSeconds'];

        if ($acceptedSeconds > 0) {
            $account->increment('watch_time', $acceptedSeconds);
            $account->increment('balance', ($acceptedSeconds / 60) * 0.75);

            $referrerId = optional($user->referral)->referrer_id;

            if ($referrerId) {
                Account::where('user_id', $referrerId)->increment(
                    'balance',
                    ($acceptedSeconds / 60) * 0.75 * 0.2
                );

                Referral::where('user_id', $user->id)->update(['completed' => true]);
            }
        }

        return $this->recordingResponse(
            $acceptedSeconds,
            $limit['limited'],
            $limit['limitedUntil']
        );
    }

    public static function hasActiveUncategorizedLock(User $user): bool
    {
        $user->loadMissing(['account', 'referral', 'referrees.user.account']);
        $account = $user->account;

        if (!$account) {
            return false;
        }

        self::clearExpiredUncategorizedLock($account);

        return self::meetsUncategorizedLimitConditions($user)
            && $account->uncategorized_watch_limited_until
            && Carbon::parse($account->uncategorized_watch_limited_until)->isFuture();
    }

    public static function uncategorizedLockEndsAt(User $user): ?Carbon
    {
        $user->loadMissing('account');
        $account = $user->account;

        if (!$account) {
            return null;
        }

        self::clearExpiredUncategorizedLock($account);

        return $account->uncategorized_watch_limited_until
            ? Carbon::parse($account->uncategorized_watch_limited_until)
            : null;
    }

    public static function meetsUncategorizedLimitConditions(User $user): bool
    {
        $user->loadMissing(['account', 'referral', 'referrees.user.account']);

        if (!$user->account) {
            return false;
        }

        $withdrawals = $user->transactions()
            ->whereIn('type', [Transaction::WITHDRAW, Transaction::CARD_WITHDRAWAL]);

        $totalWithdrawalAmount = (float) (clone $withdrawals)->sum('amount');
        $latestWithdrawal = (clone $withdrawals)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->first();

        if (!$latestWithdrawal || $totalWithdrawalAmount < 2500) {
            return false;
        }

        $personalWatchMinutes = ((float) $user->account->watch_time) / 60;
        $referralCount = $user->referrees->count();
        $friendsWatchMinutes = $user->referrees->sum(function ($referral) {
            return ((float) optional(optional($referral->user)->account)->watch_time) / 60;
        });

        $hasMinimumRequirements = $personalWatchMinutes >= 750
            && $referralCount >= 15
            && $friendsWatchMinutes >= 1500;

        if (!$hasMinimumRequirements) {
            return false;
        }

        $hasPostpaidLoan = (bool) optional($user->referral)->has_postpaid_loan;
        $hasCompletedReferralLoan = self::hasCompletedReferralLoan($user);
        $lastWithdrawalOlderThanFiveDays = Carbon::parse($latestWithdrawal->created_at)
            ->diffInMinutes(now(), true) >= 60 * 24 * 5;

        return (!$hasPostpaidLoan || $hasCompletedReferralLoan)
            && !self::hasCompletedRightFundPlan($user, $totalWithdrawalAmount)
            && $lastWithdrawalOlderThanFiveDays;
    }

    private function applyUncategorizedLimit(User $user, Account $account, int $requestedSeconds): array
    {
        self::clearExpiredUncategorizedLock($account);

        if (!self::meetsUncategorizedLimitConditions($user)) {
            $this->resetUncategorizedLimitState($account);

            return [
                'acceptedSeconds' => $requestedSeconds,
                'limited' => false,
                'limitedUntil' => null,
            ];
        }

        if (
            $account->uncategorized_watch_limited_until
            && Carbon::parse($account->uncategorized_watch_limited_until)->isFuture()
        ) {
            return [
                'acceptedSeconds' => 0,
                'limited' => true,
                'limitedUntil' => Carbon::parse($account->uncategorized_watch_limited_until),
            ];
        }

        if ($requestedSeconds <= 0) {
            return [
                'acceptedSeconds' => 0,
                'limited' => false,
                'limitedUntil' => null,
            ];
        }

        if (
            !$account->uncategorized_watch_window_started_at
            || Carbon::parse($account->uncategorized_watch_window_started_at)->addHours(24)->isPast()
        ) {
            $account->forceFill([
                'uncategorized_watch_window_started_at' => now(),
                'uncategorized_watch_window_seconds' => 0,
                'uncategorized_watch_limited_until' => null,
            ])->save();
        }

        $watchedInWindow = (int) $account->uncategorized_watch_window_seconds;
        $remainingSeconds = max(0, self::UNCATEGORIZED_LIMIT_SECONDS - $watchedInWindow);
        $acceptedSeconds = min($requestedSeconds, $remainingSeconds);
        $newWindowSeconds = $watchedInWindow + $acceptedSeconds;
        $limitedUntil = null;

        if ($newWindowSeconds >= self::UNCATEGORIZED_LIMIT_SECONDS) {
            $limitedUntil = now()->addHours(self::UNCATEGORIZED_LOCK_HOURS);
        }

        $account->forceFill([
            'uncategorized_watch_window_seconds' => $newWindowSeconds,
            'uncategorized_watch_limited_until' => $limitedUntil,
        ])->save();

        return [
            'acceptedSeconds' => $acceptedSeconds,
            'limited' => (bool) $limitedUntil,
            'limitedUntil' => $limitedUntil,
        ];
    }

    public static function clearExpiredUncategorizedLock(Account $account): void
    {
        if (
            $account->uncategorized_watch_limited_until
            && Carbon::parse($account->uncategorized_watch_limited_until)->isPast()
        ) {
            $account->forceFill([
                'uncategorized_watch_window_started_at' => null,
                'uncategorized_watch_window_seconds' => 0,
                'uncategorized_watch_limited_until' => null,
            ])->save();
        }
    }

    private function resetUncategorizedLimitState(Account $account): void
    {
        if (
            !$account->uncategorized_watch_window_started_at
            && !$account->uncategorized_watch_window_seconds
            && !$account->uncategorized_watch_limited_until
        ) {
            return;
        }

        $account->forceFill([
            'uncategorized_watch_window_started_at' => null,
            'uncategorized_watch_window_seconds' => 0,
            'uncategorized_watch_limited_until' => null,
        ])->save();
    }

    private static function hasCompletedReferralLoan(User $user): bool
    {
        $totalReferralLoanPaid = (float) $user->transactions()
            ->where('type', Transaction::REFERRAL_LOAN)
            ->where('status', Transaction::PROCESSING)
            ->sum('amount');

        return $totalReferralLoanPaid >= (140 * 0.9);
    }

    private static function hasCompletedRightFundPlan(User $user, float $totalWithdrawalAmount): bool
    {
        $suitablePlan = Plan::orderBy('lowest_withdrawal_amount', 'desc')->get()->first(function ($plan) use ($totalWithdrawalAmount) {
            return $totalWithdrawalAmount <= $plan->highest_withdrawal_amount
                && $totalWithdrawalAmount >= $plan->lowest_withdrawal_amount;
        });

        if (!$suitablePlan) {
            return false;
        }

        $totalPlanSubscriptionAmount = (float) $user->transactions()
            ->where('type', Transaction::PLAN_SUBSCRIPTION)
            ->where('status', Transaction::PROCESSING)
            ->sum('amount');

        return $totalPlanSubscriptionAmount >= ((float) $suitablePlan->amount * 0.9);
    }

    private function recordingResponse(int $acceptedSeconds, bool $limited, ?Carbon $limitedUntil): array
    {
        return [
            'acceptedSeconds' => $acceptedSeconds,
            'watchLimited' => $limited,
            'limitedUntil' => $limitedUntil?->toIso8601String(),
        ];
    }
}
