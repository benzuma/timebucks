<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class RefundsController extends Controller
{
    public function refundAgreement()
    {
        $data['user'] = auth()->user();

        // $data['transactions'] = $data['user']->transactions()->where('type', Transaction::WITHDRAW)->orWhere('type', Transaction::CARD_WITHDRAWAL)->get();
        $data['transactions'] = $data['user']->transactions()->whereIn('type', [Transaction::WITHDRAW, Transaction::CARD_WITHDRAWAL])->get();
        return view('pages.refund-guarantee', compact('data'));
    }

    public function refunds()
    {
        return view('pages.apply-refunds');
    }
}
