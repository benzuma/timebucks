<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Helpers\ModalsHelper;
use App\Models\Transaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        handleCorrections();
        setUserCountry();
        $data['activeModal'] = ModalsHelper::activeDashboardModal();
        $data['user'] =  $request->user();
        $data['account'] = $data['user']->account;
        $data['transactions'] = Transaction::latest()->limit(5)->get();
        // dd($data['activeModal']);
        $data['userConversionRate'] = userConversionRate();
        $data['userCurrency'] = userCurrency();

        return view('dashboard', compact('data'));
    }
}
