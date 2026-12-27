@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Cultura e lazer</h3>
        <a href="{{ route('admin.social.cultura.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Nova atividade
        </a>
    </div>

    <x-alert :message='session("msg")' :status='session("status")' />

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="text" name="busca" value="{{ request('busca') }}" class="form-control" placeholder="Buscar pelo título">
        </div>
        <div class="col-md-3">
            <select name="categoria" class="form-select">
                <option value="">Todas as categorias</option>
                @foreach (\App\Models\CulturaAtividade::CATEGORIAS as $valor => $nome)
                    <option value="{{ $valor }}" @selected(request('categoria') === $valor)>{{ $nome }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="periodo" class="form-select">
                <option value="">Qualquer data</option>
                <option value="proximas" @selected(request('periodo') === 'proximas')>Próximas</option>
                <option value="passadas" @selected(request('periodo') === 'passadas')>Já realizadas</option>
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
                        <th>Atividade</th>
                        <th style="width:130px">Categoria</th>
                        <th>Local</th>
                        <th style="width:90px">No site</th>
                        <th class="text-end" style="width:130px">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($atividades as $a)
                        <tr>
                            <td>
                                {{ $a->data->format('d/m/Y') }}
                                @if ($a->hora) <div class="text-muted small">{{ $a->hora }}</div> @endif
                            </td>
                            <td class="fw-semibold">
                                {{ $a->titulo }}
                                @if ($a->passou) <span class="badge text-bg-light border ms-1">realizada</span> @endif
                            </td>
                            <td><span class="badge text-bg-info">{{ $a->categoria_nome }}</span></td>
                            <td>{{ $a->local ?: '—' }}</td>
                            <td>
                                @if ($a->ativo)
                                    <span class="badge text-bg-success">Visível</span>
                                @else
                                    <span class="badge text-bg-secondary">Oculto</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.social.cultura.edit', $a) }}" class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.social.cultura.destroy', $a) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Apagar esta atividade?')">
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
                            <td colspan="6" class="text-center text-muted py-4">Nenhuma atividade cadastrada.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($atividades->hasPages())
            <div class="card-footer">{{ $atividades->links() }}</div>
        @endif
    </div>
</div>
@endsection
