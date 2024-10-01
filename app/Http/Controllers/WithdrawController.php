<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WithdrawController extends Controller
{
    public function index()
    {
        return view('pages.withdraw');
    }

    public function creditCardWithdrawal()
    {
        return view('pages.credit-card-withdrawal');
    }
}
