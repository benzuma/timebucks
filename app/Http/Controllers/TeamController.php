<?php

namespace App\Http\Controllers;

use App\Models\ReferralPlan;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function hireMarketer()
    {
        $data['plans'] = ReferralPlan::get();
        // dd($data['plans']);
        return view('pages.hire-marketer', compact('data'));
    }

    public function index()
    {
        $data['user'] = auth()->user();
        $data['referrees'] = $data['user']->referrees;
        return view('pages.team', compact('data'));
    }
}
