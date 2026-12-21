@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Nossa história</h3>
        <a href="{{ route('admin.historia.create') }}" class="btn btn-primary">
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
                        <th style="width:140px">Ano</th>
                        <th>Texto</th>
                        <th style="width:110px">Status</th>
                        <th style="width:150px">Atualização</th>
                        <th class="text-end" style="width:120px">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($marcos as $marco)
                        <tr>
                            <td>{{ $marco->ordem }}</td>
                            <td class="fw-semibold">{{ $marco->ano }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($marco->texto, 90) }}</td>
                            <td>
                                @if ($marco->ativo)
                                    <span class="badge text-bg-success">Visível</span>
                                @else
                                    <span class="badge text-bg-secondary">Oculto</span>
                                @endif
                            </td>
                            <td>{{ $marco->updated_at->format('d/m/Y H:i') }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.historia.edit', $marco) }}"
                                   class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.historia.destroy', $marco) }}" method="POST"
                                      class="d-inline" onsubmit="return confirm('Apagar este marco?')">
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
                            <td colspan="6" class="text-center text-muted py-4">Nenhum marco cadastrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($marcos->hasPages())
            <div class="card-footer">{{ $marcos->links() }}</div>
        @endif
    </div>
</div>
@endsection