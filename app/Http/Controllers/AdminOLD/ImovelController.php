<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Support\Cropper;
use App\Models\Imovel;

class ImovelController extends Controller
{
    protected $model;

    public function __construct(Imovel $imovel)
    {
        $this->model = $imovel;
    }

    public function index()
    {
        $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
            ['url'=>route('fotos.index'), 'titulo'=>'Fotos'],
        ];

        $registros = $this->model->orderBy('id','DESC')->paginate(5);
        
        return view('admin.fotos.index', compact('registros', 'caminhos'));
    }

    public function adicionar()
    {
        $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
            ['url'=>route('fotos.index'), 'titulo'=>'Fotos'],
            ['url'=>'Adicionar', 'titulo'=>'Adicionar'],
        ];

        return view('admin.fotos.create', compact('caminhos'));
    }

    public function salvar(Request $request)
    {
        $dados = $request->all();

        $registro = new Imovel();
        $registro->titulo = $dados['titulo'];
        $registro->descricao = $dados['descricao'];


        //Upload de imagem
        $file = $request->file('imagem');
        if ($file) {
            $rand = rand(11111, 99999);
            $diretorio = "img/imoveis" . Str::slug($dados['titulo'], '_') . "/";
            $ext = $file->guessClientExtension();
            $nomeArquivo = "_img_" . $rand . "." . $ext;
            $file->move($diretorio, $nomeArquivo);
            $registro->imagem = $diretorio . '/' . $nomeArquivo;
        }
        

        $registro->save();

        return redirect()->route('fotos.create', compact('dados'))->with(['message' => 'Cliente cadastrado com sucesso!']);
    }

    public function edit($id)
    {

        $caminhos = [
            ['url'=>'', 'titulo'=>'Dashboard'],
            ['url'=>route('fotos.index'), 'titulo'=>'Fotos'],
            ['url'=>'Editar', 'titulo'=>'Editar'],
        ];

        $registro = Imovel::find($id);

        return view('admin.fotos.edit', compact('registro', 'caminhos'));
    }

    public function atualizar(Request $request, $id)
    {
        
        $registro = Imovel::findOrFail($id);

        
        $validacao = $request->validate([
            'titulo' => 'required|string|max:255',
            'descricao' => 'required|string',
            'imagem' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // 2MB Max
        ]);

    
        $registro->titulo = $request->input('titulo');
        $registro->descricao = $request->input('descricao');

        
        if ($request->hasFile('imagem')) {
            
            
            if ($registro->imagem && file_exists(public_path($registro->imagem))) {
                unlink(public_path($registro->imagem));
            }

            $file = $request->file('imagem');
            $rand = rand(11111, 99999);
            
            
            $slugNome = Str::slug($request->input('titulo'), '_');
            $diretorio = "img/fotos/" . $slugNome . "/";
            
            
            $ext = $file->getClientOriginalExtension();
            $nomeArquivo = "_img_" . $rand . "." . $ext;
            
            
            $file->move(public_path($diretorio), $nomeArquivo);
            
            
            $registro->imagem = $diretorio . $nomeArquivo;
        }

        
        $registro->save();

        return redirect()->route('fotos.editar', $registro->id)->with('message', 'Galeria das Fotos atualizado com sucesso!');
    }

    public function deletar($id)
    {
        Imovel::find($id)->delete();

        \Session::flash('mensagem', ['msg'=>'Registro deletado com sucesso!', 'class'=>'green white-text']);

        return redirect()->route('fotos.index');
    }
}
