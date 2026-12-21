<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Idioma;
use App\Models\Idioma as idiomaModel;

class WebIdiomaController extends Controller
{
    public function index()
    {
        $data = Idioma::all();

        return view('web.idioma.index', compact('data'));
    }


    public function pagina($url)
    {
        $idiomaForSales = idiomaModel::get();
        $data = Idioma::where('url', $url)->get()->first();

        return view('web.idioma.pagina', ['data' => $data, 'idiomaForSales' => $idiomaForSales]);
    }
}
