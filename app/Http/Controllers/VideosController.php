<?php

namespace App\Http\Controllers;

use App\View\Components\video;
use Illuminate\Http\Request;

class VideosController extends Controller
{
    public function watch($id)
    {
        return view('pages.watch-video');
    }
}
