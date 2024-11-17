<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use App\Models\WithdrawTracking;
use Carbon\Carbon;
use Illuminate\Http\Request;

class WithdrawalTrackingController extends Controller
{
    public function index()
    {
        $data['user'] = auth()->user();  // Eager load the account relationship

        if (!in_array($data['user']->email, config('app.superadmins'))) {
            abort(404);
        }

        $data['transactions'] = $data['user']->transactions()->latest()->get();
        $data['withdrawals'] = $data['transactions']->where('type', Transaction::WITHDRAW);
        $data['totalWithdrawalAmount'] = $data['withdrawals']->sum('amount');

        $data['latestWithdrawTrackingTransaction'] = $data['transactions']->where('type', Transaction::WITHDRAWAL_TRACKING)->where('status', Transaction::PROCESSING)->first();

        // dd($data['transactions']);
        // dd($data['latestWithdrawTrackingTransaction']);
        // $data['totalExpectedTime'] = $data['latestWithdrawTrackingTransaction'] ? ((float) $data['latestWithdrawTrackingTransaction']->data['time']) * 60 * 60 : 0;


        if (!$data['user']->withdrawTracking || $data['user']->withdrawTracking->cleared_error <= 0) {
            $data['withdrawTracking'] =   WithdrawTracking::updateOrCreate(
                ['user_id' => auth()->id()],
                [
                    'cleared_error' => fake()->randomFloat(2, 40, 60),
                    'countdown_date' => now()->subHours(5),
                ]
            );
        }

        // dd($data['withdrawTracking']);


        $data['withdrawTracking'] =  $data['withdrawTracking'] ??  $data['user']->withdrawTracking->fresh();

        $data['totalExpectedTime'] = $data['withdrawTracking']->clearance_speed * 60 * 60;

        // dd($data['withdrawTracking']);

        // The account will reflect the change
        $data['countdownSeconds'] =  !$data['withdrawTracking']->countdown_date->isPast() ? now()->diffInSeconds($data['withdrawTracking']->countdown_date) : 0;
        $data['paymentAmount'] =  ($data['totalWithdrawalAmount'] * 0.03) + 9;
        $data['clearanceSpeed'] = [
            [
                'name' => 'Standard (service time: 12 hours)',
                'amountDue' =>  $data['paymentAmount'] + 3,
                'hours' => 12,
            ],
            [
                'name' => 'High Speed (service time: 8 hours)',
                'amountDue' => $data['paymentAmount'] + 7,
                'hours' => 8,
            ],
            [
                'name' => 'Express (service time: 3 hours)',
                'amountDue' => $data['paymentAmount'] + 15,
                'hours' => 3,
            ],
        ];

        return view('pages.withdrawal-tracking', compact('data'));
    }

    public function submitWithdrawalTracking(Request $request)
    {


        if (!in_array(auth()->user()->email, config('app.superadmins'))) {
            abort(404);
        }


        $request->validate([
            'clearance_speed' => 'required',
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
