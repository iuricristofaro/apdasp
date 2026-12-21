<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cultural;
use App\Models\Cultural as CulturalModel;

class WebCulturalController extends Controller
{
    public function index()
    {
        $data = Cultural::all();

        return view('web.cultural.index', compact('data'));
    }


    public function pagina($url)
    {
        $culturalForSales = CulturalModel::get();
        $data = Cultural::where('url', $url)->get()->first();

        return view('web.cultural.pagina', ['data' => $data, 'culturalForSales' => $culturalForSales]);
    }
}
