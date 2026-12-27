<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DiretoriaMembro;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Jeremykenedy\LaravelToast\Facades\Toast;

class AdminDiretoriaController extends Controller
{
    public function index()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'diretoria', 'titulo' => 'Diretoria']
        ];

        $membros = DiretoriaMembro::ordenados()->paginate(15);

        return view('admin.diretoria.index', compact('membros', 'caminhos'));
    }

    public function create()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'diretoria', 'titulo' => 'Diretoria'],
            ['url' => 'create', 'titulo' => 'Novo membro'],
        ];

        $membro = new DiretoriaMembro([
            'ordem' => (DiretoriaMembro::max('ordem') ?? 0) + 1,
            'ativo' => true
        ]);

        return view('admin.diretoria.create', compact('membro', 'caminhos'));
    }

    public function store(Request $request)
    {
        $data = $this->validar($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('diretoria', 'public');
        }

        DiretoriaMembro::create($data);
        Toast::success('Membro cadastrado com sucesso!');
        return redirect()->route('admin.diretoria.index');
    }

    public function edit(DiretoriaMembro $membro)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'diretoria', 'titulo' => 'Diretoria'],
            ['url' => 'edit', 'titulo' => 'Editar membro'],
        ];

        return view('admin.diretoria.edit', compact('membro', 'caminhos'));
    }

    public function update(Request $request, DiretoriaMembro $membro)
    {
        $data = $this->validar($request);

        if ($request->hasFile('foto')) {
            $novaFoto = $request->file('foto')->store('diretoria', 'public');
            $this->apagarFoto($membro);
            $data['foto'] = $novaFoto;
        } elseif ($request->boolean('remover_foto')) {
            $this->apagarFoto($membro);
            $data['foto'] = null;
        }

        $membro->update($data);
        Toast::success('Membro atualizado com sucesso!');
        return redirect()->route('admin.diretoria.index');
    }

    public function destroy(DiretoriaMembro $membro)
    {
        $this->apagarFoto($membro);
        $membro->delete();

        Toast::success('Membro apagado com sucesso!');
        return redirect()->route('admin.diretoria.index');
    }

    private function validar(Request $request): array
    {
        $data = $request->validate([
            'nome'    => ['required', 'string', 'max:255'],
            'cargo'   => ['required', 'string', 'max:255'],
            'mandato' => ['required', 'string', 'max:20'],
            'ordem'   => ['required', 'integer', 'min:0'],
            'foto'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $data = Arr::except($data, ['foto']);   // o arquivo é tratado à parte
        $data['ativo'] = $request->boolean('ativo');

        return $data;
    }

    private function apagarFoto(DiretoriaMembro $membro): void
    {
        if ($membro->foto) {
            Storage::disk('public')->delete($membro->foto);
        }
    }
}