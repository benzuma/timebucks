<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionsController extends Controller
{
    public function index()
    {

        $data['transactions'] = Transaction::latest()->get();
        $data['limitedTransactions'] = Transaction::where('type', Transaction::WITHDRAW)->latest()->get();

        return view('pages.transactions', compact('data'));
    }
}
