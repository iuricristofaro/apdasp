<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\FutebolMidia;

class FotosVideosController extends Controller
{
    public function index()
    {
        $fotos = FutebolMidia::ativos()->tipo('foto')->ordenados()->limit(8)->get();
        $videos = FutebolMidia::ativos()->tipo('video')->ordenados()->limit(3)->get();

        return view('web.futebol.fotos-videos', compact('fotos', 'videos'));
    }
}
