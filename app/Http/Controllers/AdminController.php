<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function loginAs($email)
    {

        if (auth()->user()->email !== $email &&   !in_array(auth()->user()->email, config('app.superadmins'))) {
            abort(404);
        }

        $user = User::where('email', 'like', $email)->firstOrFail();

        Auth::login($user);

        return redirect('/dashboard');
    }
}
