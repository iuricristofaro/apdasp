<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Idolos;
use App\Models\Idolos as idolosModel;

class WebIdoloController extends Controller
{
    public function index()
    {
        $data = Idolos::all();

        return view('web.idolos.index', compact('data'));
    }


    public function pagina($url)
    {
        $idolosForSales = idolosModel::get();
        $data = Idolos::where('url', $url)->get()->first();

        return view('web.idolos.pagina', ['data' => $data, 'idolosForSales' => $idolosForSales]);
    }
}
