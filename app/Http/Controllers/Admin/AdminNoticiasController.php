<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NoticiaSite;
use App\Support\Imagens;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Jeremykenedy\LaravelToast\Facades\Toast;

class AdminNoticiasController extends Controller
{
    public function index(Request $request)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'noticias', 'titulo' => 'Notícias']
        ];

        $noticias = NoticiaSite::query()
            ->when($request->filled('busca'), fn ($q) =>
                $q->where('titulo', 'like', '%' . $request->busca . '%'))
            ->recentes()
            ->paginate(15)
            ->withQueryString();

        return view('admin.multimidia.noticias.index', compact('noticias', 'caminhos'));
    }

    public function create()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'noticias', 'titulo' => 'Notícias'],
            ['url' => 'create', 'titulo' => 'Novo Notícias']
        ];

        $noticia = new NoticiaSite(['data_publicacao' => today(), 'ativo' => true]);

        return view('admin.multimidia.noticias.create', compact('noticia', 'caminhos'));
    }

    public function store(Request $request)
    {
        $dados = $this->validar($request);

        if ($request->hasFile('capa')) {
            $dados += $this->salvarCapa($request);
        }

        NoticiaSite::create($dados);

        return redirect()->route('admin.multimidia.noticias.index')
            ->with('success', 'Notícia cadastrada.');
    }

    public function edit(NoticiaSite $noticia)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'noticias', 'titulo' => 'Notícias'],
            ['url' => 'edit', 'titulo' => 'Editar Notícias']
        ];

        return view('admin.multimidia.noticias.edit', compact('noticia', 'caminhos'));
    }

    public function update(Request $request, NoticiaSite $noticia)
    {
        $dados = $this->validar($request);

        if ($request->hasFile('capa')) {
            $novos = $this->salvarCapa($request);
            Imagens::apagar($noticia->capa, $noticia->capa_mini);
            $dados += $novos;
        } elseif ($request->boolean('remover_capa')) {
            Imagens::apagar($noticia->capa, $noticia->capa_mini);
            $dados += ['capa' => null, 'capa_mini' => null];
        }

        $noticia->update($dados);

        return redirect()->route('admin.multimidia.noticias.index')
            ->with('success', 'Notícia atualizada.');
    }

    public function destroy(NoticiaSite $noticia)
    {
        Imagens::apagar($noticia->capa, $noticia->capa_mini);
        $noticia->delete();

        return redirect()->route('admin.multimidia.noticias.index')
            ->with('success', 'Notícia apagada.');
    }

    private function validar(Request $request): array
    {
        $data = $request->validate([
            'titulo'          => ['required', 'string', 'max:255'],
            'resumo'          => ['nullable', 'string', 'max:300'],
            'conteudo'        => ['required', 'string'],
            'data_publicacao' => ['required', 'date'],
            'capa'            => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ], [
            'capa.image' => 'A capa precisa ser uma imagem.',
            'capa.mimes' => 'Use uma foto JPG, PNG ou WebP.',
            'capa.max'   => 'A capa pode ter no máximo 8 MB.',
        ]);

        $data = Arr::except($data, ['capa']);   // o arquivo é tratado à parte
        $data['ativo'] = $request->boolean('ativo');

        return $data;
    }

    private function salvarCapa(Request $request): array
    {
        $caminhos = Imagens::salvarComMiniatura($request->file('capa'), 'noticias');

        return ['capa' => $caminhos['imagem'], 'capa_mini' => $caminhos['miniatura']];
    }
}
