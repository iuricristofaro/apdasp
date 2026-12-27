<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EsporteAtleta;
use App\Models\EsporteModalidade;
use App\Support\Imagens;
use Illuminate\Http\Request;

class AdminAtletasController extends Controller
{
    public function index(Request $request)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'apoio', 'titulo' => 'Atletas']
        ];

        $atletas = EsporteAtleta::query()
            ->with('modalidade')
            ->when($request->filled('busca'), fn ($q) => $q->where('nome', 'like', '%' . $request->busca . '%'))
            ->when($request->filled('modalidade'), fn ($q) => $q->where('esporte_modalidade_id', $request->modalidade))
            ->ordenados()
            ->paginate(20)
            ->withQueryString();

        $modalidades = EsporteModalidade::ordenadas()->get();

        return view('admin.esporte.atletas.index', compact('atletas', 'modalidades', 'caminhos'));
    }

    public function create()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'atletas', 'titulo' => 'Atletas'],
            ['url' => 'atletas', 'titulo' => 'Novo Atletas'],
        ];

        $atleta = new EsporteAtleta(['ativo' => true, 'ordem' => 0]);
        $modalidades = EsporteModalidade::ordenadas()->get();

        return view('admin.esporte.atletas.create', compact('atleta', 'modalidades','caminhos'));
    }

    public function store(Request $request)
    {
        $dados = $this->validar($request);

        if ($request->hasFile('foto')) {
            $dados = array_merge($dados, $this->salvarFoto($request));
        }

        EsporteAtleta::create($dados);

        return redirect()->route('admin.esporte.atletas.index')
            ->with('success', 'Atleta cadastrado.');
    }

    public function edit(EsporteAtleta $atleta)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'atletas', 'titulo' => 'Atletas'],
            ['url' => 'atletas', 'titulo' => 'Editar Atletas'],
        ];

        $modalidades = EsporteModalidade::ordenadas()->get();

        return view('admin.esporte.atletas.edit', compact('atleta', 'modalidades', 'atletas'));
    }

    public function update(Request $request, EsporteAtleta $atleta)
    {
        $dados = $this->validar($request);

        if ($request->hasFile('foto')) {
            Imagens::apagar($atleta->foto, $atleta->foto_mini);
            $dados = array_merge($dados, $this->salvarFoto($request));
        } elseif ($request->boolean('remover_foto')) {
            Imagens::apagar($atleta->foto, $atleta->foto_mini);
            $dados['foto'] = null;
            $dados['foto_mini'] = null;
        }

        $atleta->update($dados);

        return redirect()->route('admin.esporte.atletas.index')
            ->with('success', 'Atleta atualizado.');
    }

    public function destroy(EsporteAtleta $atleta)
    {
        Imagens::apagar($atleta->foto, $atleta->foto_mini);
        $atleta->delete();

        return redirect()->route('admin.esporte.atletas.index')
            ->with('success', 'Atleta removido.');
    }

    private function salvarFoto(Request $request): array
    {
        $arquivos = Imagens::salvarComMiniatura($request->file('foto'), 'atletas', 800, 300);

        return ['foto' => $arquivos['imagem'], 'foto_mini' => $arquivos['miniatura']];
    }

    private function validar(Request $request): array
    {
        $dados = $request->validate([
            'nome'                  => ['required', 'string', 'max:100'],
            'esporte_modalidade_id' => ['nullable', 'integer', 'exists:esporte_modalidades,id'],
            'ordem'                 => ['nullable', 'integer', 'min:0', 'max:9999'],
            'foto'                  => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'foto.image'    => 'Envie uma imagem (JPG, PNG ou WebP).',
            'foto.mimes'    => 'Envie uma imagem (JPG, PNG ou WebP).',
            'foto.max'      => 'A foto pode ter no máximo 5 MB.',
            'foto.uploaded' => 'Não foi possível enviar a foto. Tente uma imagem menor (até 5 MB).',
        ]);

        unset($dados['foto']);   // o arquivo é tratado à parte, em salvarFoto()

        $dados['ordem'] = (int) ($dados['ordem'] ?? 0);
        $dados['ativo'] = $request->boolean('ativo');

        return $dados;
    }
}
