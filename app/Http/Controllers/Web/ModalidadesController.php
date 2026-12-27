<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\EsporteModalidade;

class ModalidadesController extends Controller
{
    public function index()
    {
        $modalidades = EsporteModalidade::ativas()->ordenadas()->get();

        return view('web.esporte.modalidades', compact('modalidades'));
    }
}
