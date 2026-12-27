<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PedidoInterprete;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminInterpreteController extends Controller
{
    public function index(Request $request)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'interprete de libras', 'titulo' => 'Intérprete de Libras']
        ];

        $pedidos = PedidoInterprete::query()
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('de'), fn ($q) => $q->whereDate('data_evento', '>=', $request->de))
            ->when($request->filled('busca'), function ($q) use ($request) {
                $termo = '%' . $request->busca . '%';
                $q->where(fn ($w) => $w->where('nome', 'like', $termo)
                    ->orWhere('email', 'like', $termo)
                    ->orWhere('local_atividade', 'like', $termo)
                    ->orWhere('interprete', 'like', $termo));
            })
            // Pendentes primeiro, depois confirmados, realizados e cancelados;
            // dentro de cada grupo, o evento mais próximo antes.
            ->orderByRaw("CASE status WHEN 'pendente' THEN 0 WHEN 'confirmado' THEN 1 WHEN 'realizado' THEN 2 ELSE 3 END")
            ->orderBy('data_evento')
            ->orderBy('horario')
            ->paginate(15)
            ->withQueryString();

        return view('admin.servicos.interprete.index', compact('pedidos', 'caminhos'));
    }

    // Para registrar um pedido recebido por telefone, WhatsApp ou pessoalmente.
    public function create()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'interprete de libras', 'titulo' => 'Intérprete de Libras'],
            ['url' => 'create', 'titulo' => 'Novo Intérprete de Libras']
        ];

        $pedido = new PedidoInterprete(['status' => 'pendente']);

        return view('admin.servicos.interprete.create', compact('pedido', 'caminhos'));
    }

    public function store(Request $request)
    {
        PedidoInterprete::create($this->validar($request));

        return redirect()->route('admin.servicos.interprete.index')
            ->with('success', 'Pedido cadastrado.');
    }

    public function edit(PedidoInterprete $pedido)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'interprete de libras', 'titulo' => 'Intérprete de Libras'],
            ['url' => 'edit', 'titulo' => 'edit Intérprete de Libras']
        ];

        return view('admin.servicos.interprete.edit', compact('pedido', 'caminhos'));
    }

    public function update(Request $request, PedidoInterprete $pedido)
    {
        $pedido->update($this->validar($request));

        return redirect()->route('admin.servicos.interprete.index')
            ->with('success', 'Pedido atualizado.');
    }

    public function destroy(PedidoInterprete $pedido)
    {
        $pedido->delete();

        return redirect()->route('admin.servicos.interprete.index')
            ->with('success', 'Pedido apagado.');
    }

    // No admin a data pode ser passada (registrar evento já realizado).
    private function validar(Request $request): array
    {
        $request->merge([
            'whatsapp' => preg_replace('/\D/', '', (string) $request->whatsapp) ?: null,
        ]);

        return $request->validate([
            'nome'            => ['required', 'string', 'max:255'],
            'email'           => ['nullable', 'email', 'max:255', 'required_without:whatsapp'],
            'whatsapp'        => ['nullable', 'digits_between:10,13', 'required_without:email'],
            'data_evento'     => ['required', 'date'],
            'horario'         => ['required', 'date_format:H:i'],
            'local_atividade' => ['required', 'string', 'max:1500'],
            'status'          => ['required', Rule::in(array_keys(PedidoInterprete::STATUS))],
            'interprete'      => ['nullable', 'string', 'max:255'],
            'anotacoes'       => ['nullable', 'string', 'max:3000'],
        ], [
            'email.required_without'    => 'Informe o e-mail ou o WhatsApp.',
            'whatsapp.required_without' => 'Informe o WhatsApp ou o e-mail.',
            'whatsapp.digits_between'   => 'Informe o WhatsApp com DDD.',
            'horario.date_format'       => 'Informe o horário no formato 14:30.',
        ]);
    }
}
