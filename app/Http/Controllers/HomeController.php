<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {

        $data['categories'] = Category::with('videos')->get();
        return view('welcome', compact('data'));
    }
}
