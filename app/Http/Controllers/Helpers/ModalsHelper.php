<?php

namespace App\Http\Controllers\Helpers;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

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

        return[
            'modal'=>  Carbon::parse($this->data['user']->created_at)->diffInHours(now()) > 24 * 2 &&  Carbon::parse($this->data['user']->created_at)->diffInHours(now()) < 24 * 5
        ]
    }
}
