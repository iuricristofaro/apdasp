<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Galeria;
use App\Models\Imagem;
use App\Support\Cropper;

class FotosController extends Controller
{

    protected $table = 'imagems_id';

    public function index()
    {
        $registros = Galeria::all();

        return view('admin.fotos.index', compact('registros'));
    }

    public function create()
    {
        return view('admin.fotos.create');
    }

    public function store(Request $request, $id)
    {
        $imagem = Imagem::find($id);
        
        $imagem = Galeria::create($request->all());

        if(!empty($request->file('cover'))){
            $registros->cover = $request->file('cover')->store('registros');
            $registros->save();
        }

        
        
        return redirect()->route('fotos.create', $imagem->id)->with(['message' => 'Cliente cadastrado com sucesso!']);
    }
}
