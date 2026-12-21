<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Basquete;
use App\Models\Basquete as basqueteModel;

class WebBasqueteController extends Controller
{
    public function index()
    {
        $data = Basquete::all();

        return view('web.basquete.index', compact('data'));
    }


    public function pagina($url)
    {
        $basqueteForSales = basqueteModel::get();
        $data = Basquete::where('url', $url)->get()->first();

        return view('web.basquete.pagina', ['data' => $data, 'basqueteForSales' => $basqueteForSales]);
    }
}
