@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Pedido de apoio</h3>

    <form action="{{ route('admin.servicos.apoio.update', $pedido) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.servicos.apoio._form')

        <button type="submit" class="btn btn-primary">Atualizar</button>
        <a href="{{ route('admin.servicos.apoio.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection
