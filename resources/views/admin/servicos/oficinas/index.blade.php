@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Cursos e oficinas</h3>
        <a href="{{ route('admin.servicos.oficinas.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Novo curso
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
                        <th style="width:70px">Ordem</th>
                        <th>Curso</th>
                        <th>Dia e horário</th>
                        <th>Local</th>
                        <th style="width:110px">Vagas</th>
                        <th style="width:130px">Inscrições</th>
                        <th style="width:90px">No site</th>
                        <th class="text-end" style="width:190px">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($oficinas as $oficina)
                        <tr>
                            <td>{{ $oficina->ordem }}</td>
                            <td class="fw-semibold">{{ $oficina->titulo }}</td>
                            <td>{{ $oficina->dia_horario ?: '—' }}</td>
                            <td>{{ $oficina->local ?: '—' }}</td>
                            <td>
                                @if ($oficina->vagas === null)
                                    <span class="text-muted">sem limite</span>
                                @else
                                    {{ $oficina->total_inscritos }}/{{ $oficina->vagas }}
                                @endif
                            </td>
                            <td>
                                @if ($oficina->esgotado)
                                    <span class="badge text-bg-danger">Esgotado</span>
                                @elseif ($oficina->inscricoes_abertas)
                                    <span class="badge text-bg-success">Abertas</span>
                                @else
                                    <span class="badge text-bg-secondary">Encerradas</span>
                                @endif
                            </td>
                            <td>
                                @if ($oficina->ativo)
                                    <span class="badge text-bg-success">Visível</span>
                                @else
                                    <span class="badge text-bg-secondary">Oculto</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.servicos.oficinas.inscritos', $oficina) }}"
                                   class="btn btn-sm btn-outline-secondary" title="Ver inscritos">
                                    <i class="bi bi-people"></i> {{ $oficina->inscricoes_count }}
                                </a>
                                <a href="{{ route('admin.servicos.oficinas.edit', $oficina) }}"
                                   class="btn btn-sm btn-outline-primary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.servicos.oficinas.destroy', $oficina) }}" method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Apagar este curso e a lista de {{ $oficina->inscricoes_count }} inscrito(s)?')">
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
                            <td colspan="8" class="text-center text-muted py-4">Nenhum curso cadastrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
