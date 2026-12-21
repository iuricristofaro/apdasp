@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Transparência</h3>
        <a href="{{ route('admin.transparencia.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Cadastrar
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-5">
            <input type="text" name="busca" class="form-control" placeholder="Buscar por título"
                   value="{{ request('busca') }}">
        </div>
        <div class="col-md-3">
            <select name="ano" class="form-select">
                <option value="">Todos os anos</option>
                @foreach ($anos as $ano)
                    <option value="{{ $ano }}" @selected(request('ano') == $ano)>{{ $ano }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <button class="btn btn-outline-secondary">Filtrar</button>
            <a href="{{ route('admin.transparencia.index') }}" class="btn btn-link">Limpar</a>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Documento</th>
                        <th style="width:90px">Ano</th>
                        <th>Arquivo</th>
                        <th style="width:110px">Status</th>
                        <th style="width:150px">Atualização</th>
                        <th class="text-end" style="width:150px">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($documentos as $documento)
                        <tr>
                            <td class="fw-semibold">{{ $documento->titulo }}</td>
                            <td>{{ $documento->ano }}</td>
                            <td>
                                <a href="{{ $documento->url }}" target="_blank">
                                    <i class="bi bi-file-earmark-pdf text-danger"></i>
                                    {{ \Illuminate\Support\Str::limit($documento->nome_original, 35) }}
                                </a>
                            </td>
                            <td>
                                @if ($documento->ativo)
                                    <span class="badge text-bg-success">Visível</span>
                                @else
                                    <span class="badge text-bg-secondary">Oculto</span>
                                @endif
                            </td>
                            <td>{{ $documento->updated_at->format('d/m/Y H:i') }}</td>
                            <td class="text-end">
                                <a href="{{ $documento->url }}" target="_blank"
                                   class="btn btn-sm btn-outline-secondary" title="Ver PDF">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.transparencia.edit', $documento) }}"
                                   class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.transparencia.destroy', $documento) }}" method="POST"
                                      class="d-inline" onsubmit="return confirm('Apagar este documento e o PDF?')">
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
                            <td colspan="6" class="text-center text-muted py-4">Nenhum documento cadastrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($documentos->hasPages())
            <div class="card-footer">{{ $documentos->links() }}</div>
        @endif
    </div>
</div>
@endsection