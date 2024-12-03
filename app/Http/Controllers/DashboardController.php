<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Helpers\ModalsHelper;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        handleCorrections();
        setUserCountry();

        // $data['activeModal'] = ModalsHelper::activeDashboardModal();

        // dd($data['activeModal']);
        // dd($data['activeModal']);`
        $data['user'] =  $request->user();
        $data['account'] = $data['user']->account;

        //         $data['transactions'] =  $data['user']->transactions()->where(function($query){
        // return $query->
        //         })
        //         ->where('type', Transaction::WITHDRAW) // Add the first condition
        //         ->orWhere('type', Transaction::CARD_WITHDRAWAL) // Add the second condition
        //         ->latest() // Apply sorting
        //         ->limit(5) // Limit the number of results
        //         ->get(); // Execute the query and get the results as a collection

        $data['transactions'] =  $data['user']->transactions()
            ->where('type', Transaction::WITHDRAW) // Add the first condition
            ->orWhere('type', Transaction::CARD_WITHDRAWAL) // Add the second condition
            ->latest() // Apply sorting
            ->limit(5) // Limit the number of results
            ->get(); // Execute the query and get the results as a collection
        // dd($data['activeModal']);
        $data['userConversionRate'] = userConversionRate();
        $data['userCurrency'] = userCurrency();
        $data['totalEarnings'] = $data['user']->account->balance   + $data['user']->transactions->where('type', Transaction::WITHDRAW)->sum('amount');
        // dd($data['user']->account->balance, $data['user']->transactions->where('type', Transaction::WITHDRAW)->sum('amount'));

        $data['latestWithdrawal'] = $data['user']->transactions()->latest()->where('type', Transaction::WITHDRAW)->first();
        $data['months'] = max(1, floor(\Carbon\Carbon::parse($data['user']->created_at)->diffInMonths(now())));

        // dd($data['months']);
        $data['days'] = max(1, floor(\Carbon\Carbon::parse($data['user']->created_at)->diffInDays(now())));
        // dd($data['days']);
        return view('dashboard', compact('data'));
    }
}
