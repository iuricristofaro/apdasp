<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Imovel;
use App\Models\Carro as CarModel;
use App\Models\Galeria as GaleriaModel;
use Illuminate\Support\Str;

class WebGaleriaController extends Controller
{
    public function index()
    {

        $carro = imovel::all();

        return view('web.galeria.index', 
        [
            'carro' => $carro
        ]);
    }


    // public function pagina($url)
    // {
    //     $GaleriaForSales = GaleriaModel::get()->first();
    //     $galerias = GaleriaModel::where('id', $id)->get();
    //     $data = Imoveis::where('url', $url)->get()->first();

    //     return view('web.galeria.pagina', compact('data', 'GaleriaForSales', 'galerias'));
    // }


    public function pagina($id)
    {
        $imovel = Imovel::find($id);
        $galeria = $imovel->galeria()->orderBy('ordem')->get();
        
        
        return view('web.galeria.pagina', [
            'imovel' => $imovel,
            'galeria' => $galeria,
        ]);
    }
}
