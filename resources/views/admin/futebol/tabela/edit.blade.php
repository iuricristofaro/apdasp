@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Editar tabela: {{ $campeonato->nome }}</h3>

    <form action="{{ route('admin.futebol.tabela.update', $campeonato) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.futebol.tabela._form')

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('admin.futebol.tabela.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection
