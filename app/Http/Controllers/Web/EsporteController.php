<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AdminHome;
use Illuminate\View\View;

class EsporteController extends Controller
{
    public function modalidades(): View
    {
        $itens = AdminHome::secao('modalidades')->ativos()->orderBy('ordem')->orderBy('id')->get();

        return view('web.esporte.modalidades', compact('itens'));
    }

    public function atletas(): View
    {
        $itens = AdminHome::secao('atletas')->ativos()->orderBy('ordem')->orderBy('titulo')->get();

        return view('web.esporte.atletas', compact('itens'));
    }

    public function campeonatos(): View
    {
        // próximos primeiro; os que já passaram saem da lista
        $itens = AdminHome::secao('campeonatos')->ativos()->whereDate('data', '>=', today())->orderBy('data')->get();

        return view('web.esporte.campeonatos', compact('itens'));
    }

    public function resultados(): View
    {
        $itens = AdminHome::secao('resultados')->ativos()->orderByDesc('data')->limit(40)->get();

        return view('web.esporte.resultados', compact('itens'));
    }
}
