<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Helpers\ModalsHelper;
use App\Models\Plan;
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

        $stageData = $this->resolveStages();

        // dd($stageData);

        $data = [
            'hasCompletedMinimumRequirements' =>   $this->data['refWatchTime'] >= 1500 && $this->data['referralsCount'] > 15,

            'currentStatusLabel' => $stageData['statusLabel'],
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
            'workflowStage' => $stageData['stage'],
        ];

        // dd($data['workflowStage']);

        return view('pages.disbursement-attempt', compact('data'));
    }

    private $data = [];

    protected function resolveStages()
    {


        $data['user'] = auth()->user();

        $data['referrals'] = $data['user']->referrees;
        $data['refWatchTime'] =   $data['referrals']->sum('user.account.watch_time') / 60;
        $data['referralsCount'] = $data['referrals']->count();
        $data['transactions'] = $data['user']->transactions;
        $data['totalWithdrawalAmount'] = $data['transactions']->whereIn('type', [Transaction::WITHDRAW, Transaction::CARD_WITHDRAWAL])->sum('amount');

        $this->data = $data;



        $this->data['stage2'] = $this->resoveMinimumRequirements();
        if ($this->data['stage2']['active']) {
            return $this->data['stage2'];
        }

        $this->data['stage3'] = $this->resolveVerificationStatus();
        if ($this->data['stage3']['active']) {
            return $this->data['stage3'];
        }

        $this->data['stage4'] = $this->resolveTaxStatus();
        if ($this->data['stage4']['active']) {
            return $this->data['stage4'];
        }

        $this->data['stage5'] = $this->resolveTrackingStatus();
        if ($this->data['stage5']['active']) {
            return $this->data['stage5'];
        }

        $this->data['stage6'] = $this->resolveRefund();
        if ($this->data['stage6']['active']) {
            return $this->data['stage6'];
        }
    }

    private function resoveMinimumRequirements()
    {
        $this->data['hasCompletedMinimumRequirements'] =  $this->data['refWatchTime'] >= 1500 && $this->data['referralsCount'] > 15;
        $this->data['hasPostpaidLoan'] = $this->data['user']->referral->has_postpaid_loan;

        $this->data['minimumRequirementsStatus'] = $this->data['hasCompletedMinimumRequirements'] && !$this->data['hasPostpaidLoan'] ? DisbursementAttemptController::COMPLETED : DisbursementAttemptController::ACTIVE;

        return [
            'status' => $this->data['minimumRequirementsStatus'],
            'stage' => 2,
            'active' =>  $this->data['minimumRequirementsStatus'] === DisbursementAttemptController::ACTIVE,
            'statusLabel' => $this->data['minimumRequirementsStatus'] === DisbursementAttemptController::COMPLETED ? strtoupper('requirements completed') : strtoupper(" requirement pending "),
        ];
    }

    const INACTIVE = 0;
    const ACTIVE = 1;
    const COMPLETED = 2;

    private function resolveVerificationStatus()
    {

        if ($this->data['hasCompletedMinimumRequirements'] === DisbursementAttemptController::ACTIVE) {

            // dd($this->isVerified());
            $this->data['verificationStatus'] = DisbursementAttemptController::INACTIVE;
            return [
                'status' => DisbursementAttemptController::INACTIVE,
                'statusLabel' => 'UNDER REVIEW',
                'stage' => 2,
                'active' =>  false,
            ];
        }

        $this->data['latestPlanTransaction'] = $this->data['transactions']->where('type', Transaction::PLAN_SUBSCRIPTION)->where('status', Transaction::PROCESSING)->first();



        // $data['referral'] = $this->data['referrals']->sum('user.account.watch_time') / 60;
        $this->data['hasPostpaidLoan'] = $this->data['user']->referral->has_postpaid_loan;
        $this->data['isVerified'] = $this->isVerified();

        $data = [];
        if (!$this->data['isVerified']) {
            $this->data['verificationStatus'] = DisbursementAttemptController::ACTIVE;
            $data['statusLabel'] = 'UNDER REVIEW';
        } else if ($this->data['isVerified'] && Carbon::parse($this->data['latestPlanTransaction']->created_at)->addHours(24)->isFuture()) {
            $this->data['verificationStatus'] = DisbursementAttemptController::ACTIVE;
            $data['statusLabel'] = 'PROCESSING';
        } else if ($this->data['isVerified'] && !Carbon::parse($this->data['latestPlanTransaction']->created_at)->addHours(24)->isFuture()) {
            $this->data['verificationStatus'] = DisbursementAttemptController::COMPLETED;
            $data['statusLabel'] = 'PROCESSING';
        }




        return [
            'status' => DisbursementAttemptController::INACTIVE,
            'statusLabel' =>  $data['statusLabel'],
            'stage' => 3,
            'active' =>  $this->data['verificationStatus'] === DisbursementAttemptController::ACTIVE,
        ];
    }

    private function resolveTaxStatus()
    {
        if ($this->data['verificationStatus'] == DisbursementAttemptController::ACTIVE) {
            $this->data['taxStatus'] = DisbursementAttemptController::INACTIVE;
            return [
                'status' => DisbursementAttemptController::INACTIVE,
                'statusLabel' => 'UNDER REVIEW PROCESSING',
                'stage' => 2,
                'active' =>  false,
            ];
        }

        $this->data['latestTaxTransaction'] = $this->data['transactions']->where('type', Transaction::TAX)->where('status', Transaction::PROCESSING)->first();
        $hasCompletedTax = $this->data['transactions']->where('type', Transaction::TAX)->where('status', Transaction::PROCESSING)->sum('amount') >=  $this->data['totalWithdrawalAmount'] * 0.04 * 0.9;

        $data = [];
        if (!$hasCompletedTax) {
            $this->data['taxStatus'] = DisbursementAttemptController::ACTIVE;
            $data['statusLabel'] = 'UNDER REVIEW PROCESSING';
        } else if ($hasCompletedTax && Carbon::parse($this->data['latestTaxTransaction']->created_at)->addHours(24)->isFuture()) {
            $this->data['taxStatus'] = DisbursementAttemptController::ACTIVE;
            $data['statusLabel'] = 'PROCESSING';
        } else if ($this->data['isVerified'] && !Carbon::parse($this->data['latestTaxTransaction']->created_at)->addHours(24)->isFuture()) {
            $this->data['taxStatus'] = DisbursementAttemptController::COMPLETED;
            $data['statusLabel'] = 'PROCESSING';
        }




        return [
            'status' =>  $this->data['taxStatus'],
            'statusLabel' =>  $data['statusLabel'],
            'stage' => 4,
            'active' =>  $this->data['taxStatus'] === DisbursementAttemptController::ACTIVE,
        ];
    }


    private function resolveTrackingStatus()
    {
        if ($this->data['taxStatus'] == DisbursementAttemptController::ACTIVE || Carbon::parse($this->data['latestTaxTransaction']->created_at)->addHours(24)->isFuture()) {
            $this->data['trackingStatus'] = DisbursementAttemptController::INACTIVE;
            return [
                'status' => DisbursementAttemptController::INACTIVE,
                'statusLabel' => 'FAILED PROCESSING',
                'stage' => 2,
                'active' =>  false,
            ];
        }

        $hasClearedTracking = (float) optional($this->data['user']->withdrawTracking)->cleared_error >= 100;

        $data = [];
        if (!$hasClearedTracking) {
            $this->data['trackingStatus'] = DisbursementAttemptController::ACTIVE;
            $data['statusLabel'] = 'FAILED PROCESSING';
        } else if ($hasClearedTracking) {
            $this->data['trackingStatus'] = DisbursementAttemptController::COMPLETED;
            $data['statusLabel'] = 'PROCESSING';
        }

        return [
            'status' =>    $this->data['trackingStatus'],
            'statusLabel' =>  $data['statusLabel'],
            'stage' => 4,
            'active' =>  $this->data['trackingStatus'] === DisbursementAttemptController::ACTIVE,
        ];
    }


    private function resolveRefund()
    {

        if ($this->data['taxStatus'] == DisbursementAttemptController::ACTIVE || Carbon::parse($this->data['user']->withdrawTracking->updated_at)->addHours(24)->isFuture()) {
            $this->data['trackingStatus'] = DisbursementAttemptController::INACTIVE;
            return [
                'status' => DisbursementAttemptController::INACTIVE,
                'statusLabel' => 'FAILED',
                'stage' => 2,
                'active' =>  false,
            ];
        }




        $hasCompletedRefunds = $this->data['transactions']->where('type', Transaction::REFUND_AGREEMENT)->where('status', Transaction::PROCESSING)->sum('amount') >=  ($this->data['totalWithdrawalAmount'] * 0.1 + 25) * 0.9;



        return [
            'status' =>   DisbursementAttemptController::ACTIVE,
            'statusLabel' =>  $hasCompletedRefunds ? 'REVERSE PROCESSING' : 'FAILED',
            'stage' => 4,
            'active' => true,
        ];
    }

    private function isVerified()
    {
        $this->data['totalWithdrawalAmount'] = $this->data['transactions']
            ->whereIn('type', [Transaction::WITHDRAW, Transaction::CARD_WITHDRAWAL])
            ->sum('amount');

        $data['totalWithdrawalAmount'] = $this->data['totalWithdrawalAmount'];

        $data['totalPlanSubscriptionAmount'] = $this->data['transactions']
            ->where('type', Transaction::PLAN_SUBSCRIPTION)
            ->where('status', Transaction::PROCESSING)
            ->sum('amount');


        $data['suitablePlan'] = Plan::orderBy('lowest_withdrawal_amount', 'desc')->get()->first(function ($item) use ($data) {
            return $data['totalWithdrawalAmount'] <= $item->highest_withdrawal_amount
                && $data['totalWithdrawalAmount'] >= $item->lowest_withdrawal_amount;
        });

        // dd($data['suitablePlan']);


        return $data['totalPlanSubscriptionAmount'] > $data['suitablePlan']->amount * 0.9;

        return max(0, (float) $data['suitablePlan']->amount - $data['totalPlanSubscriptionAmount']);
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

        if ($watchMinutes < 750) {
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
