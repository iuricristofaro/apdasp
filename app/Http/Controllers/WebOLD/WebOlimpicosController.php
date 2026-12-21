<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Olimpicos;
use App\Models\Olimpicos as olimpicosModel;

class WebOlimpicosController extends Controller
{
    public function index()
    {
        $data = Olimpicos::all();

        return view('web.olimpicos.index', compact('data'));
    }


    public function pagina($url)
    {
        $olimpicosForSales = olimpicosModel::get();
        $data = Olimpicos::where('url', $url)->get()->first();

        return view('web.olimpicos.pagina', ['data' => $data, 'olimpicosForSales' => $olimpicosForSales]);
    }
}
