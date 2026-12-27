@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Editar: {{ $modalidade->nome }}</h3>

    <form action="{{ route('admin.esporte.modalidades.update', $modalidade) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.esporte.modalidades._form')

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('admin.esporte.modalidades.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection
