@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Elenco</h3>
        <a href="{{ route('admin.futebol.elenco.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Novo
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="text" name="busca" class="form-control" placeholder="Buscar por nome" value="{{ request('busca') }}">
        </div>
        <div class="col-md-3">
            <select name="posicao" class="form-select" onchange="this.form.submit()">
                <option value="">Todas as posições</option>
                @foreach (\App\Models\ElencoMembro::POSICOES as $posicao => $titulo)
                    <option value="{{ $posicao }}" @selected(request('posicao') === $posicao)>{{ $titulo }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <button class="btn btn-outline-secondary">Filtrar</button>
            <a href="{{ route('admin.futebol.elenco.index') }}" class="btn btn-link">Limpar</a>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:60px">Foto</th>
                        <th style="width:70px">Nº</th>
                        <th>Nome</th>
                        <th style="width:200px">Posição</th>
                        <th style="width:80px">Ordem</th>
                        <th style="width:90px">No site</th>
                        <th class="text-end" style="width:110px">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($membros as $membro)
                        <tr>
                            <td>
                                @if ($membro->mini_url)
                                    <img src="{{ $membro->mini_url }}" alt="" loading="lazy"
                                         style="width:40px;height:40px;object-fit:cover;border-radius:50%">
                                @else
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle text-bg-primary"
                                          style="width:40px;height:40px">{{ $membro->numero ?? $membro->inicial }}</span>
                                @endif
                            </td>
                            <td>{{ $membro->numero ?? '—' }}</td>
                            <td class="fw-semibold">{{ $membro->nome }}</td>
                            <td>
                                {{ $membro->posicao }}
                                @if ($membro->funcao)
                                    <br><small class="text-muted">{{ $membro->funcao }}</small>
                                @endif
                            </td>
                            <td>{{ $membro->ordem }}</td>
                            <td>
                                @if ($membro->ativo)
                                    <span class="badge text-bg-success">Visível</span>
                                @else
                                    <span class="badge text-bg-secondary">Oculto</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.futebol.elenco.edit', $membro) }}"
                                   class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.futebol.elenco.destroy', $membro) }}" method="POST"
                                      class="d-inline" onsubmit="return confirm('Remover {{ addslashes($membro->nome) }} do elenco?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Remover">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Ninguém cadastrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($membros->hasPages())
            <div class="card-footer">{{ $membros->links() }}</div>
        @endif
    </div>
</div>
@endsection
