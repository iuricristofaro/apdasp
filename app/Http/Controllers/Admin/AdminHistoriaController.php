<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HistoriaMarco;
use Illuminate\Http\Request;
use Jeremykenedy\LaravelToast\Facades\Toast;

class AdminHistoriaController extends Controller
{
    public function index()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'historia', 'titulo' => 'História'],
        ];
        $marcos = HistoriaMarco::ordenados()->paginate(15);

        return view('admin.historia.index', compact('marcos', 'caminhos'));
    }

    public function create()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'historia', 'titulo' => 'História'],
            ['url' => 'create', 'titulo' => 'Novo marco'],
        ];

        $marco = new HistoriaMarco([
            'ordem' => (HistoriaMarco::max('ordem') ?? 0) + 1,
            'ativo' => true,
        ]);

        return view('admin.historia.create', compact('marco', 'caminhos'));
    }

    public function store(Request $request)
    {
        HistoriaMarco::create($this->validar($request));

        Toast::success('História cadastrada com sucesso!');
        return redirect()->route('admin.historia.index');
    }

    public function edit(HistoriaMarco $marco)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => route('admin.historia.index'), 'titulo' => 'História'],
            ['url' => 'edit', 'titulo' => 'Editar marco'],
        ];
        return view('admin.historia.edit', compact('marco', 'caminhos'));
    }

    public function update(Request $request, HistoriaMarco $marco)
    {
        $marco->update($this->validar($request));

        Toast::success('História atualizada com sucesso!');       
        return redirect()->route('admin.historia.index');
    }

    public function destroy(HistoriaMarco $marco)
    {
        $marco->delete();
        
        Toast::success('História apagada com sucesso!');
        return redirect()->route('admin.historia.index');
    }

    private function validar(Request $request): array
    {
        $data = $request->validate([
            'ano'   => ['required', 'string', 'max:30'],
            'texto' => ['required', 'string'],
            'ordem' => ['required', 'integer', 'min:0'],
        ]);

        $data['ativo'] = $request->boolean('ativo');

        return $data;
    }
}