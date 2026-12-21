<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ParceiroApoiador;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

class AdminSocialController extends Controller
{
    public function index()
    {
        $parceiros = ParceiroApoiador::ordenados()->paginate(15);

        return view('admin.social.parceiros.index', compact('parceiros'));
    }

    public function create()
    {
        $parceiro = new ParceiroApoiador([
            'ordem' => (ParceiroApoiador::max('ordem') ?? 0) + 1,
            'ativo' => true,
        ]);

        return view('admin.social.parceiros.create', compact('parceiro'));
    }

    public function store(Request $request)
    {
        $data = $this->validar($request);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('parceiros', 'public');
        }

        ParceiroApoiador::create($data);

        return redirect()->route('admin.social.parceiros.index')
            ->with('success', 'Parceiro cadastrado.');
    }

    public function edit(ParceiroApoiador $parceiro)
    {
        return view('admin.social.parceiros.edit', compact('parceiro'));
    }

    public function update(Request $request, ParceiroApoiador $parceiro)
    {
        $data = $this->validar($request);

        if ($request->hasFile('logo')) {
            $novo = $request->file('logo')->store('parceiros', 'public');
            $this->apagarLogo($parceiro);
            $data['logo'] = $novo;
        } elseif ($request->boolean('remover_logo')) {
            $this->apagarLogo($parceiro);
            $data['logo'] = null;
        }

        $parceiro->update($data);

        return redirect()->route('admin.social.parceiros.index')
            ->with('success', 'Parceiro atualizado.');
    }

    public function destroy(ParceiroApoiador $parceiro)
    {
        $this->apagarLogo($parceiro);
        $parceiro->delete();

        return redirect()->route('admin.social.parceiros.index')
            ->with('success', 'Parceiro apagado.');
    }

    private function validar(Request $request): array
    {
        $data = $request->validate([
            'nome'  => ['required', 'string', 'max:255'],
            'site'  => ['nullable', 'url', 'max:255'],
            'ordem' => ['required', 'integer', 'min:0'],
            'logo'  => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'site.url' => 'Informe o endereço completo, começando com https://',
        ]);

        $data = Arr::except($data, ['logo']);   // o arquivo é tratado à parte
        $data['ativo'] = $request->boolean('ativo');

        return $data;
    }

    private function apagarLogo(ParceiroApoiador $parceiro): void
    {
        if ($parceiro->logo) {
            Storage::disk('public')->delete($parceiro->logo);
        }
    }
}