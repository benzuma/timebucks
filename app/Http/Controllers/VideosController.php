<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Video;
use Illuminate\Http\Request;

class VideosController extends Controller
{
    public function watch($id)

    {
        $data['video'] =  Video::where('code', $id)->firstOrFail();
        $data['categories'] =  Category::with('videos')->whereId($data['video']->id)->get();
        $data['watchTime'] = 200;
        return view('pages.watch-video', compact('data'));
    }
}
