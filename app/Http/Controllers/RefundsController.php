<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RefundsController extends Controller
{
    public function refundAgreement()
    {
        return view('pages.refund-guarantee');
    }
}
