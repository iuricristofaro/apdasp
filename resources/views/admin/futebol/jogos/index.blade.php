@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Jogos e resultados</h3>
        <a href="{{ route('admin.futebol.jogos.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Novo jogo
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="text" name="busca" class="form-control" placeholder="Buscar por adversário, competição ou local"
                   value="{{ request('busca') }}">
        </div>
        <div class="col-md-3">
            <select name="situacao" class="form-select" onchange="this.form.submit()">
                <option value="">Todas as situações</option>
                @foreach (\App\Models\FutebolJogo::SITUACOES as $chave => $rotulo)
                    <option value="{{ $chave }}" @selected(request('situacao') === $chave)>{{ $rotulo }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <button class="btn btn-outline-secondary">Filtrar</button>
            <a href="{{ route('admin.futebol.jogos.index') }}" class="btn btn-link">Limpar</a>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:130px">Data</th>
                        <th>Jogo</th>
                        <th style="width:130px">Competição</th>
                        <th>Local</th>
                        <th style="width:110px">Placar</th>
                        <th style="width:160px">Situação</th>
                        <th class="text-end" style="width:110px">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jogos as $jogo)
                        <tr>
                            <td>
                                <strong>{{ $jogo->data_jogo->format('d/m/Y') }}</strong><br>
                                <small class="text-muted">{{ $jogo->horario_formatado ?? '—' }}</small>
                            </td>
                            <td class="fw-semibold">{{ $jogo->confronto }}</td>
                            <td>{{ $jogo->competicao }}</td>
                            <td>{{ $jogo->local ?: '—' }}</td>
                            <td>
                                @if ($jogo->placar)
                                    {{ $jogo->placar }}
                                    <span class="badge {{ ['V' => 'text-bg-success', 'E' => 'text-bg-secondary', 'D' => 'text-bg-danger'][$jogo->resultado] }}">{{ $jogo->resultado }}</span>
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @php
                                    $cor = ['agendado' => 'text-bg-primary', 'realizado' => 'text-bg-success', 'adiado' => 'text-bg-warning', 'cancelado' => 'text-bg-secondary'][$jogo->situacao] ?? 'text-bg-secondary';
                                @endphp
                                <span class="badge {{ $cor }}">{{ $jogo->situacao_rotulo }}</span>
                                @if ($jogo->precisa_placar)
                                    <br><span class="badge text-bg-danger mt-1">Lançar placar</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.futebol.jogos.edit', $jogo) }}"
                                   class="btn btn-sm btn-outline-primary" title="Editar / lançar placar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.futebol.jogos.destroy', $jogo) }}" method="POST"
                                      class="d-inline" onsubmit="return confirm('Apagar este jogo?')">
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
                            <td colspan="7" class="text-center text-muted py-4">Nenhum jogo cadastrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($jogos->hasPages())
            <div class="card-footer">{{ $jogos->links() }}</div>
        @endif
    </div>
</div>
@endsection
