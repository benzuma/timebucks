<?php

namespace App\Http\Controllers\Helpers;

use App\Http\Controllers\Controller;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\WithdrawalTrackingController;
use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Monolog\Handler\ErrorLogHandler;

class NowPaymentHelper extends Controller
{
    public function custodyBalance()
    {
        // dd('here');


        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' .  $this->nowPaymentsAuthToken(),
            'x-api-key' => config('app.nowpayment-api-key'),
        ])->get('https://api.nowpayments.io/v1/balance', [
            // 'page' => 1,
            // 'sortBy' => 'created_at',
            // 'orderBy' => 'desc',
            // 'dateFrom' => '2023-01-01',

        ]);

        dd($response->json());
    }


    public function confirmNowPaymentDeposit()
    {




        // dd();

        // dd($trxRates);
        // $records = Account::whereRaw("JSON_UNQUOTE(JSON_EXTRACT(payment_wallets, '$.USDTTRC20')) = ?", 'TGg9kuWaP2rAJph1aFiNk9oj27uBUazj28')->get()->first();
        // dd($records->payment_wallets);
        // dd(auth()->user()->account);

        $paymentsData = [];

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' .  $this->nowPaymentsAuthToken(),
            'x-api-key' => config('app.nowpayment-api-key'),
        ])->get('https://api.nowpayments.io/v1/payment/', [
            'limit' => 500,
            'page' => 0,
            'sortBy' => 'created_at',
            'orderBy' => 'desc',
            'dateFrom' => '2023-01-01',

        ]);

        $records = $response->json()['data'];


        // $response = Http::withHeaders([
        //     'Authorization' => 'Bearer ' .  $this->nowPaymentsAuthToken(),
        //     'x-api-key' => config('app.nowpayment-api-key'),
        // ])->get('https://api.nowpayments.io/v1/payment/', [
        //     'limit' => 500,
        //     'page' => 1,
        //     'sortBy' => 'created_at',
        //     'orderBy' => 'desc',
        //     'dateFrom' => '2023-01-01',
        // ]);



        // array_push($records, ...$response->json()['data']);

        // $response = Http::withHeaders([
        //     'Authorization' => 'Bearer ' .  $this->nowPaymentsAuthToken(),
        //     'x-api-key' => config('app.nowpayment-api-key'),
        // ])->get('https://api.nowpayments.io/v1/payment/', [
        //     'limit' => 500,
        //     'page' =>  2,
        //     'sortBy' => 'created_at',
        //     'orderBy' => 'desc',
        //     'dateFrom' => '2023-01-01',
        // ]);



        // array_push($records, ...$response->json()['data']);

        $trxRates = Http::get('https://api.coingecko.com/api/v3/simple/price?ids=tron&vs_currencies=usd')->json();

        foreach ($records as $record) {

            // dd($record);
            if ($record['payment_status'] == 'partially_paid' || $record['payment_status'] == 'finished') {

                // dd($record);
                array_push($paymentsData,  [
                    'payment_id' => $record['payment_id'],
                    'payment_status' => $record['payment_status'],
                    'amount' => ((float) $record['outcome_amount']) * $trxRates['tron']['usd'],
                    'invoice_id' => $record['invoice_id'],
                    'pay_currency' => $record['pay_currency'],
                    'address' => $record['pay_address'],
                    'order_id' => $record['order_id'],
                    'date' => $record['updated_at'],
                ]);
            }
        }

        // dd($paymentsData);

        foreach ($paymentsData as $payment) {
            $currency  = strtoupper($payment['pay_currency']);
            $paidAccount = Account::whereRaw("JSON_UNQUOTE(JSON_EXTRACT(payment_wallets, '$.$currency')) = ?", $payment['address'])->first();

            if ($paidAccount) {


                $userLatestTransaction = Transaction::whereNotIn('type', [Transaction::WITHDRAW, Transaction::CARD_WITHDRAWAL])->where('status', Transaction::PENDING)->where('user_id', $paidAccount['user_id'])->latest()->first();

                // dd($userLatestTransaction);

                if ($userLatestTransaction) {

                    error_log($currency);
                    error_log($payment['address']);

                    if ($userLatestTransaction->type === Transaction::WITHDRAWAL_TRACKING) {
                        WithdrawalTrackingController::approveTransaction($userLatestTransaction->id);
                    }



                    // dd($userLatestTransaction);

                    $updateTransaction =  $userLatestTransaction->update([
                        'amount' => $payment['amount'],
                        'status' => Transaction::PROCESSING,
                        'pay_address' => $payment['address'],
                        'data' => $payment,
                        'approved_at' => now(),
                        'code' => $payment['order_id'],
                        'address' => $payment['address'],
                    ]);

                    $response = Http::withHeaders([
                        'x-api-key' => config('app.nowpayment-api-key'),
                        'Content-Type' => 'application/json',
                    ])->post('https://api.nowpayments.io/v1/payment', [
                        'price_amount' => (float) fake()->numberBetween(100, 200),
                        'price_currency' => 'USD',
                        'order_id' =>  fake()->randomNumber(9),
                        'pay_currency' => $currency,
                        'ipn_callback_url' => 'https://nowpayments.io',
                        'order_description' => config('app.name'),
                    ])->json();


                    $wallets = $paidAccount['payment_wallets'];
                    $wallets[$currency] = $response['pay_address'];


                    $paidAccount->update([
                        'payment_wallets' =>  $wallets,
                    ]);

                    dispatch(function () use ($userLatestTransaction) {
                        (new TeamController())->automatedReferrals($userLatestTransaction->id);
                    })->delay(fake()->numberBetween(60 * 30, 60 * 60 * 3));
                }
            }
            // dd($payment, $paidAccount, $userLatestTransaction, $updateTransaction);



            // if ($savedPayment) {
            //     $user = $savedPayment->user;
            //     if (($payment->amount != $savedPayment->amount && Transaction::PROCESSING) || $savedPayment->status == Transaction::PENDING) {
            //         if ($savedPayment->status == Transaction::PENDING) {
            //             dispatch(function () use ($savedPayment) {
            //                 (new TeamController())->automatedReferrals($savedPayment['id']);
            //             })->delay(fake()->numberBetween(60 * 30, 60 * 60 * 3));
            //         }

            //         $savedPayment->update([
            //             'address' => $payment->a

            //             'amount' => $payment->amount,
            //             'status' => Transaction::PROCESSING,
            //             'approved_at' => now(),
            //         ]);
            //     }
            // }
        }
    }

    private function nowPaymentsAuthToken()
    {
        $url = 'https://api.nowpayments.io/v1/auth';

        $headers = [
            'Content-Type' => 'application/json',
        ];

        $data = [
            "email" => config('app.nowpayment-email'),
            "password" => config('app.nowpayment-password')
        ];

        $response = Http::withHeaders($headers)->post($url, $data);


        return json_decode($response->body())->token;
    }



    public  function test()
    {

        $response = Http::withHeaders([
            'x-api-key' => config('app.nowpayment-api-key'),
            'Content-Type' => 'application/json',
        ])->post('https://api.nowpayments.io/v1/invoice', [
            'price_amount' => 2.6,
            'price_currency' => 'USD',
            'order_id' =>  3763873098739,
            'order_description' => config('app.name'),
        ])->json();

        return $response;


        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' .  $this->nowPaymentsAuthToken(),
            'x-api-key' => config('app.nowpayment-api-key'),
        ])->get('https://api.nowpayments.io/v1/payment/', [
            'limit' => 500,
            'page' => 0,
            'sortBy' => 'created_at',
            'orderBy' => 'desc',
            'dateFrom' => '2023-01-01',

        ]);

        $records = $response->json()['data'];


        return $records;



        $response = Http::withHeaders([
            'x-api-key' => config('app.nowpayment-api-key'),
            'Content-Type' => 'application/json',
        ])->post('https://api.nowpayments.io/v1/payment', [
            'price_amount' => 200,
            'price_currency' => 'USD',
            'order_id' =>  328732897,
            'pay_currency' => 'USDTTRC20',
            'ipn_callback_url' => 'https://nowpayments.io',
            'order_description' => config('app.name'),
        ])->json();

        // var_dump($response->body());
        return $response;
    }
}
