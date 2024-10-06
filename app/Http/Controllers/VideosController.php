<?php

namespace App\Http\Controllers;

use App\View\Components\video;
use Illuminate\Http\Request;

class VideosController extends Controller
{
    public function watch($id)

    {
        $data['watchTime'] = 200;
        return view('pages.watch-video', compact('data'));
    }
}
