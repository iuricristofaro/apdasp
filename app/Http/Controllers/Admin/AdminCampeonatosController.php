<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EsporteCampeonato;
use App\Models\EsporteModalidade;
use Illuminate\Http\Request;
use Jeremykenedy\LaravelToast\Facades\Toast;

class AdminCampeonatosController extends Controller
{
    public function index(Request $request)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'campeonatos', 'titulo' => 'Campeonatos']
        ];

        $campeonatos = EsporteCampeonato::query()
            ->with('modalidade')
            ->when($request->filled('busca'), fn ($q) => $q->where('titulo', 'like', '%' . $request->busca . '%'))
            ->when($request->filled('modalidade'), fn ($q) => $q->where('esporte_modalidade_id', $request->modalidade))
            ->when($request->periodo === 'proximos', fn ($q) => $q->whereDate('data', '>=', today()))
            ->when($request->periodo === 'realizados', fn ($q) => $q->whereDate('data', '<', today()))
            ->orderByDesc('data')
            ->paginate(20)
            ->withQueryString();

        $modalidades = EsporteModalidade::ordenadas()->get();

        return view('admin.esporte.campeonatos.index', compact('campeonatos', 'modalidades', 'caminhos'));
    }

    public function create()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'campeonatos', 'titulo' => 'Campeonatos'],
            ['url' => 'campeonatos', 'titulo' => 'Novo Campeonatos'],
        ];

        $campeonato = new EsporteCampeonato(['ativo' => true]);
        $modalidades = EsporteModalidade::ordenadas()->get();

        return view('admin.esporte.campeonatos.create', compact('campeonato', 'modalidades','caminhos'));
    }

    public function store(Request $request)
    {
        EsporteCampeonato::create($this->validar($request));

        return redirect()->route('admin.esporte.campeonatos.index')
            ->with('success', 'Campeonato cadastrado.');
    }

    public function edit(EsporteCampeonato $campeonato)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'campeonatos', 'titulo' => 'Campeonatos'],
            ['url' => 'campeonatos', 'titulo' => 'Editar Campeonatos'],
        ];
        $modalidades = EsporteModalidade::ordenadas()->get();

        return view('admin.esporte.campeonatos.edit', compact('campeonato', 'modalidades','caminhos'));
    }

    public function update(Request $request, EsporteCampeonato $campeonato)
    {
        $campeonato->update($this->validar($request));

        return redirect()->route('admin.esporte.campeonatos.index')
            ->with('success', 'Campeonato atualizado.');
    }

    public function destroy(EsporteCampeonato $campeonato)
    {
        $campeonato->delete();

        return redirect()->route('admin.esporte.campeonatos.index')
            ->with('success', 'Campeonato apagado.');
    }

    private function validar(Request $request): array
    {
        $dados = $request->validate([
            'titulo'                => ['required', 'string', 'max:255'],
            'esporte_modalidade_id' => ['nullable', 'integer', 'exists:esporte_modalidades,id'],
            'data'                  => ['required', 'date'],
            'hora'                  => ['nullable', 'date_format:H:i'],
            'local'                 => ['nullable', 'string', 'max:150'],
            'descricao'             => ['nullable', 'string', 'max:2000'],
        ], [
            'data.required'    => 'Informe a data do campeonato.',
            'hora.date_format' => 'Use o formato 14:00.',
        ]);

        $dados['ativo'] = $request->boolean('ativo');

        return $dados;
    }
}
