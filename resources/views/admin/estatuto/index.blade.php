@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Estatuto</h3>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.estatuto.pdf') }}" class="btn btn-outline-primary">
                <i class="bi bi-file-earmark-pdf"></i> PDF do estatuto
            </a>
            <a href="{{ route('admin.estatuto.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Cadastrar capítulo
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="alert alert-light border d-flex justify-content-between align-items-center">
        @if ($documento)
            <span><i class="bi bi-check-circle text-success"></i>
                PDF publicado: <strong>{{ $documento->nome_original }}</strong></span>
            <a href="{{ $documento->url }}" target="_blank" class="btn btn-sm btn-outline-secondary">Abrir</a>
        @else
            <span><i class="bi bi-exclamation-circle text-warning"></i>
                Nenhum PDF enviado. O botão "Baixar estatuto" não aparece no site.</span>
        @endif
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:80px">Ordem</th>
                        <th>Título</th>
                        <th>Texto</th>
                        <th style="width:110px">Status</th>
                        <th style="width:150px">Atualização</th>
                        <th class="text-end" style="width:120px">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($capitulos as $capitulo)
                        <tr>
                            <td>{{ $capitulo->ordem }}</td>
                            <td class="fw-semibold">{{ $capitulo->titulo }}</td>
                            <td>{{ \Illuminate\Support\Str::limit(strip_tags($capitulo->texto), 80) }}</td>
                            <td>
                                @if ($capitulo->ativo)
                                    <span class="badge text-bg-success">Visível</span>
                                @else
                                    <span class="badge text-bg-secondary">Oculto</span>
                                @endif
                            </td>
                            <td>{{ $capitulo->updated_at->format('d/m/Y H:i') }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.estatuto.edit', $capitulo) }}"
                                   class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.estatuto.destroy', $capitulo) }}" method="POST"
                                      class="d-inline" onsubmit="return confirm('Apagar este capítulo?')">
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
                            <td colspan="6" class="text-center text-muted py-4">Nenhum capítulo cadastrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($capitulos->hasPages())
            <div class="card-footer">{{ $capitulos->links() }}</div>
        @endif
    </div>
</div>
@endsection