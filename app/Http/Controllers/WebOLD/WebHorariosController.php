<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Horarios;
use App\Models\Horarios as HorariosModel;

class WebHorariosController extends Controller
{
    public function index()
    {
        $data = Horarios::all();

        return view('web.horarios.index', compact('data'));
    }


    public function pagina($url)
    {
        $horariosForSales = HorariosModel::get();
        $data = Horarios::where('url', $url)->get()->first();

        return view('web.horarios.pagina', ['data' => $data, 'horariosForSales' => $horariosForSales]);
    }
}
