<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DiretoriaMembro;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

class AdminDiretoriaController extends Controller
{
    public function index()
    {
        $membros = DiretoriaMembro::ordenados()->paginate(15);

        return view('admin.diretoria.index', compact('membros'));
    }

    public function create()
    {
        $membro = new DiretoriaMembro([
            'ordem' => (DiretoriaMembro::max('ordem') ?? 0) + 1,
            'ativo' => true,
        ]);

        return view('admin.diretoria.create', compact('membro'));
    }

    public function store(Request $request)
    {
        $data = $this->validar($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('diretoria', 'public');
        }

        DiretoriaMembro::create($data);

        return redirect()->route('admin.diretoria.index')
            ->with('success', 'Membro cadastrado.');
    }

    public function edit(DiretoriaMembro $membro)
    {
        return view('admin.diretoria.edit', compact('membro'));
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

        return redirect()->route('admin.diretoria.index')
            ->with('success', 'Membro atualizado.');
    }

    public function destroy(DiretoriaMembro $membro)
    {
        $this->apagarFoto($membro);
        $membro->delete();

        return redirect()->route('admin.diretoria.index')
            ->with('success', 'Membro apagado.');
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