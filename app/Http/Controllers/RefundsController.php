<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class RefundsController extends Controller
{
    public function refundAgreement()
    {
        $data['user'] = auth()->user();

        $data['transactions'] = $data['user']->transactions->where('type', Transaction::WITHDRAW);
        return view('pages.refund-guarantee', compact('data'));
    }
}
