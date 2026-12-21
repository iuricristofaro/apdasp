<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TransparenciaDocumento;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

class AdminTransparenciaController extends Controller
{
    public function index(Request $request)
    {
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

        return view('admin.transparencia.index', compact('documentos', 'anos'));
    }

    public function create()
    {
        $documento = new TransparenciaDocumento(['ano' => date('Y'), 'ativo' => true]);

        return view('admin.transparencia.create', compact('documento'));
    }

    public function store(Request $request)
    {
        $data = $this->validar($request, true);
        $arquivo = $request->file('arquivo');

        $data['arquivo']       = $arquivo->store('transparencia', 'public');
        $data['nome_original'] = $arquivo->getClientOriginalName();

        TransparenciaDocumento::create($data);

        return redirect()->route('admin.transparencia.index')
            ->with('success', 'Documento cadastrado.');
    }

    public function edit(TransparenciaDocumento $documento)
    {
        return view('admin.transparencia.edit', compact('documento'));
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

        return redirect()->route('admin.transparencia.index')
            ->with('success', 'Documento atualizado.');
    }

    public function destroy(TransparenciaDocumento $documento)
    {
        Storage::disk('public')->delete($documento->arquivo);
        $documento->delete();

        return redirect()->route('admin.transparencia.index')
            ->with('success', 'Documento apagado.');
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