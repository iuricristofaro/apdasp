@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Atletas</h3>
        <a href="{{ route('admin.esporte.atletas.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Novo atleta
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="text" name="busca" class="form-control" placeholder="Buscar por nome" value="{{ request('busca') }}">
        </div>
        <div class="col-md-3">
            <select name="modalidade" class="form-select" onchange="this.form.submit()">
                <option value="">Todas as modalidades</option>
                @foreach ($modalidades as $modalidade)
                    <option value="{{ $modalidade->id }}" @selected((string) request('modalidade') === (string) $modalidade->id)>
                        {{ $modalidade->nome }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <button class="btn btn-outline-secondary">Filtrar</button>
            <a href="{{ route('admin.esporte.atletas.index') }}" class="btn btn-link">Limpar</a>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:60px">Foto</th>
                        <th>Nome</th>
                        <th style="width:200px">Modalidade</th>
                        <th style="width:80px">Ordem</th>
                        <th style="width:90px">No site</th>
                        <th class="text-end" style="width:110px">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($atletas as $atleta)
                        <tr>
                            <td>
                                @if ($atleta->mini_url)
                                    <img src="{{ $atleta->mini_url }}" alt="" loading="lazy"
                                         style="width:40px;height:40px;object-fit:cover;border-radius:50%">
                                @else
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle text-bg-primary"
                                          style="width:40px;height:40px">{{ $atleta->inicial }}</span>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $atleta->nome }}</td>
                            <td>{{ $atleta->modalidade?->nome ?? '—' }}</td>
                            <td>{{ $atleta->ordem }}</td>
                            <td>
                                @if ($atleta->ativo)
                                    <span class="badge text-bg-success">Visível</span>
                                @else
                                    <span class="badge text-bg-secondary">Oculto</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.esporte.atletas.edit', $atleta) }}"
                                   class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.esporte.atletas.destroy', $atleta) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Remover {{ e($atleta->nome) }}?')">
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
                            <td colspan="6" class="text-center text-muted py-4">Nenhum atleta cadastrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($atletas->hasPages())
            <div class="card-footer">{{ $atletas->links() }}</div>
        @endif
    </div>
</div>
@endsection
