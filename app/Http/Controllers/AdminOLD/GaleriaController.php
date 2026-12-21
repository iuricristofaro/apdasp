<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Str;
use App\Models\Galeria;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Support\Cropper;
use App\Models\Imovel;

class GaleriaController extends Controller
{
    public function index($id)
    {

        $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
            ['url'=>route('galerias.index', $id), 'titulo'=>'Galerias'],
        ];

        $imovel = Imovel::find($id);
        $registros = $imovel->galeria()->orderBy('ordem')->paginate(5);
        return view('admin.galerias.index', compact('registros', 'imovel', 'caminhos'));
    }

    public function create($id)
    {
        $fotos = Imovel::find($id);

        return view('admin.galerias.create', compact('fotos'));
    }

    public function store(Request $request, $id)
    {
        $imovel = Imovel::find($id);

        if ($imovel->galeria()->count()) {
            $galeria = $imovel->galeria()->orderBy('ordem', 'desc')->first();
            $ordemAtual = $galeria->ordem;
        } else {
            $ordemAtual = 0;
        }

        if ($request->hasFile('imagens')) {
            $arquivos = $request->file('imagens');
            foreach ($arquivos as $imagem) {
                $registro = new Galeria();

                $rand = rand(11111, 99999);
                $diretorio = "img/imoveis/" . Str::slug($imovel->titulo, '_') . "/";
                $ext = $imagem->guessClientExtension();
                $nomeArquivo = "_img_" . $rand . "." . $ext;
                $imagem->move($diretorio, $nomeArquivo);
                $registro->imovel_id = $imovel->id;
                $registro->ordem = $ordemAtual + 1;
                $ordemAtual++;
                $registro->imagem = $diretorio . '/' . $nomeArquivo;

                $registro->save();
            }
        }
       
        return redirect()->route('galerias.index', $imovel->id);
    }
}
