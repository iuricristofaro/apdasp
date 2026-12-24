<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\FutebolCampeonato;

class TabelaController extends Controller
{
    public function index()
    {
        $campeonato = FutebolCampeonato::publicado();

        return view('web.futebol.tabela', [
            'campeonato' => $campeonato,
            'times'      => $campeonato ? $campeonato->load('times')->classificacao() : collect(),
        ]);
    }
}