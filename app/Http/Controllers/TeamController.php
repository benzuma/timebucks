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
        return view('pages.team');
    }
}
