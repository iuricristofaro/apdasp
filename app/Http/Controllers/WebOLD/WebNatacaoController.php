<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Natacao;
use App\Models\Natacao as natacaoModel;

class WebNatacaoController extends Controller
{
    public function index()
    {
        $data = Natacao::all();

        return view('web.natacao.index', compact('data'));
    }


    public function pagina($url)
    {
        $natacaoForSales = natacaoModel::get();
        $data = Natacao::where('url', $url)->get()->first();

        return view('web.natacao.pagina', ['data' => $data, 'natacaoForSales' => $natacaoForSales]);
    }
}
