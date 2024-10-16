<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Video;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {

        $search = $request->search;
        $data['categories'] = Category::with('videos')->get();
        return view('welcome', compact('data'));
    }

    public function searchResults(Request $request)
    {
        $search = $request->search;

        $data['videos'] = Video::when($search, function ($query, $search) {
            // dd('ddd');
            $query->where('title', 'like', "%$search%");
        })->get();
        return view('pages.search-results', compact('data'));
    }
}
