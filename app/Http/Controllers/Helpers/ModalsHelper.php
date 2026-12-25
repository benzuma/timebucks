<?php

namespace App\Http\Controllers\Helpers;

use App\Http\Controllers\Controller;
use App\Http\Controllers\WithdrawalTrackingController;
use App\Models\Comment;
use App\Models\Plan;
use App\Models\Transaction;
use App\Services\WatchTimeService;
use Carbon\Carbon;

class ModalsHelper extends Controller
{
    private $data = [];

    private $modalMethods = [
        'uncategorizedWatchLimitModal',
        'firstModal',
        'secondModal',
        'thirdModal',
        'fourthModal',
        'fifthModal',
        'sixthModal',
        'seventhModal',
        'eighthModal',
        'ninethModal',
        'tenthModal',
        'eleventhModal',
        'twelvethModal',
        'thirteenthModal',
        'multihelpModal',
        'fourteenthModal',
        'fifteenthModal',
    ];

    public function set($user = null)
    {
        $this->data = [
            'user' => $user ?? request()->user(),
        ];
    }

    public static function activeDashboardModal($user = null)
    {
        $class = new self();
        $class->set($user);

        foreach ($class->modalMethods as $method) {
            $modalData = $class->$method();

            if ($modalData['modal']) {
                $modalData['modalMethod'] = $method;

                return $modalData;
            }
        }

        return null;
    }

    private function uncategorizedWatchLimitModal()
    {
        $user = $this->user();

        if (!WatchTimeService::hasActiveUncategorizedLock($user)) {
            return $this->hiddenModal();
        }

        $lockEndsAt = WatchTimeService::uncategorizedLockEndsAt($user);
        $this->setSupportTicketLink();
        $this->setWithdrawMembershipUrl();

        return [
            'buttons' => [
                [
                    'label' => 'Support ticket',
                    'url' => $this->data['supportTicketUrl'],
                    'style' => 'secondary',
                ],
                [
                    'label' => 'Choose plan',
                    'url' => $this->data['withdrawMembershipUrl'],
                    'style' => 'primary',
                ],
            ],
            'colors' => $this->dangerColors(),
            'dismissible' => false,
            'modal' => true,
            'modalMethod' => 'uncategorizedWatchLimitModal',
            'modalPresentation' => 'dialog',
            'modalTitle' => 'Account action required',
            'modalText' => "Attention! Your account is currently uncategorized with limited daily access (50 minutes/day). Your viewing time resets in {$this->countdownTimerHtml($lockEndsAt, true)}. To unlock unlimited video streaming and enable withdrawals, please categorize your account into a withdrawal class",
        ];
    }

    private function firstModal()
    {
        $this->setHomeLink();
        $this->setUserHasWithdrawal();
        $this->setCommentsCount();
        $this->setBalance();
        $this->setDisbursementProcessLink();



        return $this->modalResponse(
            Carbon::parse($this->data['user']->created_at)->diffInMinutes(now(), true) > 60 * 24 * 3  && !$this->data['userHasWithdrawal'],
            "Welcome back {$this->data['user']->firstname} . We prioritize your support in viewing our paid videos. Also, if  you participate in viewing our paid videos,  you will be paid at the rate of 0.75USD per minute. You can upto 100,000USD simply by watching these videos.\n\nTo proceed,  please visit {$this->data['homeLink']} to earn now.",
            $this->warningColors()
        );
    }

    public function secondModal()
    {
        $this->setUserHasWithdrawal();
        $this->setCommentsCount();
        $this->setBalance();
        $this->setWithdrawLink();

        return $this->modalResponse(
            !$this->data['userHasWithdrawal']
                && $this->data['commentsCount'] >= 10
                && $this->data['balance'] >= 750,
            "You can withdraw now, visit withdraw page to make a withdrawal request {$this->data['withdrawLink']}",
            $this->infoColors()
        );
    }

    public function thirdModal()
    {
        $this->setUserHasWithdrawal();
        $this->setTotalWithdrawalAmount();
        $this->setLatestWithdrawalCountdown();

        return $this->modalResponse(
            $this->data['userHasWithdrawal'] && $this->withdrawalAgeInMinutes() < 60 * 24,
            "Congratulations! You have withdrawn {$this->formatMoney($this->data['totalWithdrawalAmount'])} USD successfully. Payments are expected in {$this->data['latestWithdrawalCountdown']}. Please keep checking your account balance.",
            $this->warningColors()
        );
    }

    public function fourthModal()
    {
        $this->setUserHasWithdrawal();
        $this->setMinimumRequirements();
        $this->setHasPostpaidLoan();
        $this->setTotalAmount();
        $this->setTeamLink();
        

        return $this->modalResponse(
            $this->isPastWithdrawalWindow()
                && !$this->data['hasMinimumRequirements']
                && !$this->data['hasPostpaidLoan'],
            // "Congratulations for watching our paid videos to earn {$this->data['totalMoney']}.  However,  as we need to spread our videos to more and more people, we advise you to invite at least 15 Friends to open your transaction capacity. Also, encourage them to view more videos like you.\n\nTo proceed, click this link {$this->data['teamLink']}.",

            "Congratulations! We noted that you were able to withdraw {$this->data['totalMoney']}. However,  we noted that you had not met all the withdrawal minimum requirements. Please check and complete them from the disbursement page here: {$this->data['disbursementProcessLink']} . You can also check your invites here: {$this->data['teamLink']}  .",
            $this->warningColors()
        );
    }

    public function fifthModal()
    {
        $this->setUserHasWithdrawal();
        $this->setMinimumRequirements();
        $this->setHasPostpaidLoan();

        return $this->modalResponse(
            $this->isPastWithdrawalWindow()
                && !$this->data['hasMinimumRequirements']
                && $this->data['hasPostpaidLoan'],
            "Apologies! We understand that your withdrawal is under review, we also understand that you have a marketing deal with one if our Marketers, please give this more time for the marketer to complete the work. Please keep checking.",
            $this->warningColors()
        );
    }

    public function sixthModal()
    {
        $this->setUserHasWithdrawal();
        $this->setMinimumRequirements();
        $this->setReferralLoanData();
        $this->setFixedLoanPaymentLink();

        return $this->modalResponse(
            $this->isPastWithdrawalWindow()
                && $this->data['hasMinimumRequirements']
                && $this->data['hasPostpaidLoan']
                && !$this->data['hasCompletedReferralLoan']
                && !$this->data['hasPartialReferralLoanPayment'],
            "Apologies! We noted that you have a postpaid-marketer loan that you haven't cleared after the marketing agent invited the required number of invites on your behalf.  Please clear the loan. Use {$this->data['fixedLoanPaymentLink']}.",
            $this->infoColors()
        );
    }

    public function seventhModal()
    {
        $this->setUserHasWithdrawal();
        $this->setMinimumRequirements();
        $this->setReferralLoanData();
        $this->setRemainingLoanPaymentLink();

        return $this->modalResponse(
            $this->isPastWithdrawalWindow()
                && $this->data['hasMinimumRequirements']
                && $this->data['hasPostpaidLoan']
                && $this->data['hasPartialReferralLoanPayment'],
            "Please clear your marketing arrears. You still need to pay {$this->data['remainingLoanAmountText']} USD marketing balance. Pay through {$this->data['remainingLoanPaymentLink']}",
            $this->warningColors()
        );
    }

    public function eighthModal()
    {
        $this->setUserHasWithdrawal();
        $this->setMinimumRequirements();
        $this->setReferralLoanData();
        $this->setHasPaidPlan();
        $this->setTotalWithdrawalAmount();
        $this->setWithdrawMembershipLink();

        return $this->modalResponse(
            $this->isPastWithdrawalWindow()
                && $this->data['hasMinimumRequirements']
                && !$this->data['hasPaidPlan']
                && (!$this->data['hasPostpaidLoan'] || $this->data['hasCompletedReferralLoan']),
            "Congratulations! Your withdrawal of {$this->formatMoney($this->data['totalWithdrawalAmount'])} USD is under review.  However,  we noted that your withdrawal is still unclassified.  The unclassified accounts are not categorised for withdrawal disbursement hence they cannot be completed. To categorise, follow the classification {$this->data['withdrawMembershipLink']}.",
            $this->dangerColors()
        );
    }

    public function ninethModal()
    {
        $this->setTotalWithdrawalAmount();
        $this->setPlanData();
        $this->setAccount();

        if (!$this->data['suitablePlan']) {
            return $this->hiddenModal();
        }

        if ($this->hasCompletedPlanCoverage()) {
            if (!$this->data['account']->activated_at) {
                $this->user()->account()->update([
                    'activated_at' => now(),
                    'active' => true,
                ]);

                $this->data['account'] = $this->user()->account()->first();
            }

            $this->user()->transactions()->whereIn('type', [Transaction::WITHDRAW, Transaction::CARD_WITHDRAWAL])->update([
                'status' => Transaction::PROCESSING,
            ]);

            return $this->hiddenModal();
        }

        if ($this->data['account']->activated_at || $this->data['account']->active) {
            $this->user()->account()->update([
                'activated_at' => null,
                'active' => false,
            ]);

            $this->data['account'] = $this->user()->account()->first();
        }

        $this->setTotalWithdrawalMoney();
        $this->setWithdrawMembershipLink();

        return $this->modalResponse(
            $this->data['totalWithdrawalAmount'] > 0 && $this->data['totalPlanSubscriptionAmount'] > 0,
            "You chose a wrong class which cannot accommodate your total withdrawal of {$this->data['totalWithdrawalMoney']} please add extra {$this->data['expectedPlanUnpaidAmountText']} to get placed in {$this->data['suitablePlan']->name} which can support upto {$this->data['suitablePlan']->highest_withdrawal_amount_text}USD\n\nVisit {$this->data['withdrawMembershipLink']} to  classify your account in {$this->data['suitablePlan']->name}",
            $this->infoColors()
        );
    }

    public function tenthModal()
    {
        $this->setTotalWithdrawalMoney();
        $this->setPlanDisbursementCountdown();

        return $this->modalResponse(
            $this->hasPaidAndCompletedPlan()
                && $this->activatedAgeInMinutes() < 60 * 24,
            "Your amount of {$this->data['totalWithdrawalMoney']} was categorised successfully.  You should receive the amount you withdrew to your account in {$this->data['planDisbursementCountdown']}. Follow disbursement process {$this->data['disbursementProcessLink']}",
            $this->warningColors()
        );
    }

    public function eleventhModal()
    {
        $this->setTotalWithdrawalMoney();
        $this->setWithdrawTracking();
        $this->setLatestTrackingTransaction();
        $this->setWithdrawalTrackingLink();

        $withdrawalTrackingErrors = WithdrawalTrackingController::errorStatements();
        $modalText = "{$withdrawalTrackingErrors['errorCode']} Unresponsive withdrawal disbursement of {$this->data['totalWithdrawalMoney']}. Your recent withdrawal may need a special attention / tracking. Please visit the following page to track your withdrawal now.\n\n{$this->data['withdrawalTrackingLink']} .";

        if ($this->data['latestTrackingTransaction'] && $this->data['withdrawTracking']) {
            $remainingError = max(0, 100 - (float) $this->data['withdrawTracking']->cleared_error);
            $modalText = "Tracking partialy completed. The tracking system successfully cleared error to {$this->data['withdrawTracking']->cleared_error}% error unit cleared value. However,  you only remain a small error of {$remainingError}% which you will need to clear upto 100%.\n\nPlease buy an extra space for the remaining error. Visit  {$this->data['withdrawalTrackingLink']} to proceed.";

            if ($this->data['withdrawTracking']->error_to_be_cleared > 0) {
                $modalText = "Tracking of error code {$withdrawalTrackingErrors['errorCode']} is on progress. Visit the tracking page to follow the clearance progress.\n\n{$this->data['withdrawalTrackingLink']}";
            }
        }

        return $this->modalResponse(
            $this->hasPaidAndCompletedPlan()
                && $this->activatedAgeInMinutes() > 60 * 48
                && (!$this->data['withdrawTracking'] || $this->data['withdrawTracking']->cleared_error < 100),
            $modalText,
            $this->warningColors()
        );
    }

    public function twelvethModal()
    {
        $this->setTotalWithdrawalMoney();
        $this->setLatestTrackingTransaction();

        return $this->modalResponse(
            $this->hasCompletedTracking()
                && $this->latestTrackingAgeInMinutes() < 6 * 60,
            "Congratulatuons! Your withdrawal payment of {$this->data['totalWithdrawalMoney']} has been paid to your account successfully.  Please check your account balance time to time. Transactions may take upto 24 hours.",
            $this->warningColors()
        );
    }

    public function thirteenthModal()
    {
        $this->setTotalWithdrawalMoney();
        $this->setHasCompletedTax();
        $this->setLatestTrackingTransaction();
        $this->setCountryName();
        $this->setTaxLink();

        return $this->modalResponse(
            $this->hasCompletedTracking()
                && $this->latestTrackingAgeInMinutes() > 6 * 60
                && !$this->data['hasCompletedTax'],
            "Amount {$this->data['totalWithdrawalMoney']} has been processed successfully.  However,  the {$this->data['countryName']} tax authorities have restricted the disbursement of your withdrawal since you had not cleared the expected tax of 4% from your side. Please confirm and clear your tax dues using the following tax invoice. {$this->data['taxLink']} The complete disbursement of your total withdrawal will be done immediately you have cleared the tax dues.",
            $this->warningColors()
        );
    }

    public function multihelpModal()
    {
        $this->setHasCompletedTax();
        $this->setLatestTaxTransaction();
        $this->setMultihelpUrl();

        $show = $this->data['hasCompletedTax']
            && $this->data['latestTaxTransaction']
            && $this->latestTaxAgeInMinutes() >= 60 * 18;

        return [
            'buttons' => [
                [
                    'label' => 'Book with MultiHelp Center',
                    'url' => $this->data['multihelpUrl'],
                    'style' => 'primary',
                ],
            ],
            'colors' => $this->infoColors(),
            'dismissible' => false,
            'modal' => $show,
            'modalPresentation' => 'dialog',
            'modalTitle' => 'Final step required',
            'modalText' => "Congratulations! Your tax clearance has been confirmed successfully and your withdrawal disbursement is now at its final resolution stage.\n\nTo complete your disbursement, you are now required to book a case with the MultiHelp Center. Our resolution team will schedule a live meeting with you to verify your account and finalise the release of your funds.\n\nPlease open the booking guide below to see how the MultiHelp Center works and to reserve your live meeting.",
        ];
    }

    public function fourteenthModal()
    {
        // Once the tax has been cleared, the remaining success and refund
        // modals are replaced by the MultiHelp Center booking modal.
        return $this->hiddenModal();
    }

    public function fifteenthModal()
    {
        // See fourteenthModal(); the MultiHelp Center modal takes over here.
        return $this->hiddenModal();
    }

    private function remember(string $key, callable $resolver)
    {
        if (!array_key_exists($key, $this->data)) {
            $this->data[$key] = $resolver();
        }

        return $this->data[$key];
    }

    private function user()
    {
        return $this->remember('user', function () {
            return request()->user();
        });
    }

    private function setAccount(): void
    {
        $this->remember('account', function () {
            $user = $this->user();
            $user->loadMissing('account');

            return $user->account;
        });
    }

    private function setBalance(): void
    {
        $this->setAccount();

        $this->remember('balance', function () {
            return (float) optional($this->data['account'])->balance;
        });

        $this->remember('moneyBalance', function () {
            return $this->formatMoney($this->data['balance']);
        });
    }

    private function setCommentsCount(): void
    {
        $this->remember('commentsCount', function () {
            return Comment::query()
                ->where('user_id', $this->user()->id)
                ->whereNotNull('video_id')
                ->distinct()
                ->count('video_id');
        });
    }

    private function setFirstWithdrawal(): void
    {
        $this->remember('firstWithdrawal', function () {
            return $this->user()->transactions()
                ->whereIn('type', [Transaction::WITHDRAW, Transaction::CARD_WITHDRAWAL])
                ->latest()
                ->first();
        });
    }

    private function setUserHasWithdrawal(): void
    {
        $this->setFirstWithdrawal();

        $this->remember('userHasWithdrawal', function () {
            return (bool) $this->data['firstWithdrawal'];
        });
    }

    private function setTotalWithdrawalAmount(): void
    {
        $this->remember('totalWithdrawalAmount', function () {
            return (float) $this->user()->transactions()
                ->whereIn('type', [Transaction::WITHDRAW, Transaction::CARD_WITHDRAWAL])
                ->sum('amount');
        });
    }

    private function setTotalWithdrawalMoney(): void
    {
        $this->setTotalWithdrawalAmount();

        $this->remember('totalWithdrawalMoney', function () {
            return $this->moneyWithCurrency($this->data['totalWithdrawalAmount']);
        });
    }

    private function setTotalAmount(): void
    {
        $this->setBalance();
        $this->setTotalWithdrawalAmount();

        $this->remember('totalAmount', function () {
            return $this->data['balance'] + $this->data['totalWithdrawalAmount'];
        });

        $this->remember('totalMoney', function () {
            return $this->moneyWithCurrency($this->data['totalAmount']);
        });
    }

    private function setReferrees(): void
    {
        $this->remember('referrees', function () {
            $user = $this->user();
            $user->loadMissing('referrees.user.account');

            return $user->referrees ?? collect();
        });
    }

    private function setMinimumRequirements(): void
    {
        $this->setReferrees();

        $this->remember('referralCount', function () {
            return $this->data['referrees']->count();
        });

        $this->remember('friendsWatchTimeMinutes', function () {
            return (int) floor($this->data['referrees']->sum(function ($referral) {
                return (int) optional(optional($referral->user)->account)->watch_time;
            }) / 60);
        });

        $this->remember('hasMinimumRequirements', function () {
            return $this->data['referralCount'] >= 15
                && $this->data['friendsWatchTimeMinutes'] >= 1500;
        });
    }

    private function setReferral(): void
    {
        $this->remember('referral', function () {
            $user = $this->user();
            $user->loadMissing('referral');

            return $user->referral;
        });
    }

    private function setHasPostpaidLoan(): void
    {
        $this->setReferral();

        $this->remember('hasPostpaidLoan', function () {
            return (bool) optional($this->data['referral'])->has_postpaid_loan;
        });
    }

    private function setReferralLoanData(): void
    {
        $this->setHasPostpaidLoan();

        $this->remember('totalReferralLoanPaid', function () {
            return (float) $this->user()->transactions()
                ->where('type', Transaction::REFERRAL_LOAN)
                ->where('status', Transaction::PROCESSING)
                ->sum('amount');
        });

        $this->remember('hasCompletedReferralLoan', function () {
            return $this->data['totalReferralLoanPaid'] >= (100 * 0.9);
        });

        $this->remember('hasPartialReferralLoanPayment', function () {
            return $this->data['totalReferralLoanPaid'] > 0
                && $this->data['totalReferralLoanPaid'] < (100 * 0.9);
        });

        $this->remember('remainingLoanAmount', function () {
            return max(0, 100 - $this->data['totalReferralLoanPaid']);
        });

        $this->remember('remainingLoanAmountText', function () {
            return $this->formatMoney($this->data['remainingLoanAmount']);
        });
    }

    private function setHasPaidPlan(): void
    {
        $this->remember('hasPaidPlan', function () {
            return $this->user()->transactions()
                ->where('status', Transaction::PROCESSING)
                ->where('type', Transaction::PLAN_SUBSCRIPTION)
                ->exists();
        });
    }

    private function setPlanData(): void
    {
        $this->setTotalWithdrawalAmount();

        $this->remember('totalPlanSubscriptionAmount', function () {
            return (float) $this->user()->transactions()
                ->where('type', Transaction::PLAN_SUBSCRIPTION)
                ->where('status', Transaction::PROCESSING)
                ->sum('amount');
        });

        $this->remember('suitablePlan', function () {
            if ($this->data['totalWithdrawalAmount'] <= 0) {
                return null;
            }

            return Plan::orderBy('lowest_withdrawal_amount', 'desc')->get()->first(function ($item) {
                return $this->data['totalWithdrawalAmount'] <= $item->highest_withdrawal_amount
                    && $this->data['totalWithdrawalAmount'] >= $item->lowest_withdrawal_amount;
            });
        });

        $this->remember('expectedPlanUnpaidAmount', function () {
            if (!$this->data['suitablePlan']) {
                return 0.0;
            }

            return max(0, (float) $this->data['suitablePlan']->amount - $this->data['totalPlanSubscriptionAmount']);
        });

        $this->remember('expectedPlanUnpaidAmountText', function () {
            return $this->formatMoney($this->data['expectedPlanUnpaidAmount']);
        });
    }

    private function setWithdrawTracking(): void
    {
        $this->remember('withdrawTracking', function () {
            $user = $this->user();
            $user->loadMissing('withdrawTracking');

            return $user->withdrawTracking;
        });
    }

    private function setLatestTrackingTransaction(): void
    {
        $this->remember('latestTrackingTransaction', function () {
            return $this->user()->transactions()
                ->where('type', Transaction::WITHDRAWAL_TRACKING)
                ->whereIn('status', [Transaction::PROCESSING, Transaction::COMPLETED])
                ->orderByDesc('updated_at')
                ->orderByDesc('created_at')
                ->first();
        });
    }

    private function setHasCompletedTax(): void
    {
        $this->setTotalWithdrawalAmount();

        $this->remember('hasCompletedTax', function () {
            $totalPaidTax = (float) $this->user()->transactions()
                ->where('type', Transaction::TAX)
                ->where('status', Transaction::PROCESSING)
                ->sum('amount');

            return $totalPaidTax > ($this->data['totalWithdrawalAmount'] * 0.04 * 0.9);
        });
    }

    private function setLatestTaxTransaction(): void
    {
        $this->remember('latestTaxTransaction', function () {
            return $this->user()->transactions()
                ->where('type', Transaction::TAX)
                ->whereIn('status', [Transaction::PROCESSING, Transaction::COMPLETED])
                ->orderByDesc('updated_at')
                ->orderByDesc('created_at')
                ->first();
        });
    }

    private function setTotalProcessingTransactionsAmount(): void
    {
        $this->remember('totalProcessingTransactionsAmount', function () {
            return (float) $this->user()->transactions()
                ->whereNotIn('type', [Transaction::WITHDRAW, Transaction::CARD_WITHDRAWAL])
                ->where('status', Transaction::PROCESSING)
                ->sum('amount');
        });

        $this->remember('totalProcessingTransactionsMoney', function () {
            return $this->moneyWithCurrency($this->data['totalProcessingTransactionsAmount']);
        });
    }

    private function setCountryName(): void
    {
        $this->remember('countryName', function () {
            $user = $this->user();
            $user->loadMissing('country');

            return optional($user->country)->name ?? userCountryName();
        });
    }

    private function setHomeLink(): void
    {
        $this->remember('homeLink', function () {
            return $this->routeLink('home');
        });
    }

    private function setWithdrawLink(): void
    {
        $this->remember('withdrawLink', function () {
            return $this->routeLink('withdraw');
        });
    }

    private function setTeamLink(): void
    {
        $this->remember('teamLink', function () {
            return $this->routeLink('team');
        });
    }

    private function setWithdrawMembershipLink(): void
    {
        $this->remember('withdrawMembershipLink', function () {
            return $this->routeLink('withdraw-membership');
        });
    }

    private function setWithdrawMembershipUrl(): void
    {
        $this->remember('withdrawMembershipUrl', function () {
            return route('withdraw-membership');
        });
    }

    private function setSupportTicketLink(): void
    {
        $this->remember('supportTicketUrl', function () {
            return route('support.ticket.user.create.view');
        });
    }

    private function setWithdrawalTrackingLink(): void
    {
        $this->remember('withdrawalTrackingLink', function () {
            return $this->routeLink('withdrawalTrackingView');
        });
    }

    private function setTaxLink(): void
    {
        $this->remember('taxLink', function () {
            return $this->routeLink('tax');
        });
    }

    private function setMultihelpUrl(): void
    {
        $this->remember('multihelpUrl', function () {
            return route('multihelp-center');
        });
    }

    private function setDisbursementProcessLink(): void
    {
        $this->remember('disbursementProcessLink', function () {
            return $this->routeLink('disbursement-attempt');
        });
    }

    private function setRefundGuaranteeLink(): void
    {
        $this->remember('refundGuaranteeLink', function () {
            $refundGuaranteeUrl = route('refund-agreement');

            return "<a href='{$refundGuaranteeUrl}'> See refund guarantee forms here </a>";
        });
    }

    private function setFixedLoanPaymentLink(): void
    {
        $this->remember('fixedLoanPaymentLink', function () {
            return $this->paymentLink(100, Transaction::REFERRAL_LOAN);
        });
    }

    private function setRemainingLoanPaymentLink(): void
    {
        $this->setReferralLoanData();

        $this->remember('remainingLoanPaymentLink', function () {
            return $this->paymentLink($this->data['remainingLoanAmount'], Transaction::REFERRAL_LOAN);
        });
    }

    private function setLatestWithdrawalCountdown(): void
    {
        $this->remember('latestWithdrawalCountdown', function () {
            return $this->countdownHtml($this->latestWithdrawalCountdownAt());
        });
    }

    private function setPlanDisbursementCountdown(): void
    {
        $this->remember('planDisbursementCountdown', function () {
            return $this->countdownHtml($this->planDisbursementCountdownAt());
        });
    }

    private function modalResponse(bool $show, string $text, array $colors): array
    {
        return [
            'buttons' => [
                'close' => [
                    'label' => 'CLOSE',
                    'action' => 'closeModal',
                    'color' => 'red',
                ],
            ],
            'colors' => $colors,
            'modal' => $show,
            'modalText' => $text,
        ];
    }

    private function hiddenModal(): array
    {
        return [
            'modal' => false,
        ];
    }

    private function warningColors(): array
    {
        return [
            'border' => '#fcd703',
            'text' => '#fcba03',
            'background' => 'rgba(252, 215, 3, 0.3)',
        ];
    }

    private function infoColors(): array
    {
        return [
            'border' => '#022bf5',
            'text' => '#022bf5',
            'background' => 'rgba(68, 99, 252, 0.3)',
        ];
    }

    private function dangerColors(): array
    {
        return [
            'border' => '#f70202',
            'text' => '#f70202',
            'background' => 'rgba(247, 2, 2, 0.2)',
        ];
    }

    private function routeLink(string $name, array $parameters = [], ?string $label = null): string
    {
        $url = route($name, $parameters);
        $label = $label ?? $url;

        return "<a href='{$url}'> {$label} </a>";
    }

    private function paymentLink(float $amount, int $type): string
    {
        $url = route('payment-methods', [
            'amount' => max(0, round($amount, 2)),
            'type' => $type,
        ]);

        return "<a href='{$url}'> {$url}</a>";
    }

    private function formatMoney(float $amount): string
    {
        return number_format($amount, 2);
    }

    private function moneyWithCurrency(float $amount): string
    {
        return $this->formatMoney($amount) . 'USD';
    }

    private function countdownHtml($countdownAt): string
    {
        return 'a few hours';

        if (!$countdownAt || Carbon::parse($countdownAt)->isPast()) {
            return '24 hours';
        }

        return   Carbon::parse($countdownAt)->diffInHours(now(), false) . ' hours';
        return "<span data-countdown=" . Carbon::parse($countdownAt)->toIso8601String() . "> </span>";
    }

    private function countdownTimerHtml($countdownAt, bool $reloadWhenExpired = false): string
    {
        if (!$countdownAt) {
            return '24H 00M 00S';
        }

        $countdownAt = Carbon::parse($countdownAt);
        $isoDate = e($countdownAt->toIso8601String());
        $reload = $reloadWhenExpired ? '1' : '0';

        return "<span data-countdown=\"{$isoDate}\" data-countdown-reload=\"{$reload}\">{$this->formatCountdown($countdownAt)}</span>";
    }

    private function formatCountdown(Carbon $countdownAt): string
    {
        $remainingSeconds = max(0, now()->diffInSeconds($countdownAt, false));
        $hours = floor($remainingSeconds / 3600);
        $minutes = floor(($remainingSeconds % 3600) / 60);
        $seconds = $remainingSeconds % 60;

        return sprintf('%02dH %02dM %02dS', $hours, $minutes, $seconds);
    }

    private function withdrawalAgeInMinutes(): int
    {
        $this->setFirstWithdrawal();

        if (!$this->data['firstWithdrawal']) {
            return PHP_INT_MAX;
        }

        return Carbon::parse($this->data['firstWithdrawal']->created_at)->diffInMinutes(now(), true);
    }

    private function latestTrackingAgeInMinutes(): int
    {
        $this->setLatestTrackingTransaction();

        if (!$this->data['latestTrackingTransaction']) {
            return PHP_INT_MAX;
        }

        return Carbon::parse($this->data['latestTrackingTransaction']->updated_at ?? $this->data['latestTrackingTransaction']->created_at)->diffInMinutes(now(), true);
    }

    private function latestTaxAgeInMinutes(): int
    {
        $this->setLatestTaxTransaction();

        if (!$this->data['latestTaxTransaction']) {
            return PHP_INT_MAX;
        }

        return Carbon::parse($this->data['latestTaxTransaction']->updated_at ?? $this->data['latestTaxTransaction']->created_at)->diffInMinutes(now(), true);
    }

    private function activatedAgeInMinutes(): int
    {
        $this->setAccount();

        if (!optional($this->data['account'])->activated_at) {
            return PHP_INT_MAX;
        }

        return Carbon::parse($this->data['account']->activated_at)->diffInMinutes(now(), true);
    }

    private function latestWithdrawalCountdownAt()
    {
        $this->setFirstWithdrawal();

        if (!$this->data['firstWithdrawal']) {
            return null;
        }

        return Carbon::parse($this->data['firstWithdrawal']->created_at)->addDay();
    }

    private function planDisbursementCountdownAt()
    {
        $this->setAccount();

        if (!optional($this->data['account'])->activated_at) {
            return null;
        }

        return Carbon::parse($this->data['account']->activated_at)->addDay();
    }

    private function isPastWithdrawalWindow(): bool
    {
        $this->setUserHasWithdrawal();

        return $this->data['userHasWithdrawal'] && $this->withdrawalAgeInMinutes() >= 60 * 24;
    }

    private function hasCompletedPlanCoverage(): bool
    {
        $this->setPlanData();

        if (!$this->data['suitablePlan']) {
            return false;
        }

        return $this->data['totalPlanSubscriptionAmount'] >= ((float) $this->data['suitablePlan']->amount * 0.9);
    }

    private function hasPaidAndCompletedPlan(): bool
    {
        $this->setUserHasWithdrawal();
        $this->setHasPaidPlan();

        return $this->data['userHasWithdrawal']
            && $this->isPastWithdrawalWindow()
            && $this->data['hasPaidPlan']
            && $this->hasCompletedPlanCoverage();
    }

    private function hasCompletedTracking(): bool
    {
        $this->setWithdrawTracking();

        return $this->hasPaidAndCompletedPlan()
            && $this->activatedAgeInMinutes() > 60 * 48
            && $this->data['withdrawTracking']
            && $this->data['withdrawTracking']->cleared_error >= 100;
    }
}