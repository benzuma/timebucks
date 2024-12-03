<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;

class TransactionsController extends Controller
{
    public function index()
    {
        $data['user'] = auth()->user();

        $data['transactions'] = User::withdrawals();
        $data['limitedTransactions'] = User::withdrawals();

        return view('pages.transactions', compact('data'));
    }
}
