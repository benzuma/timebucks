<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Helpers\ModalsHelper;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        handleCorrections();
        $data['activeModal'] = ModalsHelper::activeDashboardModal();
        // dd($data['activeModal']);
        return view('dashboard', compact('data'));
    }
}
