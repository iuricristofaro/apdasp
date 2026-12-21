<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\HistoriaMarco;

class HistoriaController extends Controller
{
    public function index()
    {
        $marcos = HistoriaMarco::ativos()->ordenados()->get();

        return view('web.historia.historia', compact('marcos'));
    }
}