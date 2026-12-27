<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FutebolCategoria;
use Illuminate\Http\Request;
use Jeremykenedy\LaravelToast\Facades\Toast;

class AdminCategoriasController extends Controller
{
    public function index()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'categorias', 'titulo' => 'Categorias']
        ];

        $categorias = FutebolCategoria::ordenados()->get();

        return view('admin.futebol.categorias.index', compact('categorias','caminhos'));
    }

    public function create()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'categorias', 'titulo' => 'Categorias'],
            ['url' => 'categorias', 'titulo' => 'Novo Categorias'],
        ];

        $categoria = new FutebolCategoria(['ativo' => true, 'ordem' => 0]);

        return view('admin.futebol.categorias.create', compact('categoria','caminhos'));
    }

    public function store(Request $request)
    {
        FutebolCategoria::create($this->validar($request));

        return redirect()->route('admin.futebol.categorias.index')
            ->with('success', 'Categoria cadastrada.');
    }

    public function edit(FutebolCategoria $categoria)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'categorias', 'titulo' => 'Categorias'],
            ['url' => 'categorias', 'titulo' => 'Editar Categorias'],
        ];

        return view('admin.futebol.categorias.edit', compact('categoria','caminhos'));
    }

    public function update(Request $request, FutebolCategoria $categoria)
    {
        $categoria->update($this->validar($request));

        return redirect()->route('admin.futebol.categorias.index')
            ->with('success', 'Categoria atualizada.');
    }

    public function destroy(FutebolCategoria $categoria)
    {
        $categoria->delete();

        return redirect()->route('admin.futebol.categorias.index')
            ->with('success', 'Categoria apagada.');
    }

    private function validar(Request $request): array
    {
        $data = $request->validate([
            'nome'           => ['required', 'string', 'max:100'],
            'descricao'      => ['nullable', 'string', 'max:300'],
            'treino_horario' => ['nullable', 'string', 'max:150'],
            'treino_local'   => ['nullable', 'string', 'max:150'],
            'ordem'          => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        $data['ordem'] = $data['ordem'] ?? 0;
        $data['ativo'] = $request->boolean('ativo');

        return $data;
    }
}
