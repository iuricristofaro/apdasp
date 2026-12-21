<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Estacionamento;
use App\Models\Estacionamento as estacionamentoModel;

class WebEstacionamentoController extends Controller
{
    public function index()
    {
        $data = Estacionamento::all();

        return view('web.estacionamento.index', compact('data'));
    }


    public function pagina($url)
    {
        $estacionamentoForSales = estacionamentoModel::get();
        $data = Estacionamento::where('url', $url)->get()->first();

        return view('web.estacionamento.pagina', ['data' => $data, 'estacionamentoForSales' => $estacionamentoForSales]);
    }
}
