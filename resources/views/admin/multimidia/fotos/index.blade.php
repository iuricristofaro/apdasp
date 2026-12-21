@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Galeria de fotos</h3>
        <a href="{{ route('admin.multimidia.fotos.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Cadastrar fotos
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4">
            <select name="categoria" class="form-select" onchange="this.form.submit()">
                <option value="">Todas as categorias</option>
                @foreach (\App\Models\FotoGaleria::CATEGORIAS as $cat)
                    <option value="{{ $cat }}" @selected(request('categoria') === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:80px">Ordem</th>
                        <th style="width:110px">Foto</th>
                        <th>Legenda</th>
                        <th style="width:140px">Categoria</th>
                        <th style="width:110px">Status</th>
                        <th class="text-end" style="width:120px">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($fotos as $foto)
                        <tr>
                            <td>{{ $foto->ordem }}</td>
                            <td>
                                <a href="{{ $foto->imagem_url }}" target="_blank">
                                    <img src="{{ $foto->miniatura_url }}" alt="" class="rounded"
                                         style="width:90px;height:64px;object-fit:cover" loading="lazy">
                                </a>
                            </td>
                            <td>{{ $foto->legenda ?: '—' }}</td>
                            <td><span class="badge text-bg-primary">{{ $foto->categoria }}</span></td>
                            <td>
                                @if ($foto->ativo)
                                    <span class="badge text-bg-success">Visível</span>
                                @else
                                    <span class="badge text-bg-secondary">Oculta</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.multimidia.fotos.edit', $foto) }}"
                                   class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.multimidia.fotos.destroy', $foto) }}" method="POST"
                                      class="d-inline" onsubmit="return confirm('Apagar esta foto?')">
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
                            <td colspan="6" class="text-center text-muted py-4">Nenhuma foto cadastrada.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($fotos->hasPages())
            <div class="card-footer">{{ $fotos->links() }}</div>
        @endif
    </div>
</div>
@endsection
