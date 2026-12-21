@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Calendário de eventos</h3>
        <a href="{{ route('admin.calendario-eventos.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Novo evento
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-3">
            <select name="periodo" class="form-select" onchange="this.form.submit()">
                <option value="proximos" @selected($periodo === 'proximos')>Próximos</option>
                <option value="passados" @selected($periodo === 'passados')>Já realizados</option>
                <option value="todos" @selected($periodo === 'todos')>Todos</option>
            </select>
        </div>
        <div class="col-md-3">
            <select name="categoria" class="form-select" onchange="this.form.submit()">
                <option value="">Todas as categorias</option>
                @foreach (\App\Models\EventoCalendario::CATEGORIAS as $valor => $rotulo)
                    <option value="{{ $valor }}" @selected($categoria === $valor)>{{ $rotulo }}</option>
                @endforeach
            </select>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:130px">Data</th>
                        <th>Evento</th>
                        <th style="width:150px">Categoria</th>
                        <th>Horário e local</th>
                        <th style="width:90px">No site</th>
                        <th class="text-end" style="width:110px">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($eventos as $evento)
                        <tr>
                            <td>{{ $evento->periodo }}/{{ $evento->data_inicio->format('Y') }}</td>
                            <td class="fw-semibold">{{ $evento->titulo }}</td>
                            <td><span class="badge text-bg-primary">{{ $evento->categoria_rotulo }}</span></td>
                            <td>{{ $evento->detalhe }}</td>
                            <td>
                                @if ($evento->ativo)
                                    <span class="badge text-bg-success">Visível</span>
                                @else
                                    <span class="badge text-bg-secondary">Oculto</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.calendario-eventos.edit', $evento) }}"
                                   class="btn btn-sm btn-outline-primary" title="Editar"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('admin.calendario-eventos.destroy', $evento) }}" method="POST"
                                      class="d-inline" onsubmit="return confirm('Apagar este evento?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Apagar"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Nenhum evento encontrado.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($eventos->hasPages())
            <div class="card-footer">{{ $eventos->links() }}</div>
        @endif
    </div>
</div>
@endsection
