<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $data['user'] = $request->user();
        $data['transactions'] = $data['user']->transactions;

        return view('pages.invoice', compact('data'));
    }
}
