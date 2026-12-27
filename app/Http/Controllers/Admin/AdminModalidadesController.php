<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EsporteModalidade;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Jeremykenedy\LaravelToast\Facades\Toast;

class AdminModalidadesController extends Controller
{
    public function index()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'modalidades', 'titulo' => 'Modalidades']
        ];

        $modalidades = EsporteModalidade::ordenadas()->get();

        return view('admin.esporte.modalidades.index', compact('modalidades', 'caminhos'));
    }

    public function create()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'modalidades', 'titulo' => 'Modalidades'],
            ['url' => 'modalidades', 'titulo' => 'Novo Modalidades'],
        ];

        $modalidade = new EsporteModalidade([
            'ativo' => true,
            'ordem' => (int) EsporteModalidade::max('ordem') + 1,
        ]);

        return view('admin.esporte.modalidades.create', compact('modalidade', 'caminhos'));
    }

    public function store(Request $request)
    {
        EsporteModalidade::create($this->validar($request));

        return redirect()->route('admin.esporte.modalidades.index')
            ->with('success', 'Modalidade cadastrada.');
    }

    public function edit(EsporteModalidade $modalidade)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'modalidades', 'titulo' => 'Modalidades'],
            ['url' => 'modalidades', 'titulo' => 'Editar Modalidades'],
        ];

        return view('admin.esporte.modalidades.edit', compact('modalidade', 'caminhos'));
    }

    public function update(Request $request, EsporteModalidade $modalidade)
    {
        $modalidade->update($this->validar($request, $modalidade));

        return redirect()->route('admin.esporte.modalidades.index')
            ->with('success', 'Modalidade atualizada.');
    }

    public function destroy(EsporteModalidade $modalidade)
    {
        $modalidade->delete();

        return redirect()->route('admin.esporte.modalidades.index')
            ->with('success', 'Modalidade apagada.');
    }

    private function validar(Request $request, ?EsporteModalidade $atual = null): array
    {
        $dados = $request->validate([
            'nome'               => ['required', 'string', 'max:100',
                                     Rule::unique('esporte_modalidades', 'nome')->ignore($atual?->id)],
            'descricao'          => ['nullable', 'string', 'max:255'],
            'treino_dia_horario' => ['nullable', 'string', 'max:150'],
            'treino_local'       => ['nullable', 'string', 'max:150'],
            'ordem'              => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [
            'nome.unique' => 'Já existe uma modalidade com esse nome.',
        ]);

        $dados['ordem'] = (int) ($dados['ordem'] ?? 0);
        $dados['ativo'] = $request->boolean('ativo');

        return $dados;
    }
}
