<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ginastica;
use App\Models\Ginastica as ginasticaModel;

class WebGinasticaController extends Controller
{
    public function index()
    {
        $data = Ginastica::all();

        return view('web.ginastica.index', compact('data'));
    }


    public function pagina($url)
    {
        $ginasticaForSales = ginasticaModel::get();
        $data = Ginastica::where('url', $url)->get()->first();

        return view('web.ginastica.pagina', ['data' => $data, 'ginasticaForSales' => $ginasticaForSales]);
    }
}
