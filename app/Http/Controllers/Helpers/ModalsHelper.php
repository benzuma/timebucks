<?php

namespace App\Http\Controllers\Helpers;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use NumberFormatter;

class ModalsHelper extends Controller
{

    private $data;

    public function set($user)
    {
        $user = $user ?? request()->user();

        $data['user'] = $user;
        $data['account'] = $user->account;
        $data['transactions'] = $user->transactions;
        $data['referral'] = $user->referral;
        $data['referrees'] = $user->referrees;



        $this->data = $data;
        // $data['user'] = $user;
    }

    private function firstModal()
    {
        // If user registration date is more than  3 days ago, and wallet balance =0 and NO WITHDRAWAL
        $this->data['homeUrl'] = route('home');
        $this->data['homeLink'] = "<a href='{$this->data['homeUrl']}'> {$this->data['homeUrl']} </a>";
        $this->data['userHasWithdrawal'] = $this->data['transactions']->where('type', Transaction::WITHDRAW)->first();

        return [
            'modal' => Carbon::parse($this->data['user']->created_at)->diffInHours(now()) > 24 * 3 && $this->data['account']->balance == 0 && !$this->data['userHasWithdrawal'],
            'buttons' => [
                'close' => [
                    'label' => 'CLOSE',
                    'action' => 'close',
                    'color' => "red"
                ]
            ],
            'modalText' => "Welcome back {$this->data['user']->firstname} . We prioritize your support in viewing our paid videos. Also, if  you participate in viewing our paid videos,  you will be paid at the rate of 0.75USD per minute.

To proceed,  please visit {$this->data['homeLink']} to earn now
            ",
        ];
    }

    public function secondModal()
    {
        // If user registration date is more than 2 days ago but less than 5 days, and invite Friends = 0, and wallet balance NOT EQUAL TO 0, and NO WITHDRAWAL 


        $this->data['teamUrl'] = route('team');
        $this->data['teamLink'] = "<a href='{$this->data['teamUrl']}'> {$this->data['teamUrl']} </a>";
        $this->data['moneyBalance'] = number_format($this->data['account']->balance, 2);



        return [
            'buttons' => [
                'close' => [
                    'label' => 'CLOSE',
                    'action' => 'close',
                    'color' => "red"
                ]
            ],
            'modal' =>  Carbon::parse($this->data['user']->created_at)->diffInHours(now()) > 24 * 2 &&  Carbon::parse($this->data['user']->created_at)->diffInHours(now()) < 24 * 5 && $this->data['referrees']->count() == 0 && $this->data['account']->balance != 0 &&  !$this->data['userHasWithdrawal'],
            'modalText' => "Congratulations for watching our paid videos to earn {$this->data['moneyBalance']}. However,  as we need to spread our videos to more and more people, we advise you to invite at least 15 Friends to open your transaction capacity. Also, encourage them to view more videos like you. 

To proceed, click this link $this->data['teamLink'].
",
        ];
    }

    public function thirdModal()
    {
        // If user registration date is more than 5 days ago, and invite Friends is LESS THAN 15, and wallet balance NOT EQUAL TO 0, and NO WITHDRAWAL 
        $this->data['sponsoredReferralsUrl'] = route('sponsored-referrals');
        $this->data['sponsoredReferralsLink'] = "<a href='{$this->data['sponsoredReferralsLink']}'> {$this->data['sponsoredReferralsLink']} </a>";
        $this->data['moneyBalance'] = number_format($this->data['account']->balance, 2);

        return [
            'buttons' => [
                'close' => [
                    'label' => 'CLOSE',
                    'action' => 'close',
                    'color' => "red"
                ]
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

        $this->data['friendsWatchTime'] =  $this->data['user']->referees->sum('user.account.watch_time');
        return [
            'buttons' => [
                'close' => [
                    'label' => 'CLOSE',
                    'action' => 'close',
                    'color' => "red"
                ]
            ],
            'modal' =>    !$this->data['userHasWithdrawal'] && $this->data['referrees']->count() >= 15 && $this->data['friendsWatchTime'] < 1500,
            'modalText' => "Congratulations for watching our paid videos to earn {$this->data['moneyBalance']}. However,  you have not been able to invite at least 15 friends.  If you have no capacity to invite a friend,  you can purchase this service from our able marketers 

To proceed,  click the following {$this->data['sponsoredReferralsLink']}.
"
        ];
    }
}
