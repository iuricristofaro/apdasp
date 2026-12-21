<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Virtual;
use App\Models\Virtual as virtualModel;

class WebVirtualController extends Controller
{
    public function index()
    {
        $data = Virtual::all();

        return view('web.virtual.index', compact('data'));
    }


    public function pagina($url)
    {
        $virtualForSales = virtualModel::get();
        $data = Virtual::where('url', $url)->get()->first();

        return view('web.virtual.pagina', ['data' => $data, 'virtualForSales' => $virtualForSales]);
    }
}
