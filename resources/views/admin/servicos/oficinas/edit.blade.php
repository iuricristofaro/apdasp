@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Editar: {{ $oficina->titulo }}</h3>

    <form action="{{ route('admin.servicos.oficinas.update', $oficina) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.servicos.oficinas._form')

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('admin.servicos.oficinas.index') }}" class="btn btn-outline-secondary">Voltar</a>
        <a href="{{ route('admin.servicos.oficinas.inscritos', $oficina) }}" class="btn btn-link">Ver inscritos</a>
    </form>
</div>
@endsection
