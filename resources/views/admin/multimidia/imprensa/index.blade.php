@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Imprensa</h3>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.multimidia.imprensa.config') }}" class="btn btn-outline-primary">
                <i class="bi bi-person-lines-fill"></i> Contato e kit
            </a>
            <a href="{{ route('admin.multimidia.imprensa.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Cadastrar matéria
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:110px">Data</th>
                        <th style="width:150px">Veículo</th>
                        <th>Título</th>
                        <th style="width:110px">Status</th>
                        <th class="text-end" style="width:120px">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($materias as $materia)
                        <tr>
                            <td>{{ $materia->data->format('d/m/Y') }}</td>
                            <td>{{ $materia->veiculo }}</td>
                            <td class="fw-semibold">
                                {{ $materia->titulo }}
                                @if ($materia->url)
                                    <a href="{{ $materia->url }}" target="_blank" rel="noopener" class="ms-1" title="Abrir matéria">
                                        <i class="bi bi-box-arrow-up-right"></i>
                                    </a>
                                @endif
                            </td>
                            <td>
                                @if ($materia->ativo)
                                    <span class="badge text-bg-success">Visível</span>
                                @else
                                    <span class="badge text-bg-secondary">Oculto</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.multimidia.imprensa.edit', $materia) }}"
                                   class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.multimidia.imprensa.destroy', $materia) }}" method="POST"
                                      class="d-inline" onsubmit="return confirm('Apagar esta matéria?')">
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
                            <td colspan="5" class="text-center text-muted py-4">Nenhuma matéria cadastrada.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($materias->hasPages())
            <div class="card-footer">{{ $materias->links() }}</div>
        @endif
    </div>
</div>
@endsection
