<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Downloads;
use App\Models\Downloads as downloadsModel;

class WebDownloadsController extends Controller
{
    public function index()
    {
        $data = Downloads::all();

        return view('web.downloads.index', compact('data'));
    }


    public function pagina($url)
    {
        $downloadsForSales = downloadsModel::get();
        $data = Downloads::where('url', $url)->get()->first();

        return view('web.downloads.pagina', ['data' => $data, 'downloadsForSales' => $downloadsForSales]);
    }
}
