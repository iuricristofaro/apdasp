@extends('admin.layouts.app')

@section('content')
<div class="col-md-12">
    <div class="card card-outline mb-4">
        <div class="card-header">
            <h3 class="card-title">{{ $pageTitle ?? 'Página' }}</h3>
        </div>

        <x-alert :message='session("msg")' :status='session("status")' />

        <x-form :action="route('users.update', $user->id)" method="PUT" enctype="multipart/form-data">
            <div class="card-body">
                <div class="mb-3">
                    <label for="name" class="form-label">Nome Completo</label>
                    <input type="text" name="name" id="name" class="form-control" placeholder="Nome Completo" value="{{ old('name', $user->name ?? '') }}">
                    @error('name')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="cpf" class="form-label">CPF</label>
                    <input type="text" name="cpf" id="cpf" class="form-control" placeholder="CPF" value="{{ old('cpf', $user->cpf ?? '') }}">
                    @error('cpf')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">E-Mail</label>
                    <input type="email" class="form-control" name="email" id="email" placeholder="E-Mail" value="{{ old('email', $user->email ?? '') }}">
                    @error('email')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="image" class="form-label">Foto</label>
                    <input type="file" class="form-control" name="image" id="image" placeholder="Foto" value="{{ old('image', $user->image ?? '') }}">
                    @error('image')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Perfis</label>
                    @foreach ($roles as $role)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="roles[]" id="role-{{ $role->id }}"
                                value="{{ $role->id }}" @checked(in_array($role->id, old('roles', $userRoles ?? [])))>
                            <label class="form-check-label" for="role-{{ $role->id }}">{{ $role->name }}</label>
                        </div>
                    @endforeach
                    @error('roles') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary float-end">Atualizar</button>
            </div>
        </x-form>
    </div>
</div>

@endsection
