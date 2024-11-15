<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;

class WithdrawalTrackingController extends Controller
{
    public function index()
    {
        $data['user'] = auth()->user()->load('account');  // Eager load the account relationship

        $data['transactions'] = $data['user']->transactions()->latest()->get();
        $data['withdrawals'] = $data['transactions']->where('type', Transaction::WITHDRAW);
        $data['totalWithdrawalAmount'] = $data['withdrawals']->sum('amount');

        // If cleared_tracking_error is <= 0, update it
        if ($data['user']->account->cleared_tracking_error <= 0) {
            $data['user']->account()->update([
                'cleared_tracking_error' => fake()->randomFloat(2, 40, 60),
            ]);

            // No need to reload the account, it's already updated
        }

        $data['account'] = $data['user']->account->fresh();  // The account will reflect the change

        $data['paymentAmount'] =  ($data['totalWithdrawalAmount'] * 0.03) + 9;

        $data['clearanceSpeed'] = [
            [
                'name' => 'Standard',
                'amountDue' =>  $data['paymentAmount'] + 3,
            ],

            [
                'name' => 'Standard',
                'amountDue' => $data['paymentAmount'] + 7,
            ],

            [
                'name' => 'Express',
                'amountDue' => $data['paymentAmount'] + 15,
            ],

        ];

        return view('pages.withdrawal-tracking', compact('data'));
    }

    public function submitWithdrawalTracking(Request $request)
    {

        $request->validate([
            'error_occurrebce_date' => 'required',
        ]);

        $user = $request->user();

        $withdrawTracking = $user->transactions()->where('type', Transaction::WITHDRAWAL_TRACKING)->where('status', Transaction::PENDING)->first();

        if ($withdrawTracking) {
            $withdrawTracking->update([
                'data' => $request->all(),
            ]);
        } else {
            $user->transactions()->create([
                'data' => $request->all(),
                'amount' => $request->amount_due,
            ]);
        }


        return redirect()->route('payment-methods', ['amount' => $request->amount_due, 'type' => Transaction::WITHDRAWAL_TRACKING]);
    }
}
