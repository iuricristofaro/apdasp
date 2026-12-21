@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h3 class="mb-0">Fotos e vídeos do futebol</h3>
        <div>
            <a href="{{ route('admin.futebol.midias.create', ['tipo' => 'foto']) }}" class="btn btn-primary">
                <i class="bi bi-image"></i> Nova foto
            </a>
            <a href="{{ route('admin.futebol.midias.create', ['tipo' => 'video']) }}" class="btn btn-outline-primary">
                <i class="bi bi-play-btn"></i> Novo vídeo
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <ul class="nav nav-pills mb-3">
        <li class="nav-item"><a class="nav-link {{ ! $tipo ? 'active' : '' }}" href="{{ route('admin.futebol.midias.index') }}">Todos</a></li>
        <li class="nav-item"><a class="nav-link {{ $tipo === 'foto' ? 'active' : '' }}" href="{{ route('admin.futebol.midias.index', ['tipo' => 'foto']) }}">Fotos</a></li>
        <li class="nav-item"><a class="nav-link {{ $tipo === 'video' ? 'active' : '' }}" href="{{ route('admin.futebol.midias.index', ['tipo' => 'video']) }}">Vídeos</a></li>
    </ul>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:90px">Imagem</th>
                        <th style="width:90px">Tipo</th>
                        <th>Legenda / título</th>
                        <th style="width:70px">Ordem</th>
                        <th style="width:90px">No site</th>
                        <th class="text-end" style="width:110px">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($midias as $midia)
                        <tr>
                            <td>
                                @if ($midia->capa_url)
                                    <img src="{{ $midia->capa_url }}" alt="" class="rounded"
                                         style="width:72px;height:50px;object-fit:cover">
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $midia->tipo === 'video' ? 'text-bg-warning' : 'text-bg-info' }}">
                                    {{ \App\Models\FutebolMidia::TIPOS[$midia->tipo] ?? $midia->tipo }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $midia->titulo }}</div>
                                @if ($midia->descricao)
                                    <div class="small text-muted">{{ $midia->descricao }}</div>
                                @endif
                            </td>
                            <td>{{ $midia->ordem }}</td>
                            <td>
                                @if ($midia->ativo)
                                    <span class="badge text-bg-success">Visível</span>
                                @else
                                    <span class="badge text-bg-secondary">Oculto</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.futebol.midias.edit', $midia) }}"
                                   class="btn btn-sm btn-outline-primary" title="Editar"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('admin.futebol.midias.destroy', $midia) }}" method="POST"
                                      class="d-inline" onsubmit="return confirm('Apagar este item?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Apagar"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Nada cadastrado ainda.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($midias->hasPages())
            <div class="card-footer">{{ $midias->links() }}</div>
        @endif
    </div>
</div>
@endsection
