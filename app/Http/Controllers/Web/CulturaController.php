<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AtividadeCultural;
use Illuminate\Http\Request;

class CulturaController extends Controller
{
    public function index(Request $request)
    {
        $todas = $request->boolean('todas');

        $query = AtividadeCultural::ativas()->proximas();

        $atividades = $todas ? $query->get() : $query->limit(6)->get();

        return view('web.cultura.cultura', compact('atividades', 'todas'));
    }
}