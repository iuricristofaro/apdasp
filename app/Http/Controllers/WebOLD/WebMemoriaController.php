<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Memoria;
use App\Models\Memoria as MemoriaModel;

class WebMemoriaController extends Controller
{
    public function index()
    {
        $data = Memoria::all();

        return view('web.memoria.index', compact('data'));
    }


    public function pagina($url)
    {
        $MemoriaForSales = MemoriaModel::get();
        $data = Memoria::where('url', $url)->get()->first();

        return view('web.memoria.pagina', ['data' => $data, 'MemoriaForSales' => $MemoriaForSales]);
    }
}
