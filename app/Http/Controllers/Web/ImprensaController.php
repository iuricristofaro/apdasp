<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ImprensaConfig;
use App\Models\ImprensaMateria;

class ImprensaController extends Controller
{
    public function index()
    {
        $materias = ImprensaMateria::ativas()->recentes()->get();
        $config   = ImprensaConfig::atual();

        return view('web.imprensa.imprensa', compact('materias', 'config'));
    }
}
