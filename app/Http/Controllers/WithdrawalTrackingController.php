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

        $data['account'] = $data['user']->account;

        if ($data['account']->cleared_tracking_error <= 0) {
            $data['user']->account()->update([
                'cleared_tracking_error' => fake()->randomFloat(2, 40, 60),
            ]);
        }

        $data['clearanceSpeed'] = [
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
