<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Calenadario;
use App\Models\Calenadario as calendarioModel;

class WebCalendarioController extends Controller
{
    public function index()
    {
        $data = Calenadario::all();

        return view('web.calendario.index', compact('data'));
    }


    public function pagina($url)
    {
        $calendarioForSales = calendarioModel::get();
        $data = Calenadario::where('url', $url)->get()->first();

        return view('web.calendario.pagina', ['data' => $data, 'calendarioForSales' => $calendarioForSales]);
    }
}
