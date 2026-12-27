<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PedidoApoio;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminApoioController extends Controller
{
    public function index(Request $request)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'apoio', 'titulo' => 'Orientação e apoio']
        ];

        $pedidos = PedidoApoio::query()
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('assunto'), fn ($q) => $q->where('assunto', $request->assunto))
            ->when($request->filled('busca'), function ($q) use ($request) {
                $termo = '%' . $request->busca . '%';
                $q->where(fn ($w) => $w->where('nome', 'like', $termo)
                    ->orWhere('email', 'like', $termo)
                    ->orWhere('mensagem', 'like', $termo));
            })
            // Pendentes primeiro, depois em atendimento, depois concluídos; os mais novos antes.
            ->orderByRaw("CASE status WHEN 'pendente' THEN 0 WHEN 'atendimento' THEN 1 ELSE 2 END")
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.servicos.apoio.index', compact('pedidos', 'caminhos'));
    }

    // Para registrar um pedido recebido por telefone, WhatsApp ou pessoalmente.
    public function create()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'apoio', 'titulo' => 'Orientação e apoio'],
            ['url' => 'apoio', 'titulo' => 'Novo Orientação e apoio'],
        ];

        $pedido = new PedidoApoio(['status' => 'pendente']);

        return view('admin.servicos.apoio.create', compact('pedido', 'caminhos'));
    }

    public function store(Request $request)
    {
        PedidoApoio::create($this->validar($request));

        return redirect()->route('admin.servicos.apoio.index')
            ->with('success', 'Pedido cadastrado.');
    }

    public function edit(PedidoApoio $pedido)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'apoio', 'titulo' => 'Orientação e apoio'],
            ['url' => 'apoio', 'titulo' => 'Editar Orientação e apoio'],
        ];

        return view('admin.servicos.apoio.edit', compact('pedido', 'caminhos'));
    }

    public function update(Request $request, PedidoApoio $pedido)
    {
        $pedido->update($this->validar($request));

        return redirect()->route('admin.servicos.apoio.index')
            ->with('success', 'Pedido atualizado.');
    }

    public function destroy(PedidoApoio $pedido)
    {
        $pedido->delete();

        return redirect()->route('admin.servicos.apoio.index')
            ->with('success', 'Pedido apagado.');
    }

    private function validar(Request $request): array
    {
        $request->merge([
            'whatsapp' => preg_replace('/\D/', '', (string) $request->whatsapp) ?: null,
        ]);

        return $request->validate([
            'nome'      => ['required', 'string', 'max:255'],
            'email'     => ['nullable', 'email', 'max:255', 'required_without:whatsapp'],
            'whatsapp'  => ['nullable', 'digits_between:10,13', 'required_without:email'],
            'assunto'   => ['required', Rule::in(PedidoApoio::ASSUNTOS)],
            'mensagem'  => ['required', 'string', 'max:3000'],
            'status'    => ['required', Rule::in(array_keys(PedidoApoio::STATUS))],
            'anotacoes' => ['nullable', 'string', 'max:3000'],
        ], [
            'email.required_without'    => 'Informe o e-mail ou o WhatsApp.',
            'whatsapp.required_without' => 'Informe o WhatsApp ou o e-mail.',
            'whatsapp.digits_between'   => 'Informe o WhatsApp com DDD.',
        ]);
    }
}
