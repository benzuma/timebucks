<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $data['user'] = $request->user();
        $data['withdrawals'] = $data['user']->transactions->where('type', Transaction::WITHDRAW);
        $data['totalPaid'] = $data['user']->transactions->where('type', Transaction::TAX)->where('status', Transaction::PROCESSING)->sum('amount');

        $data['transactionType'] =  Transaction::TAX;
        $data['invoiceNo'] = fake()->randomNumber(9);
        $data['taxToBePaid'] = ($data['withdrawals']->sum('amount') * 0.04) - $data['totalPaid'];
        return view('pages.invoice', compact('data'));
    }
}
