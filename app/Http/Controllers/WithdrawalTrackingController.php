<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WithdrawalTrackingController extends Controller
{
    public function index()
    {
        return view('pages.withdrawal-tracking');
    }
}
