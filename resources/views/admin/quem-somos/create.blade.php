@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Cadastrar "Quem somos"</h3>

    <form action="{{ route('admin.quemsomos.store') }}" method="POST">
        @csrf
        @include('admin.quem-somos._form')

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('admin.quemsomos.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection