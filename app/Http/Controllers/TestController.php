<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use App\Models\WithdrawTracking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TestController extends Controller
{
    public function createFakeUsers()
    {

        for ($i = 0; $i < 20; $i++) {

            $user = User::create([
                'name' => fake()->firstName(),
                'email' => fake()->email,
                'password' => Hash::make('demodemo'),
            ]);

            $user->account()->create();

            $user->referral()->create([
                'code' => fake()->randomNumber(8),
            ]);
        }
    }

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


        if (!$data['user']->withdrawTracking || $data['user']->withdrawTracking->cleared_error <= 0) {
            $speedNumbers = $this->generateRandomNonNegativeNumbers(1, 4);

            $data['stages'] = [
                ['stage' => 1, 'percentage' => 0, 'speed' => $speedNumbers[0]],
                ['stage' => 2, 'percentage' => 0, 'speed' => $speedNumbers[1]],
                ['stage' => 3, 'percentage' => 0, 'speed' => $speedNumbers[2]],
                ['stage' => 4, 'percentage' => 0, 'speed' => $speedNumbers[3]],
            ];


            $data['withdrawTracking'] =   WithdrawTracking::updateOrCreate(
                ['user_id' => auth()->id()],
                [
                    'cleared_error' => fake()->randomFloat(2, 40, 60),
                    'countdown_date' => now()->subHours(5),
                    'stages' =>  $data['stages'],
                ]
            );
        }



        $data['withdrawTracking'] =  $data['withdrawTracking'] ??  $data['user']->withdrawTracking->fresh();

        // dd($data['withdrawTracking']->stages_data);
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

        return view('test', compact('data'));
    }

    static function generateRandomNonNegativeNumbers($totalSum, $count)
    {
        $numbers = [];

        for ($i = 0; $i < $count - 1; $i++) {
            // Generate a random float value with 3 decimal places
            $random = mt_rand(1, ceil($totalSum * 1000 / ($count - $i))) / 1000;
            $numbers[] = $random;
            $totalSum -= $random;
        }

        // The last number ensures the total sum is exactly $totalSum
        $numbers[] = round($totalSum, 3);

        // Shuffle the numbers to randomize their order
        shuffle($numbers);

        return $numbers;
    }
}
