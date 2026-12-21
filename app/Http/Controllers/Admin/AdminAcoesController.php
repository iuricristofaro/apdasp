<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcaoSocial;
use Illuminate\Http\Request;

class AdminAcoesController extends Controller
{
    public function index()
    {
        $acoes = AcaoSocial::ordenadas()->paginate(15);

        return view('admin.social.acoes.index', compact('acoes'));
    }

    public function create()
    {
        $acao = new AcaoSocial([
            'ordem' => (AcaoSocial::max('ordem') ?? 0) + 1,
            'ativo' => true,
        ]);

        return view('admin.social.acoes.create', compact('acao'));
    }

    public function store(Request $request)
    {
        AcaoSocial::create($this->validar($request));

        return redirect()->route('admin.social.acoes.index')
            ->with('success', 'Ação cadastrada.');
    }

    public function edit(AcaoSocial $acao)
    {
        return view('admin.social.acoes.edit', compact('acao'));
    }

    public function update(Request $request, AcaoSocial $acao)
    {
        $acao->update($this->validar($request));

        return redirect()->route('admin.social.acoes.index')
            ->with('success', 'Ação atualizada.');
    }

    public function destroy(AcaoSocial $acao)
    {
        $acao->delete();

        return redirect()->route('admin.social.acoes.index')
            ->with('success', 'Ação apagada.');
    }

    private function validar(Request $request): array
    {
        $data = $request->validate([
            'titulo'    => ['required', 'string', 'max:255'],
            'descricao' => ['nullable', 'string', 'max:1000'],
            'ordem'     => ['required', 'integer', 'min:0'],
        ]);

        $data['ativo'] = $request->boolean('ativo');

        return $data;
    }
}