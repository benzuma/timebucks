<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionsController extends Controller
{
    public function index()
    {

        $data['transactions'] = Transaction::latest()->limit(5)->get();
        $data['limitedTransactions'] = Transaction::latest()->limit(5)->get();

        return view('pages.transactions', compact('data'));
    }
}
