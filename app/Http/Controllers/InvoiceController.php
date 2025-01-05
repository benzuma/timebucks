<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        $data['transactions'] = Transaction::get();

        return view('pages.invoice', compact('data'));
    }
}
