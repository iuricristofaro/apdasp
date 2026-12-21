@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Ações sociais</h3>
        <a href="{{ route('admin.social.acoes.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Cadastrar
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:80px">Ordem</th>
                        <th>Ação</th>
                        <th>Descrição</th>
                        <th style="width:110px">Status</th>
                        <th style="width:150px">Atualização</th>
                        <th class="text-end" style="width:120px">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($acoes as $acao)
                        <tr>
                            <td>{{ $acao->ordem }}</td>
                            <td class="fw-semibold">{{ $acao->titulo }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($acao->descricao, 80) }}</td>
                            <td>
                                @if ($acao->ativo)
                                    <span class="badge text-bg-success">Visível</span>
                                @else
                                    <span class="badge text-bg-secondary">Oculto</span>
                                @endif
                            </td>
                            <td>{{ $acao->updated_at->format('d/m/Y H:i') }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.social.acoes.edit', $acao) }}"
                                   class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.social.acoes.destroy', $acao) }}" method="POST"
                                      class="d-inline" onsubmit="return confirm('Apagar esta ação?')">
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
                            <td colspan="6" class="text-center text-muted py-4">Nenhuma ação cadastrada.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($acoes->hasPages())
            <div class="card-footer">{{ $acoes->links() }}</div>
        @endif
    </div>
</div>
@endsection