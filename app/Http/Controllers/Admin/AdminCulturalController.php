<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AtividadeCultural;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminCulturalController extends Controller
{
    public function index(Request $request)
    {
        $periodo = $request->get('periodo', 'proximas');

        $atividades = AtividadeCultural::query()
            ->when($request->filled('categoria'), fn ($q) => $q->where('categoria', $request->categoria))
            ->when($periodo === 'proximas', fn ($q) =>
                $q->whereDate('data', '>=', today())->orderBy('data')->orderBy('hora'))
            ->when($periodo === 'passadas', fn ($q) =>
                $q->whereDate('data', '<', today())->orderByDesc('data')->orderByDesc('hora'))
            ->when($periodo === 'todas', fn ($q) =>
                $q->orderByDesc('data')->orderByDesc('hora'))
            ->paginate(15)
            ->withQueryString();

        return view('admin.social.cultura.index', compact('atividades', 'periodo'));
    }

    public function create()
    {
        $atividade = new AtividadeCultural(['ativo' => true]);

        return view('admin.social.cultura.create', compact('atividade'));
    }

    public function store(Request $request)
    {
        AtividadeCultural::create($this->validar($request));

        return redirect()->route('admin.social.cultura.index')
            ->with('success', 'Atividade cadastrada.');
    }

    public function edit(AtividadeCultural $atividade)
    {
        return view('admin.social.cultura.edit', compact('atividade'));
    }

    public function update(Request $request, AtividadeCultural $atividade)
    {
        $atividade->update($this->validar($request));

        return redirect()->route('admin.social.cultura.index')
            ->with('success', 'Atividade atualizada.');
    }

    public function destroy(AtividadeCultural $atividade)
    {
        $atividade->delete();

        return redirect()->route('admin.social.cultura.index')
            ->with('success', 'Atividade apagada.');
    }

    private function validar(Request $request): array
    {
        $data = $request->validate([
            'titulo'    => ['required', 'string', 'max:255'],
            'categoria' => ['required', Rule::in(AtividadeCultural::CATEGORIAS)],
            'data'      => ['required', 'date'],
            'hora'      => ['nullable', 'date_format:H:i'],
            'local'     => ['nullable', 'string', 'max:255'],
            'descricao' => ['nullable', 'string'],
        ]);

        $data['hora']  = $data['hora'] ?? null;
        $data['ativo'] = $request->boolean('ativo');

        return $data;
    }
}