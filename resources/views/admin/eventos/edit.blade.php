@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Editar: {{ $evento->titulo }}</h3>

    <form action="{{ route('admin.calendario-eventos.update', $evento) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.eventos._form')

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('admin.calendario-eventos.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection
