@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Vídeos em Libras</h3>
        <a href="{{ route('admin.multimidia.videos.create') }}" class="btn btn-primary">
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
                        <th style="width:80px">Ordem</th>
                        <th style="width:130px">Vídeo</th>
                        <th>Título</th>
                        <th>Link</th>
                        <th style="width:110px">Status</th>
                        <th class="text-end" style="width:120px">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($videos as $video)
                        <tr>
                            <td>{{ $video->ordem }}</td>
                            <td>
                                <img src="{{ $video->miniatura }}" alt="" class="rounded"
                                     style="width:110px;height:62px;object-fit:cover">
                            </td>
                            <td class="fw-semibold">
                                {{ $video->titulo }}
                                @if ($video->descricao)
                                    <div class="small text-muted fw-normal">{{ $video->descricao }}</div>
                                @endif
                            </td>
                            <td>
                                <a href="{{ $video->url }}" target="_blank" rel="noopener">
                                    <i class="bi bi-youtube text-danger"></i> Abrir
                                </a>
                            </td>
                            <td>
                                @if ($video->ativo)
                                    <span class="badge text-bg-success">Visível</span>
                                @else
                                    <span class="badge text-bg-secondary">Oculto</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.multimidia.videos.edit', $video) }}"
                                   class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.multimidia.videos.destroy', $video) }}" method="POST"
                                      class="d-inline" onsubmit="return confirm('Apagar este vídeo?')">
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
                            <td colspan="6" class="text-center text-muted py-4">Nenhum vídeo cadastrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($videos->hasPages())
            <div class="card-footer">{{ $videos->links() }}</div>
        @endif
    </div>
</div>
@endsection