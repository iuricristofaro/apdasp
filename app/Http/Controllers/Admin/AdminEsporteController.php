<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/** CRUD comum do Esporte. Cada seção tem o seu controller (Admin<Nome>Controller) que só define model, pasta e regras. */
abstract class AdminEsporteController extends Controller
{
    abstract protected function model(): string;   // ex.: Modalidade::class
    abstract protected function pasta(): string;   // ex.: 'modalidades' (views admin.<pasta>.* e rotas <pasta>.*)
    abstract protected function regras(): array;

    protected function ordenar(Builder $q): Builder
    {
        return $q->orderBy('ordem')->orderBy('id');
    }

    public function index(): View
    {
        $itens = $this->ordenar($this->model()::query())->paginate(15);

        return view("admin.{$this->pasta()}.index", compact('itens'));
    }

    public function create(): View
    {
        $item = new ($this->model())(['ativo' => true]);

        return view("admin.{$this->pasta()}.create", compact('item'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->model()::create($this->dados($request));

        return redirect()->route("{$this->pasta()}.index")->with('message', 'Item criado.');
    }

    public function edit(string $id): View
    {
        $item = $this->model()::findOrFail($id);

        return view("admin.{$this->pasta()}.edit", compact('item'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $item = $this->model()::findOrFail($id);
        $item->update($this->dados($request, $item));

        return redirect()->route("{$this->pasta()}.index")->with('message', 'Item atualizado.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $item = $this->model()::findOrFail($id);
        if (!empty($item->foto)) {
            Storage::disk('public')->delete($item->foto);
        }
        $item->delete();

        return redirect()->route("{$this->pasta()}.index")->with('message', 'Item removido.');
    }

    protected function dados(Request $request, $item = null): array
    {
        $dados = $request->validate($this->regras());

        if ($request->hasFile('foto')) {
            if ($item && $item->foto) {
                Storage::disk('public')->delete($item->foto);
            }
            $dados['foto'] = $request->file('foto')->store($this->pasta(), 'public');
        } else {
            unset($dados['foto']);
        }
        if (array_key_exists('ordem', $this->regras())) {
            $dados['ordem'] = (int) ($dados['ordem'] ?? 0);
        }
        $dados['ativo'] = $request->boolean('ativo');

        return $dados;
    }
}
