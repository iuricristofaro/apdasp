<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FotoGaleria;
use App\Support\Imagens;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Jeremykenedy\LaravelToast\Facades\Toast;

class AdminGaleriaFotosController extends Controller
{
    public function index(Request $request)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'galeria', 'titulo' => 'Galeria de fotos']
        ];

        $fotos = FotoGaleria::query()
            ->when($request->filled('categoria'), fn ($q) => $q->where('categoria', $request->categoria))
            ->ordenadas()
            ->paginate(15)
            ->withQueryString();

        return view('admin.multimidia.fotos.index', compact('fotos', 'caminhos'));
    }

    public function create()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'galeria', 'titulo' => 'Galeria de fotos'],
            ['url' => 'galeria', 'titulo' => 'Novo Galeria de fotos'],
        ];

        $foto = new FotoGaleria(['ordem' => 0, 'ativo' => true]);

        return view('admin.multimidia.fotos.create', compact('foto', 'caminhos'));
    }

    // Aceita várias fotos de uma vez: cada arquivo vira um registro.
    public function store(Request $request)
    {
        $data = $request->validate([
            'categoria'  => ['required', Rule::in(FotoGaleria::CATEGORIAS)],
            'legenda'    => ['nullable', 'string', 'max:255'],
            'ordem'      => ['required', 'integer', 'min:0'],
            'imagens'    => ['required', 'array', 'min:1', 'max:20'],
            'imagens.*'  => ['image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ], [
            'imagens.required' => 'Selecione ao menos uma foto.',
            'imagens.max'      => 'Envie no máximo 20 fotos por vez.',
            'imagens.*.image'  => 'Cada arquivo precisa ser uma imagem.',
            'imagens.*.mimes'  => 'Use fotos JPG, PNG ou WebP.',
            'imagens.*.max'    => 'Cada foto pode ter no máximo 8 MB.',
        ]);

        $ativo = $request->boolean('ativo');

        foreach ($request->file('imagens') as $arquivo) {
            FotoGaleria::create([
                'categoria' => $data['categoria'],
                'legenda'   => $data['legenda'] ?? null,
                'ordem'     => $data['ordem'],
                'ativo'     => $ativo,
            ] + Imagens::salvarComMiniatura($arquivo, 'galeria'));
        }

        $total = count($request->file('imagens'));

        return redirect()->route('admin.multimidia.fotos.index')
            ->with('success', $total === 1 ? 'Foto cadastrada.' : "{$total} fotos cadastradas.");
    }

    public function edit(FotoGaleria $foto)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'galeria', 'titulo' => 'Galeria de fotos'],
            ['url' => 'galeria', 'titulo' => 'Editar Galeria de fotos'],
        ];

        return view('admin.multimidia.fotos.edit', compact('foto', 'caminhos'));
    }

    public function update(Request $request, FotoGaleria $foto)
    {
        $data = $request->validate([
            'categoria' => ['required', Rule::in(FotoGaleria::CATEGORIAS)],
            'legenda'   => ['nullable', 'string', 'max:255'],
            'ordem'     => ['required', 'integer', 'min:0'],
            'imagem'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ]);

        $dados = [
            'categoria' => $data['categoria'],
            'legenda'   => $data['legenda'] ?? null,
            'ordem'     => $data['ordem'],
            'ativo'     => $request->boolean('ativo'),
        ];

        if ($request->hasFile('imagem')) {
            $novos = Imagens::salvarComMiniatura($request->file('imagem'), 'galeria');
            Imagens::apagar($foto->imagem, $foto->miniatura);
            $dados += $novos;
        }

        $foto->update($dados);

        return redirect()->route('admin.multimidia.fotos.index')
            ->with('success', 'Foto atualizada.');
    }

    public function destroy(FotoGaleria $foto)
    {
        Imagens::apagar($foto->imagem, $foto->miniatura);
        $foto->delete();

        return redirect()->route('admin.multimidia.fotos.index')
            ->with('success', 'Foto apagada.');
    }
}
