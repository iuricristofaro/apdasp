@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h3 class="mb-0">Fale conosco
            @if ($novas > 0) <span class="badge text-bg-warning align-middle">{{ $novas }} nova(s)</span> @endif
        </h3>
        <div>
            <a href="{{ route('admin.contato.dados.edit') }}" class="btn btn-outline-secondary">
                <i class="bi bi-geo-alt"></i> Dados da página
            </a>
            <a href="{{ route('admin.contato.mensagens.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Registrar contato
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-3">
            <select name="status" class="form-select" onchange="this.form.submit()">
                <option value="">Todos os status</option>
                @foreach (\App\Models\MensagemContato::STATUS as $valor => $rotulo)
                    <option value="{{ $valor }}" @selected($status === $valor)>{{ $rotulo }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="assunto" class="form-select" onchange="this.form.submit()">
                <option value="">Todos os assuntos</option>
                @foreach (\App\Models\MensagemContato::ASSUNTOS as $a)
                    <option value="{{ $a }}" @selected($assunto === $a)>{{ $a }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <input type="search" name="busca" value="{{ $busca }}" class="form-control" placeholder="Buscar por nome, e-mail ou texto">
        </div>
        <div class="col-md-2"><button class="btn btn-outline-primary w-100">Filtrar</button></div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:140px">Recebida em</th>
                        <th>Nome</th>
                        <th style="width:150px">Assunto</th>
                        <th>Mensagem</th>
                        <th style="width:110px">Status</th>
                        <th class="text-end" style="width:170px">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($mensagens as $m)
                        <tr @class(['table-warning' => $m->status === 'nova'])>
                            <td>{{ $m->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="fw-semibold">{{ $m->nome }}</div>
                                <div class="small text-muted">{{ $m->email ?: $m->whatsapp_formatado }}</div>
                            </td>
                            <td>{{ $m->assunto }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($m->mensagem, 90) }}</td>
                            <td><span class="badge {{ $m->status_cor }}">{{ $m->status_rotulo }}</span></td>
                            <td class="text-end">
                                @if ($m->whatsapp_link)
                                    <a href="{{ $m->whatsapp_link }}" target="_blank" rel="noopener"
                                       class="btn btn-sm btn-success" title="WhatsApp: {{ $m->whatsapp_formatado }}"><i class="bi bi-whatsapp"></i></a>
                                @endif
                                @if ($m->email)
                                    <a href="mailto:{{ $m->email }}?subject={{ rawurlencode('APDASP: ' . $m->assunto) }}"
                                       class="btn btn-sm btn-outline-secondary" title="Responder por e-mail"><i class="bi bi-envelope"></i></a>
                                @endif
                                <a href="{{ route('admin.contato.mensagens.edit', $m) }}"
                                   class="btn btn-sm btn-outline-primary" title="Abrir"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('admin.contato.mensagens.destroy', $m) }}" method="POST"
                                      class="d-inline" onsubmit="return confirm('Apagar esta mensagem?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Apagar"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Nenhuma mensagem.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($mensagens->hasPages())
            <div class="card-footer">{{ $mensagens->links() }}</div>
        @endif
    </div>
</div>
@endsection
