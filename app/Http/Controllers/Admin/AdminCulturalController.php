<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CulturaAtividade;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Jeremykenedy\LaravelToast\Facades\Toast;

class AdminCulturalController extends Controller
{
    public function index(Request $request)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'cultura', 'titulo' => 'Atividades Culturais']
        ];

        $atividades = CulturaAtividade::query()
            ->when($request->filled('categoria'), fn ($q) => $q->where('categoria', $request->categoria))
            ->when($request->filled('busca'), fn ($q) => $q->where('titulo', 'like', '%' . $request->busca . '%'))
            ->when($request->periodo === 'proximas', fn ($q) => $q->whereDate('data', '>=', today()))
            ->when($request->periodo === 'passadas', fn ($q) => $q->whereDate('data', '<', today()))
            ->orderByDesc('data')
            ->paginate(15)
            ->withQueryString();

        return view('admin.social.cultura.index', compact('atividades', 'caminhos'));
    }

    public function create()
    {

        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'cultura', 'titulo' => 'Atividades Culturais'],
            ['url' => 'create', 'titulo' => 'Nova atividade'],
        ];
        
        $atividade = new CulturaAtividade(['categoria' => 'cultura', 'ativo' => true]);

        return view('admin.social.cultura.create', compact('atividade', 'caminhos'));
    }

    public function store(Request $request)
    {
        CulturaAtividade::create($this->validar($request));

        Toast::success('Atividade cadastrada com sucesso!');
        return redirect()->route('admin.social.cultura.index');
    }

    public function edit(CulturaAtividade $atividade)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'cultura', 'titulo' => 'Atividades Culturais'],
            ['url' => 'edit', 'titulo' => 'Editar atividade'],
        ];

        return view('admin.social.cultura.edit', compact('atividade', 'caminhos'));
    }

    public function update(Request $request, CulturaAtividade $atividade)
    {
        $atividade->update($this->validar($request));

        Toast::success('Atividade atualizada com sucesso!');
        return redirect()->route('admin.social.cultura.index');
    }

    public function destroy(CulturaAtividade $atividade)
    {
        $atividade->delete();

        Toast::success('Atividade apagada com sucesso!');
        return redirect()->route('admin.social.cultura.index');
    }

    private function validar(Request $request): array
    {
        $dados = $request->validate([
            'titulo'    => ['required', 'string', 'max:255'],
            'categoria' => ['required', Rule::in(array_keys(CulturaAtividade::CATEGORIAS))],
            'data'      => ['required', 'date'],
            'hora'      => ['nullable', 'date_format:H:i'],
            'local'     => ['nullable', 'string', 'max:150'],
            'descricao' => ['nullable', 'string', 'max:2000'],
            'ativo'     => ['boolean'],
        ], [
            'data.required'     => 'Informe a data da atividade.',
            'hora.date_format'  => 'Use o formato 18:00.',
        ]);

        $dados['ativo'] = $request->boolean('ativo');

        return $dados;
    }
}
