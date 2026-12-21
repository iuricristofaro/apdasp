<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pilates;
use App\Models\Pilates as pilatesModel;

class WebPilatesController extends Controller
{
        public function index()
    {
        $data = Pilates::all();

        return view('web.pilates.index', compact('data'));
    }


    public function pagina($url)
    {
        $pilatesForSales = pilatesModel::get();
        $data = Pilates::where('url', $url)->get()->first();

        return view('web.pilates.pagina', ['data' => $data, 'pilatesForSales' => $pilatesForSales]);
    }
}
