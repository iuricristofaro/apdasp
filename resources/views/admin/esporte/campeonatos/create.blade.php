@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Novo campeonato</h3>

    <form action="{{ route('admin.esporte.campeonatos.store') }}" method="POST">
        @csrf
        @include('admin.esporte.campeonatos._form')

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('admin.esporte.campeonatos.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection
