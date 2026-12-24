<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AcaoSocial;

class AcoesController extends Controller
{
    public function index()
    {
        $acoes = AcaoSocial::ativas()->ordenadas()->get();

        return view('web.acoes.acoes', compact('acoes'));
    }
}