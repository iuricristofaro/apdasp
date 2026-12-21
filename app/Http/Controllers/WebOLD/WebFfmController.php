<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ffm;
use App\Models\Ffm as ffmModel;

class WebFfmController extends Controller
{
    public function index()
    {
        $data = Ffm::all();

        return view('web.ffm.index', compact('data'));
    }


    public function pagina($url)
    {
        $ffmForSales = ffmModel::get();
        $data = Ffm::where('url', $url)->get()->first();

        return view('web.ffm.pagina', ['data' => $data, 'ffmForSales' => $ffmForSales]);
    }
}
