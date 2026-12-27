<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EstatutoCapitulo;
use App\Models\EstatutoDocumento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Jeremykenedy\LaravelToast\Facades\Toast;

class AdminEstatutoController extends Controller
{
    /* ---------- Capítulos ---------- */

    public function index()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'estatuto', 'titulo' => 'Estatuto'],
        ];

        $capitulos = EstatutoCapitulo::ordenados()->paginate(15);
        $documento = EstatutoDocumento::first();

        return view('admin.estatuto.index', compact('capitulos', 'documento', 'caminhos'));
    }

    public function create()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'estatuto', 'titulo' => 'Estatuto'],
            ['url' => 'create', 'titulo' => 'Novo capítulo'],
        ];
        
        $capitulo = new EstatutoCapitulo([
            'ordem' => (EstatutoCapitulo::max('ordem') ?? 0) + 1,
            'ativo' => true,
        ]);

        return view('admin.estatuto.create', compact('capitulo', 'caminhos'));
    }

    public function store(Request $request)
    {
        EstatutoCapitulo::create($this->validar($request));

        Toast::success('Capítulo cadastrado com sucesso!');
        return redirect()->route('admin.estatuto.index');
    }

    public function edit(EstatutoCapitulo $capitulo)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'estatuto', 'titulo' => 'Estatuto'],
            ['url' => 'edit', 'titulo' => 'Editar capítulo'],
        ];

        return view('admin.estatuto.edit', compact('capitulo', 'caminhos'));
    }

    public function update(Request $request, EstatutoCapitulo $capitulo)
    {
        $capitulo->update($this->validar($request));

        Toast::success('Capítulo atualizado com sucesso!');
        return redirect()->route('admin.estatuto.index');
    }

    public function destroy(EstatutoCapitulo $capitulo)
    {
        $capitulo->delete();

        Toast::success('Capítulo apagado com sucesso!');
        return redirect()->route('admin.estatuto.index');
    }

    /* ---------- PDF do estatuto ---------- */

    public function pdf()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'estatuto', 'titulo' => 'Estatuto'],
            ['url' => 'pdf', 'titulo' => 'PDF do estatuto'],
        ];
        $documento = EstatutoDocumento::first();

        return view('admin.estatuto.pdf', compact('documento', 'caminhos'));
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

        Toast::success('PDF do estatuto atualizado com sucesso!');
        return redirect()->route('admin.estatuto.pdf');
    }

    public function pdfDestroy()
    {
        if ($documento = EstatutoDocumento::first()) {
            Storage::disk('public')->delete($documento->arquivo);
            $documento->delete();
        }

        Toast::success('PDF removido com sucesso!');
        return redirect()->route('admin.estatuto.pdf');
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