<?php

namespace App\Http\Controllers;

use App\Models\RefundGuarantee;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;

class RefundsController extends Controller
{
    public function refundAgreement()
    {
        $data['user'] = auth()->user();

        $user = $user ?? auth()->user();

        $data['transactions'] = $user->transactions()->latest()->get();
        // $data['latestManualPayment'] =  $user->transactions()->where('type', Transaction::MANUAL_REPORT)->where('status', Transaction::PROCESSING)->latest()->first();


        $data['hasThreeIpAddress'] = User::where('ip_address', $user->ip_address)->count() > 2;
        $data['moreThanOnePlanPurchaseTransactions'] = $data['transactions']->where('status', Transaction::PROCESSING)->where('type', Transaction::PLAN_SUBSCRIPTION)->count() > 1;
        // $data['latestManualPaymentDatePlusTwoDays'] = Carbon::parse($data['latestManualPayment']['created_at'])->addDays(2);
        $data['errorDescription'] = '';
        if ($data['hasThreeIpAddress']) {
            $data['errorDescription']  = "492 malicious registrations comming from the same IP " . $user->ip_address .  '.';
        } else if ($data['moreThanOnePlanPurchaseTransactions']) {
            $data['errorDescription'] = "498 error from multiple plan choices.";
        } else {
            $data['errorDescription'] = "495 error from multiple transactions of the same time.";
        }




        $data['transactions'] = $data['user']->transactions()->whereNot('type', Transaction::WITHDRAW)->where('status', Transaction::PROCESSING)->get();
        $data['withdrawals'] = $data['user']->transactions->where('type', Transaction::WITHDRAW);

        $data['amountToPay'] = min(250, ($data['transactions']->sum('amount') * 0.1 + 25)) -  $data['transactions']->where('type', Transaction::REFUND_AGREEMENT)->where('status', Transaction::PROCESSING)->sum('amount');


        $data['amountToPay'] = $data['amountToPay'] > 0 ? $data['amountToPay'] : 0;
        return view('pages.refund-agreement', compact('data'));
    }

    public function refunds()
    {
        return view('pages.apply-refunds');
    }

    function submitRefunds(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'address' => 'required',
            'postal_code' => 'required',
            'phone_number' => 'required',
            'email' => 'required|email',
            'country' => 'required',
            'id_number' => 'required',
            'payment_method_name' => 'required',
            'payment_account' => 'required',
            'address' => 'required',
            'letter' => 'required|min:20',
        ]);

        RefundGuarantee::create([
            'user_id' => auth()->id(),
            'data' => $request->all(),
        ]);

        return redirect()->route('payment-methods', ['amount' => $request->amount, 'type' => Transaction::REFUND_AGREEMENT]);
    }
}
