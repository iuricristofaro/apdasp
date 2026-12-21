<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Campeonato;

class TabelaController extends Controller
{
    public function index()
    {
        $campeonato = Campeonato::publicado();

        return view('web.futebol.tabela', [
            'campeonato' => $campeonato,
            'times'      => $campeonato ? $campeonato->load('times')->classificacao() : collect(),
        ]);
    }
}
