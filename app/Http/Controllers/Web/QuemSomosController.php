<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\QuemSomos;

class QuemSomosController extends Controller
{
    public function index()
    {
        $pagina = QuemSomos::atual();
        abort_if(! $pagina, 404);

        return view('web.quemsomos.quem-somos', compact('pagina'));
    }
}
