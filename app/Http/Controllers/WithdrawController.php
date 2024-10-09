<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use Illuminate\Http\Request;

class WithdrawController extends Controller
{
    public function index()
    {
        $data['paymentMethods'] = PaymentMethod::get();
        $data['ipAddress'] = request()->ip();
        $data['orderNumber'] = fake()->randomNumber(8);
        $data['date'] = now()->format('d/m/Y');

        // dd($data['date']);
        // dd();

        return view('pages.withdraw', compact('data'));
    }

    public function creditCardWithdrawal()
    {
        return view('pages.credit-card-withdrawal');
    }

    public function withdrawalMembership()
    {
        return view('pages.withdrawal-class-and-membership');
    }

    public function submitWithdrawal(Request $request)
    {
        $user = $request->user();
        $request->validate([
            'firstname' => 'required|string',
            'lastname' => 'required|string',
            'address' => 'required|string',
            'phone_number' => 'required|string',
            'email' => 'required|string|email',
        ]);

        if ($user->referrees->count() < 15) {
            return back()->with('validationError', 'You must have invited at least 15 friends to make your first withdrawal.');
        }


        if ($user->referrees->sum('user.account.watch_time') / 60 < 1500) {
            return back()->with('validationError', 'Your invited referrals should have a total combined watch-time of 1500 minutes and above.');
        }

        if ($user->account->watch_time / 60 < 350) {
            return back()->with('validationError', '3. To increase our market content, you must have a total watch time minutes of 350 minutes and above.');
        }
    }

    function withdrawalInformationAndApproval()
    {
        return view('withdrawal-information-and-approval');
    }
}
