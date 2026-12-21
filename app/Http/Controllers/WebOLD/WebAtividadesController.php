<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Atividades;
use App\Models\Atividades as atividadesModel;

class WebAtividadesController extends Controller
{
    public function index()
    {
        $data = Atividades::all();

        return view('web.atividades.index', compact('data'));
    }


    public function pagina($url)
    {
        $atividadesForSales = atividadesModel::get();
        $data = Atividades::where('url', $url)->get()->first();

        return view('web.atividades.pagina', ['data' => $data, 'atividadesForSales' => $atividadesForSales]);
    }
}
