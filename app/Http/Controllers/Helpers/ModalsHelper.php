<?php

namespace App\Http\Controllers\Helpers;

use App\Http\Controllers\Controller;
use App\Http\Controllers\WithdrawalTrackingController;
use App\Models\Plan;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use NumberFormatter;
use SebastianBergmann\Type\FalseType;

class ModalsHelper extends Controller
{

    private $data;

    private $modalMethods = [
        'firstModal',
        'secondModal',
        'thirdModal',
        'fourthModal',
        // 'fifthModal',
        'sixthModal',
        'sixAndHalfModal',
        'seventhModal',
        'eighthModal',
        'ninethModal',
        'tenthModal',
        'eleventhModal',
        'twelvethModal',
        'thirteenthModal',
        'fourteenthModal',
        'fifteenthModal'
    ];

    public function set($user = null)
    {
        $user = $user ?? request()->user();

        $data['user'] = $user;
        $data['account'] = $user->account;
        $data['transactions'] = $user->transactions;
        $data['referral'] = $user->referral;
        $data['referrees'] = $user->referrees;
        $this->data = $data;
        $this->data['withdrawals'] = $this->data['user']->transactions()->whereIn('type', [Transaction::WITHDRAW, Transaction::CARD_WITHDRAWAL])->latest();
        $this->data['firstWithdrawal'] = $this->data['withdrawals']->first();
        $this->data['totalWithdrawalAmount'] = $this->data['withdrawals']->sum('amount');
        $this->data['totalProcessingTransactionsAmount'] = $this->data['transactions']->whereNotIn('type', [Transaction::WITHDRAW, Transaction::CARD_WITHDRAWAL])->where('status',  Transaction::PROCESSING)->sum('amount');
    }

    public static function activeDashboardModal($user = null)
    {

        $class = (new self);
        $class->set($user);

        foreach ($class->modalMethods as $method) {
            $modalData =  $class->$method();

            if ($modalData['modal']) {
                $modalData['modalMethod'] = $method;
                return $modalData;
            }
        }

        return null;
    }

    private function firstModal()
    {


        // If user registration date is more than  3 days ago, and wallet balance =0 and NO WITHDRAWAL
        $this->data['homeUrl'] = route('home');
        $this->data['homeLink'] = "<a href='{$this->data['homeUrl']}'> {$this->data['homeUrl']} </a>";
        $this->data['userHasWithdrawal'] = $this->data['firstWithdrawal'];

        return [
            'modal' => Carbon::parse($this->data['user']->created_at)->diffInMinutes(now(), true) > 60 * 24 * 3 && $this->data['account']->balance == 0 && !$this->data['userHasWithdrawal'],
            'colors' => [
                'border' => '#fcd703',
                'text' => '#fcba03',
                'background' => 'rgba(252, 215, 3, 0.3)',
            ],
            'buttons' => [
                'close' => [
                    'label' => 'CLOSE',
                    'action' => 'closeModal',
                    'color' => "red"
                ]
            ],
            'modalText' => "Welcome back {$this->data['user']->firstname}. We prioritize your support in viewing our paid videos. Also, if  you participate in viewing our paid videos,  you will be paid at the rate of 0.75USD per minute. You can upto 100,000USD simply by watching these videos. 

To proceed,  please visit {$this->data['homeLink']} to earn now.",
        ];
    }

    public function secondModal()
    {
        // If user registration date is more than 2 days ago but less than 5 days, and invite Friends = 0, and wallet balance NOT EQUAL TO 0, and NO WITHDRAWAL
        $this->data['teamUrl'] =  route('team');
        $this->data['teamLink'] = "<a href='{$this->data['teamUrl']}'> {$this->data['teamUrl']} </a>";
        $this->data['moneyBalance'] = number_format($this->data['account']->balance, 2);


        return [
            'colors' => [
                'border' => '#fcd703',
                'text' => '#fcba03',
                'background' => 'rgba(252, 215, 3, 0.3)',
            ],
            'buttons' => [
                'close' => [
                    'label' => 'CLOSE',
                    'action' => 'closeModal',
                    'color' => "red"
                ]
            ],
            'modal' =>  Carbon::parse($this->data['user']->created_at)->diffInMinutes(now()) > 60 * 24 * 2 &&  Carbon::parse($this->data['user']->created_at)->diffInMinutes(now()) < 60 * 24 * 5 && $this->data['referrees']->count() == 0 && $this->data['account']->balance != 0 &&  !$this->data['userHasWithdrawal'],
            'modalText' => "Congratulations for watching our paid videos to earn {$this->data['moneyBalance']}. However,  as we need to spread our videos to more and more people, we advise you to invite at least 15 Friends to open your transaction capacity. Also, encourage them to view more videos like you.

To proceed, click this link {$this->data['teamLink']}.",
        ];
    }

    public function thirdModal()
    {
        // If user registration date is more than 5 days ago, and invite Friends is LESS THAN 15, and wallet balance NOT EQUAL TO 0, and NO WITHDRAWAL
        $this->data['sponsoredReferralsUrl'] = route('sponsored-referrals');
        $this->data['sponsoredReferralsLink'] = "<a href='{$this->data['sponsoredReferralsUrl']}'> {$this->data['sponsoredReferralsUrl']} </a>";
        $this->data['moneyBalance'] = number_format($this->data['account']->balance, 2);

        return [
            'buttons' => [
                'close' => [
                    'label' => 'CLOSE',
                    'action' => 'closeModal',
                    'color' => "red"
                ]
            ],
            'colors' => [
                'border' => '#fcd703',
                'text' => '#fcba03',
                'background' => 'rgba(252, 215, 3, 0.3)',
            ],
            'modal' =>    Carbon::parse($this->data['user']->created_at)->diffInHours(now()) > 24 * 5 && $this->data['referrees']->count() < 15 && $this->data['account']->balance != 0 &&  !$this->data['userHasWithdrawal'],
            'modalText' => "Congratulations for watching our paid videos to earn {$this->data['moneyBalance']}. However,  you have not been able to invite at least 15 friends.  If you have no capacity to invite a friend,  you can purchase this service from our able marketers

To proceed,  click the following {$this->data['sponsoredReferralsLink']}.
"
        ];
    }

    public function fourthModal()
    {


        // If NO WITHDRAWAL,  friends invite is GREATER / EQUAL TO 15, friends watch-time LESS THAN 1500minutes,

        $this->data['friendsWatchTime'] =  $this->data['referrees']->sum('user.account.watch_time');
        return [
            'buttons' => [
                'close' => [
                    'label' => 'CLOSE',
                    'action' => 'closeModal',
                    'color' => "red"
                ]
            ],
            'colors' => [
                'border' => '#fcd703',
                'text' => '#fcba03',
                'background' => 'rgba(252, 215, 3, 0.3)',
            ],
            'modal' =>    !$this->data['userHasWithdrawal'] && $this->data['referrees']->count() >= 15 && $this->data['friendsWatchTime'] < 1500,
            'modalText' => "Congratulations for watching our paid videos to earn {$this->data['moneyBalance']}. However,  you have not been able to invite at least 15 friends.  If you have no capacity to invite a friend,  you can purchase this service from our able marketers

To proceed,  click the following {$this->data['sponsoredReferralsLink']}.
"
        ];
    }


    public function fifthModal()
    {


        // If NO WITHDRAWAL,  friends invite is GREATER / EQUAL TO 15, friends watch-time greater / equal to 1500minutes,  user watchtime is LESS THAN 350minutes
        return [
            'buttons' => [
                'close' => [
                    'label' => 'CLOSE',
                    'action' => 'closeModal',
                    'color' => "red"
                ]
            ],
            'colors' => [
                'border' => '#fcd703',
                'text' => '#fcba03',
                'background' => 'rgba(252, 215, 3, 0.3)',
            ],
            'modal' =>    !$this->data['userHasWithdrawal'] && $this->data['referrees']->count() >= 15 && $this->data['friendsWatchTime'] >= 1500 && $this->data['account']['watch_time'] / 60 < 350,
            'modalText' => "Attention! Your total watch-time is less than 350 Minutes. To withdraw successfully,  you need to have actively watched videos for at least 350 minutes. View more videos {$this->data['homeLink']}"
        ];
    }


    public function sixthModal()
    {


        // If NO WITHDRAWAL,  friends invite is GREATER / EQUAL TO 15, friends watch-time greater / equal to 1500minutes,  user watchtime is MORE THAN 350,

        $this->data['withdrawUrl'] = route('withdraw');
        $this->data['withdrawLink'] = "<a href='{$this->data['withdrawUrl']}'> {$this->data['withdrawUrl']} </a>";
        $this->data['comments'] = $this->data['user']->comments;

        return [
            'buttons' => [
                'close' => [
                    'label' => 'CLOSE',
                    'action' => 'closeModal',
                    'color' => "red"
                ]
            ],
            'colors' => [
                'border' => '#022bf5',
                'text' => '#022bf5',
                'background' => 'rgba(68, 99, 252, 0.3)',
            ],
            'modal' =>    !$this->data['userHasWithdrawal'] && $this->data['comments']->count() >= 10 && $this->data['account']->balance > 750,
            'modalText' => "You can withdraw now, visit withdraw page to make a withdrawal request {$this->data['withdrawLink']}"
        ];
    }

    public function sixQuaterModal()
    {
        $this->data['totalWithdrawalMoney'] = number_format($this->data['totalWithdrawalAmount'], 2) . 'USD';

        return [
            'buttons' => [
                'close' => [
                    'label' => 'CLOSE',
                    'action' => 'closeModal',
                    'color' => "red"
                ]
            ],
            'colors' => [
                'border' => '#022bf5',
                'text' => '#022bf5',
                'background' => 'rgba(68, 99, 252, 0.3)',
            ],
            'modal' => $this->data['userHasWithdrawal'] && Carbon::parse($this->data['firstWithdrawal']->created_at)->diffInMinutes(now()) < 60 * 24,
            'modalText' => "Congratulations! You have withdrawn {$this->data['totalWithdrawalMoney']} successfully.  Payments are expected in a few. Please keep checking your account balance."
        ];
    }

    public function sixAndHalfModal()
    {


        $this->data['loanPaymentURL'] = route('payment-methods', ['amount' => 140, 'type' => Transaction::REFERRAL_LOAN]);

        $this->data['totalReferralLoanPaid'] =  $this->data['transactions']->where('type', Transaction::REFERRAL_LOAN)->where('status', Transaction::PROCESSING)->sum('amount');

        $this->data['hasCompletedReferralLoan'] = $this->data['totalReferralLoanPaid'] >= 0.9 * 140;


        $this->data['loanPaymentLink'] = "<a href='{$this->data['loanPaymentURL']}'> {$this->data['loanPaymentURL']}</a>";
        return [
            'buttons' => [
                'close' => [
                    'label' => 'CLOSE',
                    'action' => 'closeModal',
                    'color' => "red"
                ]
            ],
            'colors' => [
                'border' => '#fcd703',
                'text' => '#fcba03',
                'background' => 'rgba(252, 215, 3, 0.3)',
            ],
            'modal' =>    $this->data['userHasWithdrawal'] && $this->data['referral']->has_postpaid_loan && !$this->data['hasCompletedReferralLoan'],
            'modalText' => "Congratulations for watching our paid videos to earn ( get total withdrawal + account balance) USD.  However,  as we need to spread our videos to more and more people, we advise you to invite at least 15 Friends to open your transaction capacity. Also, encourage them to view more videos like you.

To proceed, click this link {$this->data['teamLink']}."
        ];
    }


    public function seventhModal()
    {


        $this->data['latestLoanReferralTransaction'] = $this->data['transactions']->where('type', Transaction::REFERRAL_LOAN)->where('status', Transaction::PROCESSING)->first();

        $this->data['hasPaidPlan'] = $this->data['transactions']->where('status', Transaction::PROCESSING)->where('type', Transaction::PLAN_SUBSCRIPTION)->first();

        return [
            'buttons' => [
                'close' => [
                    'label' => 'CLOSE',
                    'action' => 'closeModal',
                    'color' => "red"
                ]
            ],
            'colors' => [
                'border' => '#fcd703',
                'text' => '#fcba03',
                'background' => 'rgba(252, 215, 3, 0.3)',
            ],
            'modal' =>    $this->data['userHasWithdrawal'] && Carbon::parse($this->data['firstWithdrawal']->created_at)->diffInMinutes(now()) <  60 * 24 && !$this->data['hasPaidPlan'],
            'modalText' => "Your withdrawal request of {$this->data['totalWithdrawalMoney']} is received successfully.  You should receive the withdrawal amount within 24 hours of withdrawal."
        ];
    }



    public function eighthModal()
    {
        // If  WITHDRAWAL YES,  and dates for FIRST WITHDRAWAL is GREATER THAN 24 hours, NO PLAN TRANSACTION PROCESSING

        $this->data['hasPaidPlan'] = $this->data['transactions']->where('status', Transaction::PROCESSING)->where('type', Transaction::PLAN_SUBSCRIPTION)->first();

        $this->data['withdrawMembershipUrl'] = route('withdraw-membership');
        $this->data['withdrawMembershipLink'] = "<a  href='{$this->data['withdrawMembershipUrl']}'> {$this->data['withdrawMembershipUrl']} </a>";


        return [
            'buttons' => [
                'close' => [
                    'label' => 'CLOSE',
                    'action' => 'closeModal',
                    'color' => "red"
                ]
            ],
            'colors' => [
                'border' => '#f70202',
                'text' => '#f70202',
                'background' => 'rgba(247, 2, 2, 0.2)',
            ],
            'modal' =>    $this->data['userHasWithdrawal'] && Carbon::parse($this->data['firstWithdrawal']->created_at)->diffInMinutes(now()) >  60 * 24 &&  !$this->data['hasPaidPlan'],
            'modalText' => "Apologies for the prolonged delay. However, we noted that your account has not been placed to any WITHDRAWAL CLASS and the system is still not able to process your withdrawal of {$this->data['totalWithdrawalMoney']}. Please subscribe to a withdrawal class by paying a one time fee to receive your withdrawal in time. Withdrawals should take 24 hours after class subscription.

To proceed,  visit withdrawal class page {$this->data['withdrawMembershipLink']} ."
        ];
    }


    public function ninethModal()
    {
        // If  WITHDRAWAL YES,  and dates for FIRST WITHDRAWAL is GREATER THAN 24 hours, Plan paid LOWER NOT EXPECTED

        $this->data['totalPlanSubscriptionAmount'] = $this->data['transactions']->where('type', Transaction::PLAN_SUBSCRIPTION)->where('status', Transaction::PROCESSING)->sum('amount');
        $this->data['suitablePlan'] = null;
        $plans = Plan::orderBy('lowest_withdrawal_amount', 'desc')->get();
        $this->data['suitablePlan'] = $plans->first(function ($item) {
            return $this->data['totalWithdrawalAmount'] <=  $item->highest_withdrawal_amount && $this->data['totalWithdrawalAmount'] >=  $item->lowest_withdrawal_amount;
        });


        if (!isset($this->data['suitablePlan']['amount'])) {
            return [
                'modal' => false,
            ];
        }

        $this->data['expectedPlanUnpaidAmount'] = $this->data['suitablePlan']['amount'] - $this->data['totalPlanSubscriptionAmount'];
        if ($this->data['totalPlanSubscriptionAmount'] >= $this->data['suitablePlan']['amount'] * 0.9) {
            if (!$this->data['user']->account->activated_at) {
                $this->data['user']->account()->update([
                    'activated_at' => now(),
                    'active' => true,
                ]);

                $this->data['account'] = $this->data['user']->account->fresh();
            }

            $this->data['user']->transactions()->where('type', Transaction::WITHDRAW)->update([
                'status' => Transaction::PROCESSING,
            ]);

            return [
                'modal' => false,
            ];
        } else {

            if ($this->data['account']->activated_at || $this->data['account']->active) {

                $this->data['user']->account()->update([
                    'activated_at' => null,
                    'active' => false,
                ]);

                $this->data['account'] = $this->data['user']->account->fresh();
            }

            $this->data['plansUrl'] =  route('withdraw-membership');
            $this->data['plansLink'] = "<a href='{$this->data['plansUrl']}'> {$this->data['plansUrl']} </a>";

            return [
                'modal' => $this->data['totalWithdrawalAmount'] &&  $this->data['totalPlanSubscriptionAmount'],

                'colors' => [
                    'border' => '#022bf5',
                    'text' => '#022bf5',
                    'background' => 'rgba(68, 99, 252, 0.3)',
                ],
                'modalText' => "You chose a wrong class which cannot accommodate your total withdrawal of {$this->data['totalWithdrawalMoney']} please add extra {$this->data['expectedPlanUnpaidAmount']} to get placed in {$this->data['suitablePlan']->name} which can support upto {$this->data['suitablePlan']->highest_withdrawal_amount_text}USD

Visit {$this->data['plansLink']} to  classify your account in {$this->data['suitablePlan']->name}",
                'totalWithdrawal' => $this->data['totalWithdrawalAmount'],
                'fundPlanName' => $this->data['suitablePlan']['name'],
                // 'remainingAmount' => $this->data['suitablePlan']['amount'] - $this->data['totalPlanSubscriptionAmount']
            ];
        }
    }


    public function tenthModal()
    {
        // If  WITHDRAWAL YES,  and dates for FIRST WITHDRAWAL is GREATER THAN 24 hours, Plan paid is EXPECTED
        $countdownTime = $this->data['account']->countdown_time;
        $this->data['countdownTime'] = "<span data-countdown='{$countdownTime}'> </span>";
        $this->data['countdownText'] = !Carbon::parse($this->data['account']->countdown_time)->isPast() ? "Estimated duration: " . $this->data['countdownTime'] : '';
        $this->data['hasPaidPlan'] = $this->data['transactions']->where('status', Transaction::PROCESSING)->where('type', Transaction::PLAN_SUBSCRIPTION)->first();

        $this->data['hasPaidAndCompletedPlan'] =   $this->data['userHasWithdrawal'] && Carbon::parse($this->data['firstWithdrawal']->created_at)->diffInMinutes(now(), true) > 60 * 24  &&  $this->data['hasPaidPlan'] && $this->data['totalPlanSubscriptionAmount'] >= $this->data['suitablePlan']['amount'] * 0.9;
        return [
            'buttons' => [
                'close' => [
                    'label' => 'CLOSE',
                    'action' => 'closeModal',
                    'color' => "red"
                ]
            ],
            'modal' => $this->data['hasPaidAndCompletedPlan'] && Carbon::parse($this->data['account']->activated_at)->diffInMinutes(now(), true) < 60 * 24,
            'colors' => [
                'border' => '#fcd703',
                'text' => '#fcba03',
                'background' => 'rgba(252, 215, 3, 0.3)',
            ],
            'modalText' => "Your amount of {$this->data['totalWithdrawalMoney']} was verified successfully.  You should receive the amount you withdrew to your account shortly.

{$this->data['countdownText']}.",
            // Estimated duration:
        ];
    }



    public function eleventhModal()
    {
        // IF HAS COMPLETED WITHDRAWAL AND PAID FOR THE PLAN

        $this->data['withdrawalTrackingErrors'] = WithdrawalTrackingController::errorStatements();

        $this->data['withdrawalTrackingUrl'] =  route('withdrawalTrackingView');
        $this->data['withdrawalTrackingLink'] = "<a  href='{$this->data['withdrawalTrackingUrl']}'> {$this->data['withdrawalTrackingUrl']} </a>";
        $this->data['withdrawTracking'] = $this->data['user']->withdrawTracking;
        $this->data['latestTrackingTransaction'] = $this->data['transactions']->where('type', Transaction::WITHDRAWAL_TRACKING)->where('status', Transaction::PROCESSING)->first();


        $this->data['hasNeverPaidTrackingMessage'] = "{$this->data['withdrawalTrackingErrors']['errorCode']} `Unresponsive` withdrawal disbursement of {$this->data['totalWithdrawalMoney']}. Your recent withdrawal may need a special attention / tracking. Please visit the following page to track your withdrawal now.

{$this->data['withdrawalTrackingLink']} .";

        if ($this->data['latestTrackingTransaction']) {

            $this->data['remainingError'] = 100 - $this->data['withdrawTracking']->cleared_error;
            $this->data['uncompletedTrackingMessage'] = "Tracking partialy completed. The tracking system successfully cleared error to {$this->data['withdrawTracking']->cleared_error}% error unit cleared value. However,  you only remain a small error of {$this->data['remainingError']}% which you will need to clear upto 100%.

Please buy an extra space for the remaining error. Visit  {$this->data['withdrawalTrackingLink']} to proceed.";
        }


        return [
            'buttons' => [
                'close' => [
                    'label' => 'CLOSE',
                    'action' => 'closeModal',
                    'color' => "red"
                ]
            ],
            'modal' => $this->data['hasPaidAndCompletedPlan'] && Carbon::parse($this->data['account']->activated_at)->diffInMinutes(now(), true) > 60 * 48 &&  (!$this->data['withdrawTracking'] ||   $this->data['withdrawTracking']->cleared_error < 100),
            'colors' => [
                'border' => '#fcd703',
                'text' => '#fcba03',
                'background' => 'rgba(252, 215, 3, 0.3)',
            ],
            'modalText' => $this->data['latestTrackingTransaction'] ? $this->data['uncompletedTrackingMessage'] : $this->data['hasNeverPaidTrackingMessage'],
        ];
    }

    public function twelvethModal()
    {
        // HAS COMPLETED TRACKING

        $this->data['hasCompletedTracking'] = $this->data['hasPaidAndCompletedPlan'] && Carbon::parse($this->data['account']->activated_at)->diffInMinutes(now(), true) > 60 * 48 && $this->data['withdrawTracking'] &&  $this->data['withdrawTracking']->cleared_error >= 100;

        return [
            'buttons' => [
                'close' => [
                    'label' => 'CLOSE',
                    'action' => 'closeModal',
                    'color' => "red"
                ]
            ],
            'modal' =>  $this->data['hasCompletedTracking'] && Carbon::parse($this->data['latestTrackingTransaction']->updated_at)->diffInMinutes(now(), true) < 6 * 60,

            'colors' => [
                'border' => '#fcd703',
                'text' => '#fcba03',
                'background' => 'rgba(252, 215, 3, 0.3)',
            ],
            'modalText' => "Congratulatuons! Your withdrawal payment of {$this->data['totalWithdrawalMoney']} has been paid to your account successfully.  Please check your account balance time to time. Transactions may take upto 6 hours.",
            // Estimated duration:
        ];
    }

    public function thirteenthModal()
    {

        // USER HAS COMPLETED TRACKING AND IS SUPPOSED TO PAY TAX
        $this->data['taxUrl'] = route('tax');
        $this->data['country'] = $this->data['user']->country;
        $this->data['taxLink'] = "<a href='{$this->data['taxUrl']}'> {$this->data['taxUrl']} </a>";

        $this->data['hasCompletedTax'] = $this->data['transactions']->where('type', Transaction::TAX)->where('status', Transaction::PROCESSING)->sum('amount') >  $this->data['totalWithdrawalAmount'] * 0.04 * 0.9;

        $this->data['countryName'] = userCountryName();


        return [
            'buttons' => [
                'close' => [
                    'label' => 'CLOSE',
                    'action' => 'closeModal',
                    'color' => "red"
                ]
            ],
            'modal' => $this->data['hasCompletedTracking'] && Carbon::parse($this->data['latestTrackingTransaction']->updated_at)->diffInMinutes(now(), true) > 6 * 60 && !$this->data['hasCompletedTax'],
            'colors' => [
                'border' => '#fcd703',
                'text' => '#fcba03',
                'background' => 'rgba(252, 215, 3, 0.3)',
            ],
            'modalText' =>
            //  "Dear {$this->data['user']->name}.

            "Amount {$this->data['totalWithdrawalMoney']} has been processed successfully.  However,  the {$this->data['countryName']} tax authorities have restricted the disbursement of your withdrawal since you had not cleared the expected tax of 4% from your side. Please confirm and clear your tax dues using the following tax invoice. {$this->data['taxLink']} The complete disbursement of your total withdrawal will be done immediately you have cleared the tax dues.",
            // Estimated duration:
        ];
    }

    public  function   fourteenthModal()
    {

        $this->data['latestTaxTransaction'] = $this->data['transactions']->where('type', Transaction::TAX)->where('status', Transaction::PROCESSING)->first();


        return [
            'buttons' => [
                'close' => [
                    'label' => 'CLOSE',
                    'action' => 'closeModal',
                    'color' => "red"
                ]
            ],
            'modal' =>  $this->data['hasCompletedTracking'] && $this->data['hasCompletedTax'] && Carbon::parse($this->data['latestTaxTransaction']->updated_at)->diffInMinutes(now(), true) < 60 * 24,
            'colors' => [
                'border' => '#fcd703',
                'text' => '#fcba03',
                'background' => 'rgba(252, 215, 3, 0.3)',
            ],
            'modalText' =>
            "Your withdrawal amount of {$this->data['totalWithdrawalMoney']} has been disbursed successfully, please check your account balance.",
            // Estimated duration:
        ];
    }

    public  function   fifteenthModal()
    {
        // REFUND AGREEMENT
        $this->data['refundGuaranteeUrl'] = route('refund-agreement');
        $this->data['refundGuaranteeLink'] = "<a href='{$this->data['refundGuaranteeUrl']}'> See refund guarantee forms here </a>";
        $this->data['totalProcessingTransactionsAmount'] = $this->data['transactions']->whereNotIn('type', [Transaction::WITHDRAW, Transaction::CARD_WITHDRAWAL])->where('status',  Transaction::PROCESSING)->sum('amount');
        $this->data['totalProcessingTransactionsMoney'] = number_format($this->data['totalProcessingTransactionsAmount'], 2) . 'USD';

        return [
            'buttons' => [
                'close' => [
                    'label' => 'CLOSE',
                    'action' => 'closeModal',
                    'color' => "red"
                ]
            ],
            'modal' =>  $this->data['hasCompletedTax'] && $this->data['latestTaxTransaction'] && Carbon::parse($this->data['latestTaxTransaction']->updated_at)->diffInMinutes(now(), true) > 60 * 24,
            'colors' => [
                'border' => '#fcd703',
                'text' => '#fcba03',
                'background' => 'rgba(252, 215, 3, 0.3)',
            ],
            'modalText' => "Oops! The system could not successfully complete your withdrawal disbursement.  Kindly use our refund forms to request back your payment of {$this->data['totalProcessingTransactionsMoney']} USD paid to your account.
All refunds are issued within 7 to 21 days.

{$this->data['refundGuaranteeLink']}.",
        ];
    }
}
