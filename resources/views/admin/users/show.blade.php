@extends('admin.layouts.app')

@section('content')
@php($user = $user ?? $data)

<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Detalhes do Usuário</h3>
            <div class="card-tools ms-auto">
                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i> Voltar
                </a>
            </div>
        </div>

        <div class="card-body">
            @if (! empty($delete))
                <div class="alert alert-danger">Confirme abaixo para apagar este usuário. Essa ação não pode ser desfeita.</div>
            @endif

            <div class="d-flex flex-wrap gap-4 align-items-start">
                <div>
                    @if ($user->image != '' && file_exists(public_path('storage/' . $user->image)))
                        <img src="{{ Storage::url($user->image) }}" alt="{{ $user->name }}"
                             class="rounded-circle" style="width:110px;height:110px;object-fit:cover">
                    @else
                        <img src="{{ asset('assets/admin/imgens/no-image.png') }}" alt=""
                             class="rounded-circle" style="width:110px;height:110px;object-fit:cover">
                    @endif
                </div>

                <dl class="row mb-0 flex-grow-1">
                    <dt class="col-sm-3">Nome</dt>
                    <dd class="col-sm-9">{{ $user->name }}</dd>

                    <dt class="col-sm-3">CPF</dt>
                    <dd class="col-sm-9">{{ $user->cpf ?: '—' }}</dd>

                    <dt class="col-sm-3">E-mail</dt>
                    <dd class="col-sm-9">{{ $user->email }}</dd>

                    <dt class="col-sm-3">Perfis</dt>
                    <dd class="col-sm-9">
                        @forelse ($user->roles as $perfil)
                            <span class="badge text-bg-primary">{{ $perfil->name }}</span>
                        @empty
                            —
                        @endforelse
                    </dd>

                    <dt class="col-sm-3">Data de criação</dt>
                    <dd class="col-sm-9">{{ $user->created_at?->format('d/m/Y') }}</dd>
                </dl>
            </div>
        </div>

        <div class="card-footer d-flex gap-2">
            <a href="{{ route('users.edit', $user->id) }}" class="btn btn-primary">
                <i class="bi bi-pencil"></i> Editar
            </a>

            @if (auth()->id() !== $user->id)
                <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                      onsubmit="return confirm('Apagar o usuário {{ $user->name }}?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash"></i> Apagar
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection