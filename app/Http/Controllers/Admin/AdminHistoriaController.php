<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HistoriaMarco;
use Illuminate\Http\Request;

class AdminHistoriaController extends Controller
{
    public function index()
    {
        $marcos = HistoriaMarco::ordenados()->paginate(15);

        return view('admin.historia.index', compact('marcos'));
    }

    public function create()
    {
        $marco = new HistoriaMarco([
            'ordem' => (HistoriaMarco::max('ordem') ?? 0) + 1,
            'ativo' => true,
        ]);

        return view('admin.historia.create', compact('marco'));
    }

    public function store(Request $request)
    {
        HistoriaMarco::create($this->validar($request));

        return redirect()->route('admin.historia.index')
            ->with('success', 'Marco cadastrado.');
    }

    public function edit(HistoriaMarco $marco)
    {
        return view('admin.historia.edit', compact('marco'));
    }

    public function update(Request $request, HistoriaMarco $marco)
    {
        $marco->update($this->validar($request));

        return redirect()->route('admin.historia.index')
            ->with('success', 'Marco atualizado.');
    }

    public function destroy(HistoriaMarco $marco)
    {
        $marco->delete();

        return redirect()->route('admin.historia.index')
            ->with('success', 'Marco apagado.');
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