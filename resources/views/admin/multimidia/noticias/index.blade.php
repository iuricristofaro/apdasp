@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Notícias</h3>
        <a href="{{ route('admin.multimidia.noticias.create') }}" class="btn btn-primary">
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
        <div class="col-md-4">
            <button class="btn btn-outline-secondary">Buscar</button>
            <a href="{{ route('admin.multimidia.noticias.index') }}" class="btn btn-link">Limpar</a>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:110px">Capa</th>
                        <th>Título</th>
                        <th style="width:120px">Publicação</th>
                        <th style="width:130px">Status</th>
                        <th class="text-end" style="width:150px">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($noticias as $noticia)
                        <tr>
                            <td>
                                @if ($noticia->capa_mini_url)
                                    <img src="{{ $noticia->capa_mini_url }}" alt="" class="rounded"
                                         style="width:90px;height:56px;object-fit:cover" loading="lazy">
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="fw-semibold">
                                {{ $noticia->titulo }}
                                @if ($noticia->resumo)
                                    <div class="small text-muted fw-normal">{{ \Illuminate\Support\Str::limit($noticia->resumo, 90) }}</div>
                                @endif
                            </td>
                            <td>{{ $noticia->data_publicacao->format('d/m/Y') }}</td>
                            <td>
                                @if (! $noticia->ativo)
                                    <span class="badge text-bg-secondary">Oculta</span>
                                @elseif ($noticia->data_publicacao->isFuture())
                                    <span class="badge text-bg-warning">Agendada</span>
                                @else
                                    <span class="badge text-bg-success">Publicada</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if ($noticia->publicada)
                                    <a href="{{ route('noticias.show', $noticia->slug) }}" target="_blank"
                                       class="btn btn-sm btn-outline-secondary" title="Ver no site">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                @endif
                                <a href="{{ route('admin.multimidia.noticias.edit', $noticia) }}"
                                   class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.multimidia.noticias.destroy', $noticia) }}" method="POST"
                                      class="d-inline" onsubmit="return confirm('Apagar esta notícia?')">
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
                            <td colspan="5" class="text-center text-muted py-4">Nenhuma notícia cadastrada.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($noticias->hasPages())
            <div class="card-footer">{{ $noticias->links() }}</div>
        @endif
    </div>
</div>
@endsection
