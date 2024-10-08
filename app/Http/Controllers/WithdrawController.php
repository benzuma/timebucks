<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use Illuminate\Http\Request;

class WithdrawController extends Controller
{
    public function index()
    {
        $data['paymentMethods'] = PaymentMethod::get();
        return view('pages.withdraw', compact('data'));
    }

    public function creditCardWithdrawal()
    {
        return view('pages.credit-card-withdrawal');
    }

    public function withdrawalMembership()
    {
        return view('pages.withdrawal-class-and-membership');
    }
}
