<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MultihelpCenterController extends Controller
{
    public function index(Request $request)
    {
        $data['user'] = $request->user();

        return view('pages.multihelp-center', compact('data'));
    }
}
