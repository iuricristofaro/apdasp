<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ParceiroApoiador;

class ParceirosController extends Controller
{
    public function index()
    {
        $parceiros = ParceiroApoiador::ativos()->ordenados()->get();

        return view('web.parceiros.parceiros', compact('parceiros'));
    }
}