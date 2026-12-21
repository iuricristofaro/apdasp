<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\FutebolJogo;
use Illuminate\Http\Request;

class JogosController extends Controller
{
    private const ULTIMOS = 10;

    public function index(Request $request)
    {
        $todos = $request->boolean('todos');

        $proximos = FutebolJogo::proximos()->limit(10)->get();

        $resultados = $todos
            ? FutebolJogo::resultados()->paginate(25)->withQueryString()
            : FutebolJogo::resultados()->limit(self::ULTIMOS)->get();

        $temMais = ! $todos && FutebolJogo::resultados()->count() > self::ULTIMOS;

        return view('web.futebol.jogos', compact('proximos', 'resultados', 'todos', 'temMais'));
    }
}
