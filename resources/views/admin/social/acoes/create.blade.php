@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Cadastrar ação social</h3>

    <form action="{{ route('admin.social.acoes.store') }}" method="POST">
        @csrf
        @include('admin.social.acoes._form')

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('admin.social.acoes.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection