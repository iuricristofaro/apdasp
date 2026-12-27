<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\EsporteResultado;

class ResultadosController extends Controller
{
    public function index()
    {
        $resultados = EsporteResultado::ativos()
            ->recentes()
            ->paginate(20)
            ->withQueryString();

        return view('web.esporte.resultados', compact('resultados'));
    }
}
