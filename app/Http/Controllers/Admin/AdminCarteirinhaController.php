<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PedidoCarteirinha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminCarteirinhaController extends Controller
{
    public function index(Request $request)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'carteirinha de associado', 'titulo' => 'Carteirinha de associado']
        ];

        $pedidos = PedidoCarteirinha::query()
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('tipo'), fn ($q) => $q->where('tipo', $request->tipo))
            ->when($request->filled('busca'), function ($q) use ($request) {
                $termo = '%' . $request->busca . '%';
                $q->where(fn ($w) => $w->where('nome', 'like', $termo)
                    ->orWhere('email', 'like', $termo)
                    ->orWhere('matricula', 'like', $termo));
            })
            // Pendentes primeiro, depois em produção, prontas, entregues e recusados; os mais antigos antes.
            ->orderByRaw("CASE status WHEN 'pendente' THEN 0 WHEN 'em_producao' THEN 1 WHEN 'pronta' THEN 2 WHEN 'entregue' THEN 3 ELSE 4 END")
            ->orderBy('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.servicos.carteirinha.index', compact('pedidos', 'caminhos'));
    }

    // Para registrar um pedido feito na sede, por telefone ou WhatsApp.
    public function create()
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'carteirinha de associado', 'titulo' => 'Carteirinha de associado'],
            ['url' => 'create', 'titulo' => 'Novo Carteirinha de associado'],
        ];

        $pedido = new PedidoCarteirinha(['status' => 'pendente', 'tipo' => 'Primeira via']);

        return view('admin.servicos.carteirinha.create', compact('pedido', 'caminhos'));
    }

    public function store(Request $request)
    {
        $data = $this->validar($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = PedidoCarteirinha::guardarFoto($request->file('foto'));
        } else {
            unset($data['foto']);
        }

        PedidoCarteirinha::create($data);

        return redirect()->route('admin.servicos.carteirinha.index')
            ->with('success', 'Pedido cadastrado.');
    }

    public function edit(PedidoCarteirinha $pedido)
    {
        $caminhos = [
            ['url' => '', 'titulo' => 'Dashboard'],
            ['url' => 'carteirinha de associado', 'titulo' => 'Carteirinha de associado'],
            ['url' => 'create', 'titulo' => 'edit Carteirinha de associado'],
        ];

        return view('admin.servicos.carteirinha.edit', compact('pedido', 'caminhos'));
    }

    public function update(Request $request, PedidoCarteirinha $pedido)
    {
        $data = $this->validar($request);

        if ($request->hasFile('foto')) {
            PedidoCarteirinha::apagarFoto($pedido->foto);
            $data['foto'] = PedidoCarteirinha::guardarFoto($request->file('foto'));
        } else {
            unset($data['foto']);
        }

        $pedido->update($data);

        return redirect()->route('admin.servicos.carteirinha.index')
            ->with('success', 'Pedido atualizado.');
    }

    public function destroy(PedidoCarteirinha $pedido)
    {
        PedidoCarteirinha::apagarFoto($pedido->foto);
        $pedido->delete();

        return redirect()->route('admin.servicos.carteirinha.index')
            ->with('success', 'Pedido apagado.');
    }

    // A foto fica em disco privado: só é entregue a quem está logado no admin.
    public function foto(PedidoCarteirinha $pedido)
    {
        abort_unless($pedido->foto && Storage::disk(PedidoCarteirinha::DISCO)->exists($pedido->foto), 404);

        return Storage::disk(PedidoCarteirinha::DISCO)->response(
            $pedido->foto,
            null,
            ['Cache-Control' => 'private, max-age=300']
        );
    }

    // Prévia da carteirinha no tamanho de cartão: Imprimir > Salvar como PDF.
    public function imprimir(PedidoCarteirinha $pedido)
    {
        return view('admin.servicos.carteirinha.imprimir', compact('pedido'));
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
            'matricula' => ['nullable', 'string', 'max:30'],
            'tipo'      => ['required', Rule::in(PedidoCarteirinha::TIPOS)],
            'status'    => ['required', Rule::in(array_keys(PedidoCarteirinha::STATUS))],
            'validade'  => ['nullable', 'date'],
            'anotacoes' => ['nullable', 'string', 'max:3000'],
            'foto'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'email.required_without'    => 'Informe o e-mail ou o WhatsApp.',
            'whatsapp.required_without' => 'Informe o WhatsApp ou o e-mail.',
            'whatsapp.digits_between'   => 'Informe o WhatsApp com DDD.',
            'foto.image'                => 'Envie uma imagem (JPG, PNG ou WebP).',
            'foto.mimes'                => 'Envie uma imagem (JPG, PNG ou WebP).',
            'foto.max'                  => 'A foto pode ter no máximo 5 MB.',
            'foto.uploaded'             => 'Não foi possível enviar a foto. Tente uma imagem menor (até 5 MB).',
        ]);
    }
}
