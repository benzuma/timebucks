<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;

class WithdrawalTrackingController extends Controller
{
    public function index()
    {
        $data['user'] = auth()->user();
        $data['transactions'] = $data['user']->transactions()->latest()->get();
        $data['withdrawals'] = $data['transactions']->where('type', Transaction::WITHDRAW);
        $data['totalWithdrawalAmount'] = $data['withdrawals']->sum('amount');


        $data['plans'] = [
            [
                'name' => 'Standard',
                'amount' => ($data['totalWithdrawalAmount'] * 0.03) + 9 + 3,
            ],

            [
                'name' => 'Standard',
                'amount' => ($data['totalWithdrawalAmount'] * 0.03) + 9 + 7,
            ],

            [
                'name' => 'Express',
                'amount' => ($data['totalWithdrawalAmount'] * 0.03) + 9 + 3,
            ],

        ];

        return view('pages.withdrawal-tracking', compact('data'));
    }
}
