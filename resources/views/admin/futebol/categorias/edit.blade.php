@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Editar: {{ $categoria->nome }}</h3>

    <form action="{{ route('admin.futebol.categorias.update', $categoria) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.futebol.categorias._form')

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('admin.futebol.categorias.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection
