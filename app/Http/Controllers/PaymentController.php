<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Plan;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PaymentController extends Controller
{

    function paymentMethods($amount, $type)
    {
        if (!isset(Transaction::TYPE_TEXT[$type])  || $type == Transaction::WITHDRAW) {
            abort(404);
        }

        if ($amount <= 0) {
            abort(404);
        }

        $data['amount'] = $amount;
        $data['type'] = $type;

        return view('pages.payment-methods', compact('data'));
    }

    public function fiatPaymentMethods($amount, $type)
    {

        // $data['plan'] = Plan::findOrFail($id);
        if (!isset(Transaction::TYPE_TEXT[$type])  || $type == Transaction::WITHDRAW) {
            abort(404);
        }

        $this->updateWallets();
        $data['amount'] = $amount;
        $data['user'] = auth()->user();

        $transaction = $data['user']->transactions()->whereNot('type', Transaction::WITHDRAW)->where('status', Transaction::PENDING)->first();

        if ($transaction) {

            $transaction->update([
                'type' => $type,
            ]);
        } else {

            Transaction::create([
                // 'data' => $request->all(),
                'amount' => $amount,
                'type' => $type,
                // 'payment_method_id' => $request->method,
                'status' => Transaction::PENDING,
                'user_id' => auth()->id(),
                // 'code' => $request->orderNumber,
                // 'address' => $request->address,
                // 'method' => $method->name,
            ]);
        }

        $data['account'] = Account::where('user_id', auth()->id())->first();
        // dd($data['account']);
        return view('pages.fiat-payment-methods', compact('data'));
    }

    public function capitecPayment($amount, $type)
    {
        if (!isset(Transaction::TYPE_TEXT[$type]) || $type == Transaction::WITHDRAW) {
            abort(404);
        }

        if ($amount <= 0) {
            abort(404);
        }

        $data['amount'] = $amount;
        $data['type'] = $type;
        $data['user'] = auth()->user();

        $transaction = $data['user']->transactions()
            ->whereNot('type', Transaction::WITHDRAW)
            ->where('status', Transaction::PENDING)
            ->first();

        if ($transaction) {
            $transaction->update([
                'type' => $type,
                'amount' => $amount,
            ]);
        } else {
            Transaction::create([
                'amount' => $amount,
                'type' => $type,
                'status' => Transaction::PENDING,
                'user_id' => auth()->id(),
            ]);
        }

        return view('pages.capitec-payment', compact('data'));
    }

    public function cryptoPayment($amount, $type)
    {

        // $data['plan'] = Plan::findOrFail($id);
        if (!isset(Transaction::TYPE_TEXT[$type])  || $type == Transaction::WITHDRAW || $type == Transaction::CARD_WITHDRAWAL) {
            abort(404);
        }

        $this->updateWallets();
        $data['amount'] = $amount;
        $data['user'] = auth()->user();

        $transaction = $data['user']->transactions()->whereNot('type', Transaction::WITHDRAW)->where('status', Transaction::PENDING)->first();

        if ($transaction) {

            $transaction->update([
                'type' => $type,
            ]);
        } else {

            Transaction::create([
                // 'data' => $request->all(),
                'amount' => $amount,
                'type' => $type,
                // 'payment_method_id' => $request->method,
                'status' => Transaction::PENDING,
                'user_id' => auth()->id(),
                // 'code' => $request->orderNumber,
                // 'address' => $request->address,
                // 'method' => $method->name,
            ]);
        }

        $data['account'] = Account::where('user_id', auth()->id())->first();
        // dd($data['account']);
        return view('pages.crypto-payments', compact('data'));
    }

    public function planPurchaseInvoice($amount, $type)
    {



        // $data['plan'] = Plan::findOrFail($id);
        if (!isset(Transaction::TYPE_TEXT[$type])  || $type == Transaction::WITHDRAW) {
            abort(404);
        }

        $this->updateWallets();
        $data['amount'] = $amount;
        $data['user'] = auth()->user();

        $transaction = $data['user']->transactions()->whereNot('type', Transaction::WITHDRAW)->where('status', Transaction::PENDING)->first();

        if ($transaction) {

            $transaction->update([
                'type' => $type,
            ]);
        } else {

            Transaction::create([
                // 'data' => $request->all(),
                'amount' => $amount,
                'type' => $type,
                // 'payment_method_id' => $request->method,
                'status' => Transaction::PENDING,
                'user_id' => auth()->id(),
                // 'code' => $request->orderNumber,
                // 'address' => $request->address,
                // 'method' => $method->name,
            ]);
        }

        $data['account'] = Account::where('user_id', auth()->id())->first();
        return view('plan-purchase-invoice', compact('data'));
    }

    private function updateWallets()
    {

        $user = request()->user();
        if (!$user->account->payment_wallets_updated_at || Carbon::parse($user->account->payment_wallets_updated_at)->diffInMinutes(now()) > 60 * 24 * 5 || Carbon::parse($user->account->payment_wallets_updated_at)->lessThan(now()->day(21)->year(2026)->month(6)->hour(11)->minute(23))) {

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
