<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TransparenciaDocumento;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Jeremykenedy\LaravelToast\Facades\Toast;

class AdminTransparenciaController extends Controller
{
    public function index(Request $request)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'transparencia', 'titulo' => 'Transparência']
        ];

        $documentos = TransparenciaDocumento::query()
            ->when($request->filled('busca'), fn ($q) =>
                $q->where('titulo', 'like', '%' . $request->busca . '%'))
            ->when($request->filled('ano'), fn ($q) =>
                $q->where('ano', $request->ano))
            ->ordenados()
            ->paginate(15)
            ->withQueryString();

        $anos = TransparenciaDocumento::query()
            ->select('ano')->distinct()->orderByDesc('ano')->pluck('ano');

        return view('admin.transparencia.index', compact('documentos', 'anos', 'caminhos'));
    }

    public function create()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'transparencia', 'titulo' => 'Transparência'],
            ['url' => 'create', 'titulo' => 'Novo documento'],
        ];
        $documento = new TransparenciaDocumento(['ano' => date('Y'), 'ativo' => true]);

        return view('admin.transparencia.create', compact('documento', 'caminhos'));
    }

    public function store(Request $request)
    {
        $data = $this->validar($request, true);
        $arquivo = $request->file('arquivo');

        $data['arquivo']       = $arquivo->store('transparencia', 'public');
        $data['nome_original'] = $arquivo->getClientOriginalName();

        TransparenciaDocumento::create($data);
        Toast::success('Documento cadastrado com sucesso!');
        return redirect()->route('admin.transparencia.index');
    }

    public function edit(TransparenciaDocumento $documento)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'transparencia', 'titulo' => 'Transparência'],
            ['url' => "transparencia/{$documento->id}/edit", 'titulo' => 'Editar documento'],
        ];

        return view('admin.transparencia.edit', compact('documento', 'caminhos'));
    }

    public function update(Request $request, TransparenciaDocumento $documento)
    {
        $data = $this->validar($request, false);

        if ($request->hasFile('arquivo')) {
            $arquivo = $request->file('arquivo');
            $novo    = $arquivo->store('transparencia', 'public');

            Storage::disk('public')->delete($documento->arquivo);

            $data['arquivo']       = $novo;
            $data['nome_original'] = $arquivo->getClientOriginalName();
        }

        $documento->update($data);
        Toast::success('Documento atualizado com sucesso!');
        return redirect()->route('admin.transparencia.index');
    }

    public function destroy(TransparenciaDocumento $documento)
    {
        Storage::disk('public')->delete($documento->arquivo);
        $documento->delete();

        Toast::success('Documento apagado com sucesso!');
        return redirect()->route('admin.transparencia.index');
    }

    private function validar(Request $request, bool $arquivoObrigatorio): array
    {
        $data = $request->validate([
            'titulo'  => ['required', 'string', 'max:255'],
            'ano'     => ['required', 'integer', 'between:1990,' . (date('Y') + 1)],
            'arquivo' => [$arquivoObrigatorio ? 'required' : 'nullable', 'file', 'mimes:pdf', 'max:10240'],
        ], [
            'arquivo.required' => 'Selecione um arquivo PDF.',
            'arquivo.mimes'    => 'O arquivo precisa ser um PDF.',
            'arquivo.max'      => 'O PDF pode ter no máximo 10 MB.',
        ]);

        $data = Arr::except($data, ['arquivo']);   // o arquivo é tratado à parte
        $data['ativo'] = $request->boolean('ativo');

        return $data;
    }
}