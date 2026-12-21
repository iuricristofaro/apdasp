@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Parceiros</h3>
        <a href="{{ route('admin.social.parceiros.create') }}" class="btn btn-primary">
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
                        <th style="width:90px">Logo</th>
                        <th>Nome</th>
                        <th>Site</th>
                        <th style="width:110px">Status</th>
                        <th class="text-end" style="width:120px">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($parceiros as $parceiro)
                        <tr>
                            <td>{{ $parceiro->ordem }}</td>
                            <td>
                                @if ($parceiro->logo_url)
                                    <img src="{{ $parceiro->logo_url }}" alt="{{ $parceiro->nome }}"
                                         style="height:36px;max-width:70px;object-fit:contain">
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $parceiro->nome }}</td>
                            <td>
                                @if ($parceiro->site)
                                    <a href="{{ $parceiro->site }}" target="_blank" rel="noopener">
                                        {{ \Illuminate\Support\Str::limit($parceiro->site, 40) }}
                                    </a>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                @if ($parceiro->ativo)
                                    <span class="badge text-bg-success">Visível</span>
                                @else
                                    <span class="badge text-bg-secondary">Oculto</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.social.parceiros.edit', $parceiro) }}"
                                   class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.social.parceiros.destroy', $parceiro) }}" method="POST"
                                      class="d-inline" onsubmit="return confirm('Apagar este parceiro?')">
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
                            <td colspan="6" class="text-center text-muted py-4">Nenhum parceiro cadastrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($parceiros->hasPages())
            <div class="card-footer">{{ $parceiros->links() }}</div>
        @endif
    </div>
</div>
@endsection