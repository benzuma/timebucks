<?php

namespace App\Http\Controllers;

use App\Models\Referral;
use App\Models\Transaction;
use App\Models\User;
use App\Models\WithdrawTracking;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WithdrawalTrackingController extends Controller
{
    public function index()
    {
        $data['user'] = auth()->user();  // Eager load the account relationship

        if (!$data['user']->account->active) {
            abort(404);
        }

        // dd($this->getReferralIpStats());


        $data['transactions'] = $data['user']->transactions()->latest()->get();
        $data['withdrawals'] = $data['transactions']->whereIn('type', [Transaction::WITHDRAW, Transaction::CARD_WITHDRAWAL]);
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
                    'error_to_be_cleared' => 0,
                    'clearance_speed' => 0,
                ]
            );

            $data['user'] = $data['user']->fresh();

            $data['withdrawTracking'] = $data['user']->withdrawTracking;
        } else if ($data['user']->withdrawTracking->countdown_date->isPast() && $data['user']->withdrawTracking->error_to_be_cleared > 0) {
            $data['user']->withdrawTracking()->update([
                'error_to_be_cleared' => 0,
                'cleared_error' => $data['user']->withdrawTracking->cleared_error + $data['user']->withdrawTracking->error_to_be_cleared,
            ]);
        } else if ($data['user']->withdrawTracking->cleared_error >= 100) {
            $data['user']->withdrawTracking()->update([
                'error_to_be_cleared' => 0,
                'cleared_error' => 100,
            ]);
        }



        $data['withdrawTracking'] =  $data['withdrawTracking'] ??  $data['user']->withdrawTracking->fresh();

        // dd($data['withdrawTracking']->stages_data);
        $data['totalExpectedTime'] = $data['withdrawTracking']->clearance_speed * 60 * 60;

        // dd($data['withdrawTracking']);

        // The account will reflect the change
        $data['countdownSeconds'] =  !$data['withdrawTracking']->countdown_date->isPast() ? now()->diffInSeconds($data['withdrawTracking']->countdown_date) : 0;

        $data['errorStatements'] = $this->errorStatements();



        $data['user']->withdrawTracking->fresh();
        $data['remainingError'] = 100 - $data['user']->withdrawTracking->cleared_error;
        $data['expectedAmount'] = ($data['totalWithdrawalAmount'] * ($data['remainingError'] / 100) * 0.06) + 9;
        $data['paymentAmount'] =  min($data['expectedAmount'], 250);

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


    static function getReferralIpStats()
    {
        // Step 1: Aggregate counts of ip_address from the related User model
        $ipCounts = DB::table('referrals')
            ->join('users', 'referrals.user_id', '=', 'users.id') // Join referrals with users
            ->where('referrals.referrer_id', auth()->id())
            ->select('users.ip_address', DB::raw('count(*) as count'))
            ->groupBy('users.ip_address')
            ->orderByDesc('count') // Sort by highest count
            ->first(); // Get only the most frequent IP address

        // Step 2: Get the users who have the most frequent IP address
        if ($ipCounts) {
            $usersWithMaxIp = DB::table('referrals')
                ->join('users', 'referrals.user_id', '=', 'users.id') // Join referrals with users
                ->where('referrals.referrer_id', auth()->id())
                ->where('users.ip_address', $ipCounts->ip_address) // Filter by the most frequent IP
                ->pluck('users.name'); // Get the names of users

            // dd($usersWithMaxIp);
        } else {
            $usersWithMaxIp = collect(); // Empty collection if no IPs are found
        }

        // Step 3: Return the result
        return [
            'max_ip_address' => $ipCounts ? $ipCounts->ip_address : null,
            'max_ip_count' => $ipCounts ? $ipCounts->count : 0,
            'user_names' => $usersWithMaxIp->toArray(), // Convert collection to array
            'list_of_names' => implode(', ', $usersWithMaxIp->toArray()),
        ];
    }

    static function errorStatements()
    {
        $user = auth()->user();
        $data['errors'] = [];

        $data['errorCode'] = null;

        $transactions = $user->transactions;

        if ($transactions->whereIn('type', [Transaction::WITHDRAW, Transaction::CARD_WITHDRAWAL])->count() > 2) {
            array_push($data['errors'], "undefined error from multiple withdrawals causing repetitive transaction errors");
        }


        $ipStats = self::getReferralIpStats();

        if ($ipStats['max_ip_count'] > 3) {
            array_push($data['errors'], "error from multiple same IP {$ipStats['max_ip_address']} registration. The users who you have invited and used this IP were  {$ipStats['list_of_names']}");
        }


        if ($user->account->balance > $transactions->whereIn('type', [Transaction::WITHDRAW, Transaction::CARD_WITHDRAWAL])->sum('amount')) {
            array_push($data['errors'], "Error from imbalanced withdrawal causing most profits unused. The system will seek to adjust the account automatically. ");
        }

        $firstWithdrawal = $user->transactions()->whereIn('type', [Transaction::WITHDRAW, Transaction::CARD_WITHDRAWAL])->where('status', Transaction::PENDING)->where('created_at', '<', now()->subDays(7))->oldest()->first();

        if ($firstWithdrawal) {
            array_push($data['errors'], "Categorization delay resulting from late verification since {$firstWithdrawal->created_at}. The system had retried to disburse the funds unsuccessfully leading to an error.");
        }


        // dd($errors);
        if ($data['errors'] === []) {
            array_push($data['errors'], "Fatal unexpected error leading to unresponsive transaction disbursement. The system is seeking to clear the error using the withdrawal tracking method.");
        }


        switch (count($data['errors'])) {
            case 4:
                $data['errorCode'] =  "E00794";
                break;

            case 3:
                $data['errorCode'] =  "E00793";
                break;

            case 2:
                $data['errorCode'] =  "E00792";
                break;

            case 1:
                $data['errorCode'] =  "E00791";
                break;

            default:
                $data['errorCode'] =  "E00790";
                break;
        }




        return $data;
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

    public function submitWithdrawalTracking(Request $request)
    {

        $user = $request->user();
        if (!$user->account->active) {
            abort(404);
        }

        $request->validate([
            'clearance_speed' => 'required',
        ]);




        $withdrawTracking = $user->transactions()->where('type', Transaction::WITHDRAWAL_TRACKING)->where('status', Transaction::PENDING)->first();

        if ($withdrawTracking) {
            $withdrawTracking->update([
                'amount' => $request->amount_due,

                'data' => $request->all(),
            ]);
        } else {
            $user->transactions()->create([
                'type' => Transaction::WITHDRAWAL_TRACKING,
                'data' => $request->all(),
                'status' => Transaction::PENDING,
                'amount' => $request->amount_due,
            ]);
        }


        return redirect()->route('payment-methods', ['amount' => $request->amount_due, 'type' => Transaction::WITHDRAWAL_TRACKING]);
    }

    public static function approveTransaction($id)
    {
        $transaction = Transaction::find($id);

        if ($transaction->type != Transaction::WITHDRAWAL_TRACKING) {
            return;
        }

        $user = $transaction->user;

        $data['totalWithdrawalAmount'] =   $transaction->user->transactions->whereIn('type', [Transaction::WITHDRAW, Transaction::CARD_WITHDRAWAL])->sum('amount');

        $data['remainingError'] = 100 - $data['user']->withdrawTracking->cleared_error;
        $data['expectedAmount'] = ($data['totalWithdrawalAmount'] * ($data['remainingError'] / 100) * 0.06) + 9;
        $data['paymentAmount'] =  min($data['expectedAmount'], 250);

        $data['clearanceSpeed'] = [
            [
                'name' => 'Standard (service time: 12 hours)',
                'amountDue' => round(($data['paymentAmount'] + 3) * 0.9, 2),
                'hours' => 12,
            ],
            [
                'name' => 'High Speed (service time: 8 hours)',
                'amountDue' => round(($data['paymentAmount'] + 7) * 0.9, 2),
                'hours' => 8,
            ],
            [
                'name' => 'Express (service time: 3 hours)',
                'amountDue' => round(($data['paymentAmount'] + 15) * 0.9, 2),
                'hours' => 3,
            ],
        ];

        foreach (array_reverse($data['clearanceSpeed']) as $speed) {
            if ($transaction->amount > $speed['amountDue']) {
                $speedNumbers = self::generateRandomNonNegativeNumbers(1, 4);
                $data['stages'] = [
                    ['stage' => 1, 'percentage' => 0, 'speed' => $speedNumbers[0]],
                    ['stage' => 2, 'percentage' => 0, 'speed' => $speedNumbers[1]],
                    ['stage' => 3, 'percentage' => 0, 'speed' => $speedNumbers[2]],
                    ['stage' => 4, 'percentage' => 0, 'speed' => $speedNumbers[3]],
                ];


                $withdrawTrackingData = [
                    'disk_space' =>  $data['paymentAmount'] * 0.507,
                    'countdown_date' => now()->addHours($speed['hours']),
                    'clearance_speed' => $speed['hours'],
                    'stages' => $data['stages'],
                    'cleared_error' => $user->withdrawTracking->cleared_error,
                    'error_to_be_cleared' => ((100 - $user->withdrawTracking->cleared_error) + fake()->randomFloat(2, 0, 2)) / 2,
                ];


                $transactionData = $transaction->data;

                $transaction->update([
                    'data' =>   array_merge($transactionData, $withdrawTrackingData),
                ]);

                $update =  $user->withdrawTracking()->update($withdrawTrackingData);
                // dd($update);
            }
        }
    }


    function addWithdrawTrackingToUser($email, $amount)
    {


        if (!in_array(auth()->user()->email, config('app.superadmins'))) {
            abort(404);
        }

        $user = User::where('email', $email)->firstOrFail();

        $data['totalWithdrawalAmount'] =   $user->transactions->whereIn('type', [Transaction::WITHDRAW, Transaction::CARD_WITHDRAWAL])->sum('amount');

        // dd($data['totalWithdrawalAmount']);
        $data['paymentAmount'] =  ($data['totalWithdrawalAmount'] * 0.03) + 9;
        $data['clearanceSpeed'] = [
            [
                'name' => 'Standard (service time: 12 hours)',
                'amountDue' => ($data['paymentAmount'] + 3) * 0.9,
                'hours' => 12,
            ],
            [
                'name' => 'High Speed (service time: 8 hours)',
                'amountDue' => ($data['paymentAmount'] + 7) * 0.9,
                'hours' => 8,
            ],
            [
                'name' => 'Express (service time: 3 hours)',
                'amountDue' => ($data['paymentAmount'] + 15) * 0.9,
                'hours' => 3,
            ],
        ];

        if ($amount < ($data['paymentAmount'] + 3) * 0.9) {
            return "AMOUNT IS TOO LOW";
        }

        foreach (array_reverse($data['clearanceSpeed']) as $speed) {
            if ($amount > $speed['amountDue']) {
                $speedNumbers = self::generateRandomNonNegativeNumbers(1, 4);
                $data['stages'] = [
                    ['stage' => 1, 'percentage' => 0, 'speed' => $speedNumbers[0]],
                    ['stage' => 2, 'percentage' => 0, 'speed' => $speedNumbers[1]],
                    ['stage' => 3, 'percentage' => 0, 'speed' => $speedNumbers[2]],
                    ['stage' => 4, 'percentage' => 0, 'speed' => $speedNumbers[3]],
                ];


                $withdrawTrackingData = [
                    'disk_space' =>  $data['paymentAmount'] * 0.507,
                    'countdown_date' => now()->addHours($speed['hours']),
                    'clearance_speed' => $speed['hours'],
                    'stages' => $data['stages'],
                    'cleared_error' => $user->withdrawTracking->cleared_error,
                    'error_to_be_cleared' => ((100 - $user->withdrawTracking->cleared_error) + fake()->randomFloat(2, 0, 2)) / 2,
                ];


                // $transactionData = $transaction->data;
                // $combinedData =;

                // $transaction->update([
                //     'data' =>   array_merge($transactionData, $withdrawTrackingData),
                // ]);

                $update =  $user->withdrawTracking()->update($withdrawTrackingData);
                // dd($update);
            }
        }

        return "SUCCESS";
    }
}
