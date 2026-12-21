<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Videos;
use App\Models\Videos as videosModel;

class WebVideosController extends Controller
{
    public function index()
    {
        $data = Videos::all();

        return view('web.videos.index', compact('data'));
    }


    public function pagina($url)
    {
        $videosForSales = videosModel::get();
        $data = Videos::where('url', $url)->get()->first();

        return view('web.videos.pagina', ['data' => $data, 'videosForSales' => $videosForSales]);
    }
}
