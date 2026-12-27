<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\FotoGaleria;
use Illuminate\Http\Request;

class GaleriaFotosController extends Controller
{
    public function index(Request $request)
    {
        // Só aceita categorias conhecidas; qualquer outro valor mostra "Todas".
        $categoria = in_array($request->categoria, FotoGaleria::CATEGORIAS, true)
            ? $request->categoria
            : null;

        $fotos = FotoGaleria::query()
        ->when($categoria, fn ($q) => $q->where('categoria', $categoria))
        ->orderBy('ordem')->orderByDesc('id')
        ->paginate(24)
        ->withQueryString();

        return view('web.galeria.galeria-fotos', [
            'fotos'      => $fotos,
            'categoria'  => $categoria,
            'categorias' => FotoGaleria::CATEGORIAS,
        ]);
    }
}
