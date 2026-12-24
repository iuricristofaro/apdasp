<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\EstatutoCapitulo;
use App\Models\EstatutoDocumento;

class EstatutoController extends Controller
{
    public function index()
    {
        $capitulos = EstatutoCapitulo::ativos()->ordenados()->get();
        $documento = EstatutoDocumento::first();

        return view('web.estatuto.estatuto', compact('capitulos', 'documento'));
    }
}