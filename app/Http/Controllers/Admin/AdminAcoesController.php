<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcaoSocial;
use Illuminate\Http\Request;
use Jeremykenedy\LaravelToast\Facades\Toast;

class AdminAcoesController extends Controller
{
    public function index()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'acoes', 'titulo' => 'Ações Sociais']
        ];

        $acoes = AcaoSocial::ordenadas()->paginate(15);

        return view('admin.social.acoes.index', compact('acoes', 'caminhos'));
    }

    public function create()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'acoes', 'titulo' => 'Ações Sociais'],
            ['url' => 'create', 'titulo' => 'Nova ação'],
        ];
        $acao = new AcaoSocial([
            'ordem' => (AcaoSocial::max('ordem') ?? 0) + 1,
            'ativo' => true,
        ]);

        return view('admin.social.acoes.create', compact('acao', 'caminhos'));
    }

    public function store(Request $request)
    {
        AcaoSocial::create($this->validar($request));

        Toast::success('Ação cadastrada com sucesso!');
        return redirect()->route('admin.social.acoes.index');
    }

    public function edit(AcaoSocial $acao)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'acoes', 'titulo' => 'Ações Sociais'],
            ['url' => 'edit', 'titulo' => 'Editar ação'],
        ];
        return view('admin.social.acoes.edit', compact('acao', 'caminhos'));
    }

    public function update(Request $request, AcaoSocial $acao)
    {
        $acao->update($this->validar($request));

        Toast::success('Ação atualizada com sucesso!');
        return redirect()->route('admin.social.acoes.index');
    }

    public function destroy(AcaoSocial $acao)
    {
        $acao->delete();

        Toast::success('Ação apagada com sucesso!');
        return redirect()->route('admin.social.acoes.index');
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