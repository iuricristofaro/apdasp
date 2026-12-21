<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\TransparenciaDocumento;

class TransparenciaController extends Controller
{
    public function index()
    {
        $documentos = TransparenciaDocumento::ativos()->ordenados()->get();

        return view('web.transparencia.transparencia', compact('documentos'));
    }
}