<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ElencoMembro;

class ElencoController extends Controller
{
    public function index()
    {
        $porPosicao = ElencoMembro::ativos()->ordenados()->get()->groupBy('posicao');

        // Seções na ordem fixa (goleiros, defensores...), só as que têm gente.
        $secoes = collect(ElencoMembro::POSICOES)
            ->map(fn ($titulo, $posicao) => ['titulo' => $titulo, 'membros' => $porPosicao->get($posicao, collect())])
            ->filter(fn ($secao) => $secao['membros']->isNotEmpty());

        return view('web.futebol.elenco', compact('secoes'));
    }
}
