<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EstatutoCapitulo;
use App\Models\EstatutoDocumento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminEstatutoController extends Controller
{
    /* ---------- Capítulos ---------- */

    public function index()
    {
        $capitulos = EstatutoCapitulo::ordenados()->paginate(15);
        $documento = EstatutoDocumento::first();

        return view('admin.estatuto.index', compact('capitulos', 'documento'));
    }

    public function create()
    {
        $capitulo = new EstatutoCapitulo([
            'ordem' => (EstatutoCapitulo::max('ordem') ?? 0) + 1,
            'ativo' => true,
        ]);

        return view('admin.estatuto.create', compact('capitulo'));
    }

    public function store(Request $request)
    {
        EstatutoCapitulo::create($this->validar($request));

        return redirect()->route('admin.estatuto.index')
            ->with('success', 'Capítulo cadastrado.');
    }

    public function edit(EstatutoCapitulo $capitulo)
    {
        return view('admin.estatuto.edit', compact('capitulo'));
    }

    public function update(Request $request, EstatutoCapitulo $capitulo)
    {
        $capitulo->update($this->validar($request));

        return redirect()->route('admin.estatuto.index')
            ->with('success', 'Capítulo atualizado.');
    }

    public function destroy(EstatutoCapitulo $capitulo)
    {
        $capitulo->delete();

        return redirect()->route('admin.estatuto.index')
            ->with('success', 'Capítulo apagado.');
    }

    /* ---------- PDF do estatuto ---------- */

    public function pdf()
    {
        $documento = EstatutoDocumento::first();

        return view('admin.estatuto.pdf', compact('documento'));
    }

    public function pdfUpdate(Request $request)
    {
        $request->validate([
            'arquivo' => ['required', 'file', 'mimes:pdf', 'max:10240'], // 10 MB
        ], [
            'arquivo.required' => 'Selecione um arquivo PDF.',
            'arquivo.mimes'    => 'O arquivo precisa ser um PDF.',
            'arquivo.max'      => 'O PDF pode ter no máximo 10 MB.',
        ]);

        $arquivo   = $request->file('arquivo');
        $novo      = $arquivo->store('estatuto', 'public');
        $documento = EstatutoDocumento::first() ?? new EstatutoDocumento();

        if ($documento->arquivo) {
            Storage::disk('public')->delete($documento->arquivo);
        }

        $documento->arquivo       = $novo;
        $documento->nome_original = $arquivo->getClientOriginalName();
        $documento->save();

        return redirect()->route('admin.estatuto.pdf')
            ->with('success', 'PDF do estatuto atualizado.');
    }

    public function pdfDestroy()
    {
        if ($documento = EstatutoDocumento::first()) {
            Storage::disk('public')->delete($documento->arquivo);
            $documento->delete();
        }

        return redirect()->route('admin.estatuto.pdf')
            ->with('success', 'PDF removido.');
    }

    private function validar(Request $request): array
    {
        $data = $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'texto'  => ['nullable', 'string'],
            'ordem'  => ['required', 'integer', 'min:0'],
        ]);

        $data['ativo'] = $request->boolean('ativo');

        return $data;
    }
}