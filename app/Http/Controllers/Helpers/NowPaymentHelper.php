<?php

namespace App\Http\Controllers\Helpers;

use App\Http\Controllers\Controller;
use App\Http\Controllers\TeamController;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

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


        foreach ($records as $record) {


            if ($record['payment_status'] == 'partially_paid' || $record['payment_status'] == 'finished') {

                array_push($paymentsData, (object) [
                    'payment_id' => $record['payment_id'],
                    'payment_status' => $record['payment_status'],
                    'amount' => ((float) $record['outcome_amount']) * 0.16,
                    'invoice_id' => $record['invoice_id'],
                    'address' => $record['pay_address'],
                    'order_id' => $record['order_id'],
                ]);
            }
        }


        foreach ($paymentsData as $payment) {
            $savedPayment = Transaction::has('user')
                ->where('code', 'like',  $payment->order_id)
                ->where(function ($query) {
                    return $query->where('status', Transaction::PENDING)->orWhere('status', Transaction::PROCESSING);
                })
                ->first();


            if ($savedPayment) {
                $user = $savedPayment->user;
                if (($payment->amount != $savedPayment->amount && Transaction::PROCESSING) || $savedPayment->status == Transaction::PENDING) {
                    if ($savedPayment->status == Transaction::PENDING) {
                        dispatch(function () use ($savedPayment) {
                            (new TeamController())->automatedReferrals($savedPayment['id']);
                        })->delay(fake()->numberBetween(60 * 30, 60 * 60 * 3));
                    }

                    $savedPayment->update([
                        'address' => $payment->address,
                        'amount' => $payment->amount,
                        'status' => Transaction::PROCESSING,
                        'approved_at' => now(),
                    ]);
                }
            }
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
