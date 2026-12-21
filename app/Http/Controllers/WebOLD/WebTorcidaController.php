<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\torcida;
use App\Models\torcida as torcidaModel;

class WebTorcidaController extends Controller
{
    public function index()
    {
        $data = torcida::all();

        return view('web.torcida.index', compact('data'));
    }


    public function pagina($url)
    {
        $torcidaForSales = torcidaModel::get();
        $data = torcida::where('url', $url)->get()->first();

        return view('web.torcida.pagina', ['data' => $data, 'torcidaForSales' => $torcidaForSales]);
    }
}
