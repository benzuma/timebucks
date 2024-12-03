<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionsController extends Controller
{
    public function index()
    {
        $data['user'] = auth()->user();

        $data['transactions'] = $data['user']->transactions()->whereIn('type', [Transaction::WITHDRAW, Transaction::CARD_WITHDRAWAL])->latest()->get();
        $data['limitedTransactions'] = $data['user']->transactions()->whereIn('type', [Transaction::WITHDRAW, Transaction::CARD_WITHDRAWAL])->latest()->get();

        return view('pages.transactions', compact('data'));
    }
}
