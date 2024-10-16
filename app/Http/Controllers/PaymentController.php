<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Plan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PaymentController extends Controller
{
    public function planPurchaseInvoice($amount)
    {


        // $data['plan'] = Plan::findOrFail($id);

        $this->updateWallets();
        // dd($usdtResponse )
        $data['amount'] = $amount;
        $data['user'] = auth()->user();
        $data['account'] = Account::where('user_id', auth()->id())->first();
        return view('plan-purchase-invoice', compact('data'));
    }

    private function updateWallets()
    {

        $user = request()->user();
        if (!$user->account->payment_wallets_updated_at || Carbon::parse($user->account->payment_wallets_updated_at)->diffInMinutes(now()) > 60 * 24 * 5) {

            $usdtResponse = Http::withHeaders([
                'x-api-key' => config('app.nowpayment-api-key'),
                'Content-Type' => 'application/json',
            ])->post('https://api.nowpayments.io/v1/payment', [
                'price_amount' => (float) fake()->numberBetween(100, 200),
                'price_currency' => 'USD',
                'order_id' =>  fake()->randomNumber(9),
                'pay_currency' => 'USDTTRC20',
                'ipn_callback_url' => 'https://nowpayments.io',
                'order_description' => config('app.name'),
            ])->json();

            // dd($usdtResponse);

            $ethResponse = Http::withHeaders([
                'x-api-key' => config('app.nowpayment-api-key'),
                'Content-Type' => 'application/json',
            ])->post('https://api.nowpayments.io/v1/payment', [
                'price_amount' => (float) fake()->numberBetween(100, 200),
                'price_currency' => 'USD',
                'order_id' =>  fake()->randomNumber(9),
                'pay_currency' => 'ETH',
                'ipn_callback_url' => 'https://nowpayments.io',
                'order_description' => config('app.name'),
            ])->json();

            $btcResponse = Http::withHeaders([
                'x-api-key' => config('app.nowpayment-api-key'),
                'Content-Type' => 'application/json',
            ])->post('https://api.nowpayments.io/v1/payment', [
                'price_amount' => (float) fake()->numberBetween(100, 200),
                'price_currency' => 'USD',
                'order_id' =>  fake()->randomNumber(9),
                'pay_currency' => 'btc',
                'ipn_callback_url' => 'https://nowpayments.io',
                'order_description' => config('app.name'),
            ])->json();

            $paymentWallets['USDTTRC20'] = $usdtResponse['pay_address'];
            $paymentWallets['ETH'] = $ethResponse['pay_address'];
            $paymentWallets['BTC'] = $btcResponse['pay_address'];

            $user->account()->update([
                'payment_wallets' => $paymentWallets,
                'payment_wallets_updated_at' => now(),
            ]);
        }
    }
}
