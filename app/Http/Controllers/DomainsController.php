<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DomainsController extends Controller
{
    public function index(Request $request)
    {
        $user = User::where('id', $request->id)->where('uuid', $request->uuid)->firstOrFail();
        // dd($user);
        $login = Auth::login($user, true);

        // dd($login);
        return redirect($request->path ?? '/');
        // dd();
    }
}
