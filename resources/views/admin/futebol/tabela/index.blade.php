@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Tabela de classificação</h3>
        <a href="{{ route('admin.futebol.tabela.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Novo campeonato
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
                        <th>Campeonato</th>
                        <th style="width:110px">Temporada</th>
                        <th style="width:90px">Times</th>
                        <th style="width:130px">No site</th>
                        <th style="width:160px">Atualizado em</th>
                        <th class="text-end" style="width:120px">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($campeonatos as $campeonato)
                        <tr>
                            <td class="fw-semibold">{{ $campeonato->nome }}</td>
                            <td>{{ $campeonato->temporada }}</td>
                            <td>{{ $campeonato->times_count }}</td>
                            <td>
                                @if ($campeonato->ativo)
                                    <span class="badge text-bg-success">Mostrando</span>
                                @else
                                    <span class="badge text-bg-secondary">Oculto</span>
                                @endif
                            </td>
                            <td>{{ $campeonato->updated_at->format('d/m/Y H:i') }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.futebol.tabela.edit', $campeonato) }}"
                                   class="btn btn-sm btn-outline-primary" title="Editar tabela">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.futebol.tabela.destroy', $campeonato) }}" method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Apagar este campeonato e os {{ $campeonato->times_count }} time(s) da tabela?')">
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
    </div>
    <p class="text-muted small mt-2">Só um campeonato aparece no site por vez: ao marcar "Mostrar no site" em um, os outros ficam ocultos.</p>
</div>
@endsection
