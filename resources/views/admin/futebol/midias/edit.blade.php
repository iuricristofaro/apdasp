@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Editar: {{ $midia->titulo }}</h3>

    <form action="{{ route('admin.futebol.midias.update', $midia) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.futebol.midias._form')

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('admin.futebol.midias.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection
