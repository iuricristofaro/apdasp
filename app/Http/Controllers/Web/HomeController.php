<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AdminHome;
use Illuminate\View\View;

class HomeController extends Controller
{
    /** Home pública: tudo vem do que foi cadastrado em Admin > Home. */
    public function index(): View
    {
        // paraHome() devolve: slider, noticias, calendario, servicos, parceiros
        return view('web.home.index', AdminHome::paraHome());
    }
}