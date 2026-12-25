<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Referral;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // if (request()->ip()) {
        //     $ip = request()->ip();
        //     $sameDeviceUsers = User::where('created_at', '>', today())->where('ip_address', request()->ip())->get()->count();
        //     if ($sameDeviceUsers >= 3) {
        //         return back()->with('error', "Suspicious! You cannot register too many accounts using the same device or ip $ip . This violates our terms of marketing.");
        //     }
        // }


        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'pass' => $request->password,
            'password' => Hash::make($request->password),
            'language' => detectLanguageFromRequest() ?? 'en',
        ]);



        $referrerCode = $request->referral_code;
        $referrer = null;

        $user->account()->create([
            'balance' => 20,
        ]);

        if ($referrerCode) {
            $referrer = Referral::where('code', 'like', $referrerCode)->first();
        }

        if ($referrer) {
            $user->referral()->create([
                'code' => fake()->randomNumber(8),
                'has_postpaid_loan' => false,
                'referrer_id' => $referrer->user_id,
            ]);
        } else {
            $user->referral()->create([
                'has_postpaid_loan' => false,
                'code' => fake()->randomNumber(8),
            ]);
        }

        setUserCountry();


        event(new Registered($user));

        Auth::login($user);

        $randomVideo = \App\Models\Video::inRandomOrder()->first();








        return redirect(route('watch-video', ['id' => $randomVideo->code], absolute: false));

        return redirect(route('dashboard', absolute: false));
    }
}
