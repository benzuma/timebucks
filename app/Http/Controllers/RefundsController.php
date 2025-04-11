<?php

namespace App\Http\Controllers;

use App\Models\RefundGuarantee;
use App\Models\Transaction;
use Illuminate\Http\Request;

class RefundsController extends Controller
{
    public function refundAgreement()
    {
        $data['user'] = auth()->user();

        // $data['transactions'] = $data['user']->transactions()->where('type', Transaction::WITHDRAW)->orWhere('type', Transaction::CARD_WITHDRAWAL)->get();
        $data['transactions'] = $data['user']->transactions()->whereNotIn('type', [Transaction::WITHDRAW, Transaction::CARD_WITHDRAWAL])->where('status',  Transaction::PROCESSING)->get();
        return view('pages.refund-agreement', compact('data'));
    }

    public function refunds()
    {
        return view('pages.apply-refunds');
    }

    function submitRefunds(Request $request)
    {

        // dd($request->date);

        $request->validate([
            'name' => 'required|string',
            'date' => 'required|string',
            'amount' => 'required|string',
            'address' => 'required|string',
            'city' => 'required|string',
            'phone_number' => 'required|string',
            'email' => 'required|string|email',
            'reason' => 'required|string',
            'description' => 'required|string',
            'agree' => 'required',
        ], [
            'agree.required' => 'You must agree to our terms of service to continue.'
        ]);

        RefundGuarantee::create([
            'user_id' => auth()->id(),
            'data' => $request->all(),
        ]);

        return back()->with('status', 'Your refund request was sent seccessfully.');
    }
}
