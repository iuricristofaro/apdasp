@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Editar resultado</h3>

    <form action="{{ route('admin.esporte.resultados.update', $resultado) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.esporte.resultados._form')

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('admin.esporte.resultados.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection
