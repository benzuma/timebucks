<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {

        $search = $request->search;
        $data['categories'] = Category::when($request->search, function ($query) use ($search) {
            $query->with(['videos' => function ($query) use ($search) {
                $query->where('name', 'like', "%$search%");
            }]);
        })->with('videos')->get();
        return view('welcome', compact('data'));
    }
}
