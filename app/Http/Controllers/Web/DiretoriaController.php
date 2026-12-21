<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\DiretoriaMembro;

class DiretoriaController extends Controller
{
    public function index()
    {
        $membros = DiretoriaMembro::ativos()->ordenados()->get();
        $mandato = $membros->first()?->mandato;

        return view('web.diretoria.diretoria', compact('membros', 'mandato'));
    }
}