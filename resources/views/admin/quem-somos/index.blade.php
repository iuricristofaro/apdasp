@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Quem somos</h3>
        <a href="{{ route('admin.quemsomos.create') }}" class="btn btn-primary">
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
                        <th>#</th>
                        <th>Título</th>
                        <th>Subtítulo</th>
                        <th>Status</th>
                        <th>Atualização</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($paginas as $pagina)
                        <tr>
                            <td>{{ $pagina->id }}</td>
                            <td>{{ $pagina->titulo }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($pagina->subtitulo, 60) }}</td>
                            <td>
                                @if ($pagina->ativo)
                                    <span class="badge text-bg-success">Ativa no site</span>
                                @else
                                    <span class="badge text-bg-secondary">Inativa</span>
                                @endif
                            </td>
                            <td>{{ $pagina->updated_at->format('d/m/Y H:i') }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.quemsomos.edit', $pagina) }}"
                                   class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.quemsomos.destroy', $pagina) }}" method="POST"
                                      class="d-inline" onsubmit="return confirm('Apagar esta página?')">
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
                            <td colspan="6" class="text-center text-muted py-4">Nenhuma página cadastrada.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($paginas->hasPages())
            <div class="card-footer">{{ $paginas->links() }}</div>
        @endif
    </div>
</div>
@endsection