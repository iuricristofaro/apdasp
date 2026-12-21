<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Conquistas;
use App\Models\Conquistas as conquistaModel;

class WebConquistaController extends Controller
{
    public function index()
    {
        $data = Conquistas::all();

        return view('web.conquista.index', compact('data'));
    }


    public function pagina($url)
    {
        $conquistaForSales = conquistaModel::get();
        $data = Conquistas::where('url', $url)->get()->first();

        return view('web.conquista.pagina', ['data' => $data, 'conquistaForSales' => $conquistaForSales]);
    }
}
