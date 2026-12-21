<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Amandor;
use App\Models\Amandor as amandoresModel;

class WebAmandoresController extends Controller
{
    public function index()
    {
        $data = Amandor::all();

        return view('web.amandores.index', compact('data'));
    }


    public function pagina($url)
    {
        $amandoresForSales = amandoresModel::get();
        $data = Amandor::where('url', $url)->get()->first();

        return view('web.amandores.pagina', ['data' => $data, 'amandoresForSales' => $amandoresForSales]);
    }
}
