<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class QuemSomosController extends Controller
{
    public function index()
    {
        $pagina = QuemSomos::publicada();
        abort_if(! $pagina, 404);

        return view('web.quem-somos', compact('pagina'));
    }
}
