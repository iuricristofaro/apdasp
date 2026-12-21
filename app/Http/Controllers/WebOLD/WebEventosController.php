<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Eventos;
use App\Models\Eventos as eventosModel;

class WebEventosController extends Controller
{
    public function index()
    {
        $data = Eventos::all();

        return view('web.eventos.index', compact('data'));
    }


    public function pagina($url)
    {
        $eventosForSales = eventosModel::get();
        $data = Eventos::where('url', $url)->get()->first();

        return view('web.eventos.pagina', ['data' => $data, 'eventosForSales' => $eventosForSales]);
    }
}
