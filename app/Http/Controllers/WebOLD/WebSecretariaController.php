<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Secretaria;
use App\Models\Secretaria as secretariaModel;

class WebSecretariaController extends Controller
{
    public function index()
    {
        $data = Secretaria::all();

        return view('web.secretaria.index', compact('data'));
    }


    public function pagina($url)
    {
        $secretariaForSales = secretariaModel::get();
        $data = Secretaria::where('url', $url)->get()->first();

        return view('web.secretaria.pagina', ['data' => $data, 'secretariaForSales' => $secretariaForSales]);
    }
}
