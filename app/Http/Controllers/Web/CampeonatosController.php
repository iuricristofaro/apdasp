<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\EsporteCampeonato;

class CampeonatosController extends Controller
{
    public function index()
    {
        $campeonatos = EsporteCampeonato::ativos()
            ->proximos()
            ->with('modalidade')
            ->limit(24)
            ->get();

        return view('web.esporte.campeonatos', compact('campeonatos'));
    }
}
