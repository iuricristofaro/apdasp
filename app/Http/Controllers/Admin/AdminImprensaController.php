<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ImprensaConfig;
use App\Models\ImprensaMateria;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Jeremykenedy\LaravelToast\Facades\Toast;

class AdminImprensaController extends Controller
{
    /* ---------- Matérias ("Na mídia") ---------- */

    public function index()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'imprensa', 'titulo' => 'Imprensa']
        ];

        $materias = ImprensaMateria::recentes()->paginate(15);

        return view('admin.multimidia.imprensa.index', compact('materias', 'caminhos'));
    }

    public function create()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'imprensa', 'titulo' => 'Imprensa'],
            ['url' => 'imprensa', 'titulo' => 'Novo Imprensa']
        ];

        $materia = new ImprensaMateria(['data' => today(), 'ativo' => true]);

        return view('admin.multimidia.imprensa.create', compact('materia', 'caminhos'));
    }

    public function store(Request $request)
    {
        ImprensaMateria::create($this->validar($request));
        Toast::success('Imprensa cadastrada com sucesso!');
        return redirect()->route('admin.multimidia.imprensa.index');
    }

    public function edit(ImprensaMateria $materia)
    {
         $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'imprensa', 'titulo' => 'Imprensa'],
            ['url' => 'imprensa', 'titulo' => 'Editar Imprensa']
        ];
        return view('admin.multimidia.imprensa.edit', compact('materia'));
    }

    public function update(Request $request, ImprensaMateria $materia)
    {
        $materia->update($this->validar($request));
        
        Toast::success('Editar cadastrada com sucesso!');
        return redirect()->route('admin.multimidia.imprensa.index');
    }

    public function destroy(ImprensaMateria $materia)
    {
        $materia->delete();

        return redirect()->route('admin.multimidia.imprensa.index')
            ->with('success', 'Matéria apagada.');
    }

    /* ---------- Contato de imprensa e kit ---------- */

    public function config()
    {
        $config = ImprensaConfig::atual();

        return view('admin.multimidia.imprensa.config', compact('config'));
    }

    public function configUpdate(Request $request)
    {
        // Guarda só os dígitos do WhatsApp (vazio vira null).
        $request->merge([
            'whatsapp' => preg_replace('/\D/', '', (string) $request->whatsapp) ?: null,
        ]);

        $data = $request->validate([
            'responsavel'  => ['nullable', 'string', 'max:255'],
            'email'        => ['nullable', 'email', 'max:255'],
            'whatsapp'     => ['nullable', 'digits_between:10,13'],
            'logotipo'     => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,zip', 'max:10240'],
            'apresentacao' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
        ], [
            'whatsapp.digits_between' => 'Informe o WhatsApp com DDD.',
            'logotipo.mimes'          => 'O logotipo precisa ser PNG, JPG, WebP ou ZIP.',
            'apresentacao.mimes'      => 'A apresentação precisa ser um PDF.',
        ]);

        $config = ImprensaConfig::first() ?? new ImprensaConfig();
        $dados  = Arr::only($data, ['responsavel', 'email', 'whatsapp']);

        foreach (['logotipo', 'apresentacao'] as $campo) {
            if ($request->hasFile($campo)) {
                $novo = $request->file($campo)->store('imprensa', 'public');
                $this->apagar($config->{$campo});
                $dados[$campo] = $novo;
            } elseif ($request->boolean('remover_' . $campo)) {
                $this->apagar($config->{$campo});
                $dados[$campo] = null;
            }
        }

        $config->fill($dados)->save();

        return redirect()->route('admin.multimidia.imprensa.config')
            ->with('success', 'Contato e kit de imprensa atualizados.');
    }

    private function validar(Request $request): array
    {
        $data = $request->validate([
            'titulo'  => ['required', 'string', 'max:255'],
            'veiculo' => ['required', Rule::in(ImprensaMateria::VEICULOS)],
            'data'    => ['required', 'date'],
            'url'     => ['nullable', 'url', 'max:255'],
        ], [
            'url.url' => 'Informe o endereço completo, começando com https://',
        ]);

        $data['ativo'] = $request->boolean('ativo');

        return $data;
    }

    private function apagar(?string $caminho): void
    {
        if ($caminho) {
            Storage::disk('public')->delete($caminho);
        }
    }
}
