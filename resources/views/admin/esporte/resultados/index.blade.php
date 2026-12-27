@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Resultados</h3>
        <a href="{{ route('admin.esporte.resultados.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Novo resultado
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-5">
            <input type="text" name="busca" class="form-control" placeholder="Buscar por competição ou time" value="{{ request('busca') }}">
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
            <a href="{{ route('admin.esporte.resultados.index') }}" class="btn btn-link">Limpar</a>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:100px">Data</th>
                        <th>Competição</th>
                        <th>Mandante</th>
                        <th class="text-center" style="width:90px">Placar</th>
                        <th>Visitante</th>
                        <th style="width:100px">Resultado</th>
                        <th style="width:90px">No site</th>
                        <th class="text-end" style="width:110px">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($resultados as $r)
                        <tr>
                            <td>{{ $r->data->format('d/m/Y') }}</td>
                            <td>
                                {{ $r->competicao }}
                                @if ($r->modalidade) <div class="text-muted small">{{ $r->modalidade->nome }}</div> @endif
                            </td>
                            <td>{{ $r->mandante }}</td>
                            <td class="text-center fw-bold">{{ $r->placar }}</td>
                            <td>{{ $r->visitante }}</td>
                            <td>
                                @if ($r->resultado === 'Vitória')
                                    <span class="badge text-bg-success">Vitória</span>
                                @elseif ($r->resultado === 'Derrota')
                                    <span class="badge text-bg-danger">Derrota</span>
                                @elseif ($r->resultado === 'Empate')
                                    <span class="badge text-bg-secondary">Empate</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                @if ($r->ativo)
                                    <span class="badge text-bg-success">Visível</span>
                                @else
                                    <span class="badge text-bg-secondary">Oculto</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.esporte.resultados.edit', $r) }}"
                                   class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.esporte.resultados.destroy', $r) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Apagar este resultado?')">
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
                            <td colspan="8" class="text-center text-muted py-4">Nenhum resultado cadastrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($resultados->hasPages())
            <div class="card-footer">{{ $resultados->links() }}</div>
        @endif
    </div>
</div>
@endsection
