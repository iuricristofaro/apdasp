<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\EsporteAtleta;

class AtletasController extends Controller
{
    public function index()
    {
        $atletas = EsporteAtleta::ativos()
            ->with('modalidade')
            ->ordenados()
            ->get();

        return view('web.esporte.atletas', compact('atletas'));
    }
}
