<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminHome;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminHomeController extends Controller
{
    public function index(string $secao = 'slider'): View
    {
        $itens = AdminHome::secao($secao)
            ->orderBy('ordem')->orderByDesc('data')->orderByDesc('id')->paginate(15);

        return view('admin.home.index', [
            'secao' => $secao,
            'secoes' => AdminHome::SECOES,
            'itens' => $itens,
            'totais' => AdminHome::query()->selectRaw('secao, count(*) as total')->groupBy('secao')->pluck('total', 'secao'),
        ]);
    }

    public function create(string $secao): View
    {
        return view('admin.home.form', ['secao' => $secao, 'item' => new AdminHome(['ativo' => true])]);
    }

    public function store(Request $request, string $secao): RedirectResponse
    {
        AdminHome::create($this->dados($request, $secao) + ['secao' => $secao]);

        return redirect()->route('admin.home.index', $secao)->with('message', 'Item criado.');
    }

    public function edit(string $secao, AdminHome $item): View
    {
        abort_unless($item->secao === $secao, 404);

        return view('admin.home.form', ['secao' => $secao, 'item' => $item]);
    }

    public function update(Request $request, string $secao, AdminHome $item): RedirectResponse
    {
        abort_unless($item->secao === $secao, 404);
        $dados = $this->dados($request, $secao);

        if (isset($dados['imagem']) && $item->imagem) {
            Storage::disk('public')->delete($item->imagem); // troca a imagem antiga
        }
        $item->update($dados);

        return redirect()->route('admin.home.index', $secao)->with('message', 'Item atualizado.');
    }

    public function destroy(string $secao, AdminHome $item): RedirectResponse
    {
        abort_unless($item->secao === $secao, 404);
        if ($item->imagem) {
            Storage::disk('public')->delete($item->imagem);
        }
        $item->delete();

        return redirect()->route('admin.home.index', $secao)->with('message', 'Item removido.');
    }

    /** Valida só os campos da seção e trata upload, ordem e ativo. */
    private function dados(Request $request, string $secao): array
    {
        $campos = AdminHome::SECOES[$secao]['campos'];

        $regras = collect([
            'titulo'    => 'required|string|max:150',
            'descricao' => 'nullable|string|max:1000',
            'link'      => 'nullable|string|max:255',
            'imagem'    => 'nullable|image|max:2048',
            'data'      => in_array($secao, ['noticias', 'calendario']) ? 'required|date' : 'nullable|date',
            'hora'      => 'nullable|string|max:20',
            'local'     => 'nullable|string|max:150',
            'categoria' => ($secao === 'calendario' ? 'required' : 'nullable') . '|in:' . implode(',', array_keys(AdminHome::CATEGORIAS)),
            'botao'     => 'nullable|string|max:40',
            'botao2'    => 'nullable|string|max:40',
            'link2'     => 'nullable|string|max:255',
            'tema'      => 'nullable|in:' . implode(',', array_keys(AdminHome::TEMAS)),
            'ordem'     => 'nullable|integer|min:0',
        ])->only($campos)->all();

        $dados = $request->validate($regras);

        if ($request->hasFile('imagem')) {
            $dados['imagem'] = $request->file('imagem')->store('home', 'public');
        } else {
            unset($dados['imagem']);
        }
        if (in_array('ordem', $campos)) {
            $dados['ordem'] = (int) ($dados['ordem'] ?? 0);
        }
        if (in_array('forma', $campos)) {
            $dados['forma'] = $request->boolean('forma');
        }
        $dados['ativo'] = $request->boolean('ativo');

        return $dados;
    }
}
