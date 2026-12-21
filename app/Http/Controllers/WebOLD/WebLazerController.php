<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lazer;
use App\Models\Lazer as lazerModel;

class WebLazerController extends Controller
{
    public function index()
    {
        $data = Lazer::all();

        return view('web.lazer.index', compact('data'));
    }


    public function pagina($url)
    {
        $lazerForSales = lazerModel::get();
        $data = Lazer::where('url', $url)->get()->first();

        return view('web.lazer.pagina', ['data' => $data, 'lazerForSales' => $lazerForSales]);
    }
}
