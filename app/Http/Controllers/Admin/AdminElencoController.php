<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ElencoMembro;
use App\Support\Imagens;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Jeremykenedy\LaravelToast\Facades\Toast;

class AdminElencoController extends Controller
{
    public function index(Request $request)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'elenco', 'titulo' => 'Elenco']
        ];

        $posicoes = array_keys(ElencoMembro::POSICOES);

        $membros = ElencoMembro::query()
            ->when($request->filled('posicao'), fn ($q) => $q->where('posicao', $request->posicao))
            ->when($request->filled('busca'), fn ($q) => $q->where('nome', 'like', '%' . $request->busca . '%'))
            // Mesma ordem das seções do site.
            ->orderByRaw('CASE posicao ' . collect($posicoes)->map(fn ($p, $i) => "WHEN " . "'" . str_replace("'", "''", $p) . "' THEN {$i}")->implode(' ') . ' ELSE 99 END')
            ->ordenados()
            ->paginate(20)
            ->withQueryString();

        return view('admin.futebol.elenco.index', compact('membros', 'caminhos'));
    }

    public function create()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'carteirinha de associado', 'titulo' => 'Carteirinha de associado'],
            ['url' => 'create', 'titulo' => 'Novo Elenco'],
        ];

        $membro = new ElencoMembro(['ativo' => true, 'ordem' => 0, 'posicao' => 'Goleiro']);

        return view('admin.futebol.elenco.create', compact('membro', 'caminhos'));
    }

    public function store(Request $request)
    {
        $data = $this->validar($request);

        if ($request->hasFile('foto')) {
            $data = array_merge($data, $this->salvarFoto($request));
        }

        ElencoMembro::create($data);

        return redirect()->route('admin.futebol.elenco.index')
            ->with('success', 'Cadastrado no elenco.');
    }

    public function edit(ElencoMembro $membro)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'elenco', 'titulo' => 'Elenco'],
            ['url' => 'edit', 'titulo' => 'Novo Elenco'],
        ];

        return view('admin.futebol.elenco.edit', compact('membro', 'caminhos'));
    }

    public function update(Request $request, ElencoMembro $membro)
    {
        $data = $this->validar($request);

        if ($request->hasFile('foto')) {
            Imagens::apagar($membro->foto, $membro->foto_mini);
            $data = array_merge($data, $this->salvarFoto($request));
        } elseif ($request->boolean('remover_foto')) {
            Imagens::apagar($membro->foto, $membro->foto_mini);
            $data['foto'] = null;
            $data['foto_mini'] = null;
        }

        $membro->update($data);

        return redirect()->route('admin.futebol.elenco.index')
            ->with('success', 'Cadastro atualizado.');
    }

    public function destroy(ElencoMembro $membro)
    {
        Imagens::apagar($membro->foto, $membro->foto_mini);
        $membro->delete();

        return redirect()->route('admin.futebol.elenco.index')
            ->with('success', 'Removido do elenco.');
    }

    private function salvarFoto(Request $request): array
    {
        $arquivos = Imagens::salvarComMiniatura($request->file('foto'), 'elenco', 800, 300);

        return ['foto' => $arquivos['imagem'], 'foto_mini' => $arquivos['miniatura']];
    }

    private function validar(Request $request): array
    {
        $data = $request->validate([
            'nome'    => ['required', 'string', 'max:100'],
            'numero'  => ['nullable', 'integer', 'min:0', 'max:999'],
            'posicao' => ['required', Rule::in(array_keys(ElencoMembro::POSICOES))],
            'funcao'  => ['nullable', 'string', 'max:60'],
            'ordem'   => ['nullable', 'integer', 'min:0', 'max:9999'],
            'foto'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'foto.image'    => 'Envie uma imagem (JPG, PNG ou WebP).',
            'foto.mimes'    => 'Envie uma imagem (JPG, PNG ou WebP).',
            'foto.max'      => 'A foto pode ter no máximo 5 MB.',
            'foto.uploaded' => 'Não foi possível enviar a foto. Tente uma imagem menor (até 5 MB).',
        ]);

        unset($data['foto']); // o arquivo é tratado à parte, em salvarFoto()

        $data['ordem'] = $data['ordem'] ?? 0;
        $data['ativo'] = $request->boolean('ativo');

        // "Função" só faz sentido para a comissão técnica.
        if ($data['posicao'] !== ElencoMembro::COMISSAO) {
            $data['funcao'] = null;
        }

        return $data;
    }
}
