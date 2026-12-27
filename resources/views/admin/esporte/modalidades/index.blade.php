@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Modalidades</h3>
        <a href="{{ route('admin.esporte.modalidades.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Nova modalidade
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
                        <th style="width:70px">Ordem</th>
                        <th>Modalidade</th>
                        <th>Treinos</th>
                        <th style="width:90px">No site</th>
                        <th class="text-end" style="width:130px">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($modalidades as $modalidade)
                        <tr>
                            <td>{{ $modalidade->ordem }}</td>
                            <td>
                                <div class="fw-semibold">{{ $modalidade->nome }}</div>
                                @if ($modalidade->descricao)
                                    <div class="text-muted small">{{ \Illuminate\Support\Str::limit($modalidade->descricao, 80) }}</div>
                                @endif
                            </td>
                            <td>{{ $modalidade->treinos !== '' ? str_replace('Treinos: ', '', $modalidade->treinos) : '—' }}</td>
                            <td>
                                @if ($modalidade->ativo)
                                    <span class="badge text-bg-success">Visível</span>
                                @else
                                    <span class="badge text-bg-secondary">Oculto</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.esporte.modalidades.edit', $modalidade) }}"
                                   class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.esporte.modalidades.destroy', $modalidade) }}" method="POST"
                                      class="d-inline" onsubmit="return confirm('Apagar a modalidade {{ e($modalidade->nome) }}?')">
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
                            <td colspan="5" class="text-center text-muted py-4">Nenhuma modalidade cadastrada.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
