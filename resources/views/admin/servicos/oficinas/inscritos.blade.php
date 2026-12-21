@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="mb-0">Inscritos: {{ $oficina->titulo }}</h3>
            <small class="text-muted">
                {{ $oficina->inscricoes_count }} inscrito(s)
                @if ($oficina->vagas !== null) de {{ $oficina->vagas }} vaga(s) @endif
            </small>
        </div>
        <a href="{{ route('admin.servicos.oficinas.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:140px">Inscrito em</th>
                        <th>Nome</th>
                        <th>Contato</th>
                        <th>Mensagem</th>
                        <th class="text-end" style="width:80px">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($inscritos as $inscrito)
                        <tr>
                            <td>{{ $inscrito->created_at->format('d/m/Y H:i') }}</td>
                            <td class="fw-semibold">{{ $inscrito->nome }}</td>
                            <td>
                                @if ($inscrito->whatsapp_link)
                                    <a href="{{ $inscrito->whatsapp_link }}" target="_blank" rel="noopener"
                                       class="btn btn-sm btn-success" title="WhatsApp">
                                        <i class="bi bi-whatsapp"></i> {{ $inscrito->whatsapp_formatado }}
                                    </a>
                                @endif
                                @if ($inscrito->email)
                                    <a href="mailto:{{ $inscrito->email }}" class="btn btn-sm btn-outline-secondary"
                                       title="{{ $inscrito->email }}">
                                        <i class="bi bi-envelope"></i> {{ $inscrito->email }}
                                    </a>
                                @endif
                            </td>
                            <td>{{ $inscrito->mensagem ?: '—' }}</td>
                            <td class="text-end">
                                <form action="{{ route('admin.servicos.oficinas.inscritos.destroy', $inscrito) }}"
                                      method="POST" onsubmit="return confirm('Remover esta inscrição?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Remover">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Ninguém se inscreveu ainda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
