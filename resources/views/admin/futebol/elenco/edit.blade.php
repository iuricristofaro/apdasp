@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Editar: {{ $membro->nome }}</h3>

    <form action="{{ route('admin.futebol.elenco.update', $membro) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.futebol.elenco._form')

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('admin.futebol.elenco.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection
