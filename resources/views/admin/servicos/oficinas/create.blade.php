@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Novo curso ou oficina</h3>

    <form action="{{ route('admin.servicos.oficinas.store') }}" method="POST">
        @csrf
        @include('admin.servicos.oficinas._form')

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('admin.servicos.oficinas.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection
