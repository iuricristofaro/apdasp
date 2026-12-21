@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Carteirinha de associado</h3>
        <a href="{{ route('admin.servicos.carteirinha.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Cadastrar pedido
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="text" name="busca" class="form-control" placeholder="Buscar por nome, e-mail ou matrícula"
                   value="{{ request('busca') }}">
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select" onchange="this.form.submit()">
                <option value="">Todos os status</option>
                @foreach (\App\Models\PedidoCarteirinha::STATUS as $chave => $rotulo)
                    <option value="{{ $chave }}" @selected(request('status') === $chave)>{{ $rotulo }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="tipo" class="form-select" onchange="this.form.submit()">
                <option value="">Todos os tipos</option>
                @foreach (\App\Models\PedidoCarteirinha::TIPOS as $tipo)
                    <option value="{{ $tipo }}" @selected(request('tipo') === $tipo)>{{ $tipo }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <button class="btn btn-outline-secondary">Filtrar</button>
            <a href="{{ route('admin.servicos.carteirinha.index') }}" class="btn btn-link">Limpar</a>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:60px">Foto</th>
                        <th style="width:130px">Recebido em</th>
                        <th>Nome</th>
                        <th style="width:120px">Tipo</th>
                        <th style="width:110px">Matrícula</th>
                        <th style="width:90px">Contato</th>
                        <th style="width:130px">Status</th>
                        <th class="text-end" style="width:150px">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pedidos as $pedido)
                        <tr>
                            <td>
                                @if ($pedido->foto)
                                    <img src="{{ route('admin.servicos.carteirinha.foto', $pedido) }}" alt="Foto de {{ $pedido->nome }}"
                                         loading="lazy" style="width:36px;height:48px;object-fit:cover;border-radius:3px">
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>{{ $pedido->created_at->format('d/m/Y H:i') }}</td>
                            <td class="fw-semibold">{{ $pedido->nome }}</td>
                            <td>{{ $pedido->tipo }}</td>
                            <td>{{ $pedido->matricula ?: '—' }}</td>
                            <td>
                                @if ($pedido->whatsapp_link)
                                    <a href="{{ $pedido->whatsapp_link }}" target="_blank" rel="noopener"
                                       class="btn btn-sm btn-success" title="WhatsApp: {{ $pedido->whatsapp_formatado }}">
                                        <i class="bi bi-whatsapp"></i>
                                    </a>
                                @endif
                                @if ($pedido->email)
                                    <a href="mailto:{{ $pedido->email }}" class="btn btn-sm btn-outline-secondary"
                                       title="{{ $pedido->email }}">
                                        <i class="bi bi-envelope"></i>
                                    </a>
                                @endif
                            </td>
                            <td><span class="badge {{ $pedido->status_cor }}">{{ $pedido->status_rotulo }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('admin.servicos.carteirinha.imprimir', $pedido) }}" target="_blank"
                                   class="btn btn-sm btn-outline-secondary" title="Ver e imprimir carteirinha">
                                    <i class="bi bi-person-vcard"></i>
                                </a>
                                <a href="{{ route('admin.servicos.carteirinha.edit', $pedido) }}"
                                   class="btn btn-sm btn-outline-primary" title="Abrir e atender">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.servicos.carteirinha.destroy', $pedido) }}" method="POST"
                                      class="d-inline" onsubmit="return confirm('Apagar este pedido e a foto?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Apagar">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Nenhum pedido encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($pedidos->hasPages())
            <div class="card-footer">{{ $pedidos->links() }}</div>
        @endif
    </div>
</div>
@endsection
