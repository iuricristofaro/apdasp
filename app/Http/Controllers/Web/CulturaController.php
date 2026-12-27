<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\CulturaAtividade;
use Illuminate\Http\Request;

class CulturaController extends Controller
{
    public function index(Request $request)
    {
        $atividades = CulturaAtividade::ativas()->proximas()->limit(12)->get();

        return view('web.cultura.cultura', compact('atividades'));
    }
}