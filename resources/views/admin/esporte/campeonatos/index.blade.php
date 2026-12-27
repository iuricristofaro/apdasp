@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Campeonatos</h3>
        <a href="{{ route('admin.esporte.campeonatos.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Novo campeonato
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="text" name="busca" class="form-control" placeholder="Buscar pelo título" value="{{ request('busca') }}">
        </div>
        <div class="col-md-3">
            <select name="modalidade" class="form-select">
                <option value="">Todas as modalidades</option>
                @foreach ($modalidades as $modalidade)
                    <option value="{{ $modalidade->id }}" @selected((string) request('modalidade') === (string) $modalidade->id)>
                        {{ $modalidade->nome }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="periodo" class="form-select">
                <option value="">Qualquer data</option>
                <option value="proximos" @selected(request('periodo') === 'proximos')>Próximos</option>
                <option value="realizados" @selected(request('periodo') === 'realizados')>Já realizados</option>
            </select>
        </div>
        <div class="col-md-2 d-grid">
            <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-funnel"></i> Filtrar</button>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:130px">Data</th>
                        <th>Campeonato</th>
                        <th style="width:160px">Modalidade</th>
                        <th>Local</th>
                        <th style="width:90px">No site</th>
                        <th class="text-end" style="width:110px">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($campeonatos as $c)
                        <tr>
                            <td>
                                {{ $c->data->format('d/m/Y') }}
                                @if ($c->hora) <div class="text-muted small">{{ $c->hora }}</div> @endif
                            </td>
                            <td class="fw-semibold">
                                {{ $c->titulo }}
                                @if ($c->passou) <span class="badge text-bg-light border ms-1">realizado</span> @endif
                            </td>
                            <td>{{ $c->modalidade?->nome ?? '—' }}</td>
                            <td>{{ $c->local ?: '—' }}</td>
                            <td>
                                @if ($c->ativo)
                                    <span class="badge text-bg-success">Visível</span>
                                @else
                                    <span class="badge text-bg-secondary">Oculto</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.esporte.campeonatos.edit', $c) }}"
                                   class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.esporte.campeonatos.destroy', $c) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Apagar este campeonato?')">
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
                            <td colspan="6" class="text-center text-muted py-4">Nenhum campeonato cadastrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($campeonatos->hasPages())
            <div class="card-footer">{{ $campeonatos->links() }}</div>
        @endif
    </div>
</div>
@endsection
