<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Base;
use App\Models\Base as baseModel;

class WebBaseController extends Controller
{
    public function index()
    {
        $data = Base::all();

        return view('web.base.index', compact('data'));
    }


    public function pagina($url)
    {
        $baseForSales = baseModel::get();
        $data = Base::where('url', $url)->get()->first();

        return view('web.base.pagina', ['data' => $data, 'baseForSales' => $baseForSales]);
    }
}
