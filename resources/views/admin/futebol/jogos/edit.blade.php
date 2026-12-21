@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-1">{{ $jogo->confronto }}</h3>
    <p class="text-muted">{{ $jogo->data_jogo->format('d/m/Y') }} · {{ $jogo->competicao }}</p>

    <form action="{{ route('admin.futebol.jogos.update', $jogo) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.futebol.jogos._form')

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('admin.futebol.jogos.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection
