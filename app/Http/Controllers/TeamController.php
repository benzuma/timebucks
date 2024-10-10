<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function hireMarketer()
    {
        return view('pages.hire-marketer');
    }

    public function index()
    {
        $data['user'] = auth()->user();
        $data['referrees'] = $data['user']->referrees;
        return view('pages.team', compact('data'));
    }
}
