<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\FutebolCategoria;

class CategoriasController extends Controller
{
    public function index()
    {
        $categorias = FutebolCategoria::ativos()->ordenados()->get();

        return view('web.futebol.categorias', compact('categorias'));
    }
}
