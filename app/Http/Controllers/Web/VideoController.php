<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Video;

class VideoController extends Controller
{
    public function index()
    {
        $videos = Video::ativos()->ordenados()->get();

        return view('web.videos.videos', compact('videos'));
    }
}