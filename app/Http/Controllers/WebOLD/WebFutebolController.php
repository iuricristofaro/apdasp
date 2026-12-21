<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Futebol;
use App\Models\Futebol as futebolModel;

class WebFutebolController extends Controller
{
    public function index()
    {
        $data = Futebol::all();

        return view('web.futebol.index', compact('data'));
    }


    public function pagina($url)
    {
        $futebolForSales = futebolModel::get();
        $data = Futebol::where('url', $url)->get()->first();

        return view('web.futebol.pagina', ['data' => $data, 'futebolForSales' => $futebolForSales]);
    }
}
