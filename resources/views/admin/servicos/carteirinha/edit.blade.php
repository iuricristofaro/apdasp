@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Pedido de carteirinha #{{ $pedido->id }}</h3>

    <form action="{{ route('admin.servicos.carteirinha.update', $pedido) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.servicos.carteirinha._form')

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('admin.servicos.carteirinha.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection
