<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Infra;
use App\Models\Infra as InfraModel;

class WebInfraController extends Controller
{
    public function index()
    {
        $data = Infra::all();

        return view('web.infra.index', compact('data'));
    }


    public function pagina($url)
    {
        $infraForSales = InfraModel::get();
        $data = Infra::where('url', $url)->get()->first();

        return view('web.infra.pagina', ['data' => $data, 'infraForSales' => $infraForSales]);
    }
}
