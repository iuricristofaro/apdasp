<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EsporteModalidade;
use App\Models\EsporteResultado;
use Illuminate\Http\Request;
use Jeremykenedy\LaravelToast\Facades\Toast;

class AdminResultadosController extends Controller
{
    public function index(Request $request)
    {

        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'resultados', 'titulo' => 'Resultados']
        ];

        $resultados = EsporteResultado::query()
            ->with('modalidade')
            ->when($request->filled('busca'), function ($q) use ($request) {
                $termo = '%' . $request->busca . '%';
                $q->where(fn ($w) => $w->where('competicao', 'like', $termo)
                    ->orWhere('mandante', 'like', $termo)
                    ->orWhere('visitante', 'like', $termo));
            })
            ->when($request->filled('modalidade'), fn ($q) => $q->where('esporte_modalidade_id', $request->modalidade))
            ->recentes()
            ->paginate(20)
            ->withQueryString();

        $modalidades = EsporteModalidade::ordenadas()->get();

        return view('admin.esporte.resultados.index', compact('resultados', 'modalidades', 'caminhos'));
    }

    public function create()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'resultados', 'titulo' => 'Resultados'],
            ['url' => 'resultados', 'titulo' => 'Novo Resultados'],
        ];

        $resultado = new EsporteResultado([
            'ativo'    => true,
            'data'     => today(),
            'mandante' => EsporteResultado::NOSSO_TIME,
        ]);

        return view('admin.esporte.resultados.create', $this->dadosDoFormulario($resultado), compact('caminhos'));
    }

    public function store(Request $request)
    {
        EsporteResultado::create($this->validar($request));

        return redirect()->route('admin.esporte.resultados.index')
            ->with('success', 'Resultado cadastrado.');
    }

    public function edit(EsporteResultado $resultado)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'resultados', 'titulo' => 'Resultados'],
            ['url' => 'resultados', 'titulo' => 'Editar Resultados'],
        ];

        return view('admin.esporte.resultados.edit', $this->dadosDoFormulario($resultado), compact('caminhos'));
    }

    public function update(Request $request, EsporteResultado $resultado)
    {
        $resultado->update($this->validar($request));

        return redirect()->route('admin.esporte.resultados.index')
            ->with('success', 'Resultado atualizado.');
    }

    public function destroy(EsporteResultado $resultado)
    {
        $resultado->delete();

        return redirect()->route('admin.esporte.resultados.index')
            ->with('success', 'Resultado apagado.');
    }

    private function dadosDoFormulario(EsporteResultado $resultado): array
    {
        return [
            'resultado'    => $resultado,
            'modalidades'  => EsporteModalidade::ordenadas()->get(),
            // Competições já usadas, para sugerir ao digitar.
            'competicoes'  => EsporteResultado::query()->select('competicao')->distinct()->orderBy('competicao')->pluck('competicao'),
        ];
    }

    private function validar(Request $request): array
    {
        $dados = $request->validate([
            'data'                  => ['required', 'date'],
            'competicao'            => ['required', 'string', 'max:120'],
            'esporte_modalidade_id' => ['nullable', 'integer', 'exists:esporte_modalidades,id'],
            'mandante'              => ['required', 'string', 'max:100'],
            'gols_mandante'         => ['required', 'integer', 'min:0', 'max:999'],
            'visitante'             => ['required', 'string', 'max:100', 'different:mandante'],
            'gols_visitante'        => ['required', 'integer', 'min:0', 'max:999'],
        ], [
            'visitante.different'    => 'O mandante e o visitante precisam ser times diferentes.',
            'gols_mandante.required' => 'Informe os gols do mandante.',
            'gols_visitante.required' => 'Informe os gols do visitante.',
        ]);

        $dados['ativo'] = $request->boolean('ativo');

        return $dados;
    }
}
