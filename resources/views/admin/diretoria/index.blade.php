@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Diretoria</h3>
        <a href="{{ route('admin.diretoria.create') }}" class="btn btn-primary">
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
                        <th style="width:70px">Ordem</th>
                        <th style="width:70px">Foto</th>
                        <th>Nome</th>
                        <th>Cargo</th>
                        <th>Mandato</th>
                        <th>Status</th>
                        <th class="text-end" style="width:120px">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($membros as $membro)
                        <tr>
                            <td>{{ $membro->ordem }}</td>
                            <td>
                                @if ($membro->foto_url)
                                    <img src="{{ $membro->foto_url }}" alt="{{ $membro->nome }}"
                                         class="rounded-circle" style="width:40px;height:40px;object-fit:cover">
                                @else
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle text-bg-primary fw-bold"
                                          style="width:40px;height:40px">{{ $membro->inicial }}</span>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $membro->nome }}</td>
                            <td>{{ $membro->cargo }}</td>
                            <td>{{ $membro->mandato }}</td>
                            <td>
                                @if ($membro->ativo)
                                    <span class="badge text-bg-success">Visível</span>
                                @else
                                    <span class="badge text-bg-secondary">Oculto</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.diretoria.edit', $membro) }}"
                                   class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.diretoria.destroy', $membro) }}" method="POST"
                                      class="d-inline" onsubmit="return confirm('Apagar este membro?')">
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
                            <td colspan="7" class="text-center text-muted py-4">Nenhum membro cadastrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($membros->hasPages())
            <div class="card-footer">{{ $membros->links() }}</div>
        @endif
    </div>
</div>
@endsection