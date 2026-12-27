@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Editar: {{ $campeonato->titulo }}</h3>

    <form action="{{ route('admin.esporte.campeonatos.update', $campeonato) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.esporte.campeonatos._form')

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('admin.esporte.campeonatos.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection
