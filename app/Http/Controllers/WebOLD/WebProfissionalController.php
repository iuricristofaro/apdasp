<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Profissional;
use App\Models\Profissional as profissionalModel;

class WebProfissionalController extends Controller
{
    public function index()
    {
        $data = Profissional::all();

        return view('web.profissional.index', compact('data'));
    }


    public function pagina($url)
    {
        $profForSales = profissionalModel::get();
        $data = Profissional::where('url', $url)->get()->first();

        return view('web.profissional.pagina', ['data' => $data, 'profForSales' => $profForSales]);
    }
}
