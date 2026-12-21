@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Categorias do futebol</h3>
        <a href="{{ route('admin.futebol.categorias.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Nova categoria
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
                        <th style="width:220px">Categoria</th>
                        <th>Descrição</th>
                        <th>Treinos</th>
                        <th style="width:90px">No site</th>
                        <th class="text-end" style="width:110px">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categorias as $categoria)
                        <tr>
                            <td>{{ $categoria->ordem }}</td>
                            <td class="fw-semibold">{{ $categoria->nome }}</td>
                            <td>{{ $categoria->descricao ?: '—' }}</td>
                            <td>{{ $categoria->treinos ?: '—' }}</td>
                            <td>
                                @if ($categoria->ativo)
                                    <span class="badge text-bg-success">Visível</span>
                                @else
                                    <span class="badge text-bg-secondary">Oculta</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.futebol.categorias.edit', $categoria) }}"
                                   class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.futebol.categorias.destroy', $categoria) }}" method="POST"
                                      class="d-inline" onsubmit="return confirm('Apagar esta categoria?')">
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
                            <td colspan="6" class="text-center text-muted py-4">Nenhuma categoria cadastrada.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
