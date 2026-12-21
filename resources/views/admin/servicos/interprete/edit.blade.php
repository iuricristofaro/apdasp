@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Pedido de intérprete #{{ $pedido->id }}</h3>

    <form action="{{ route('admin.servicos.interprete.update', $pedido) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.servicos.interprete._form')

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('admin.servicos.interprete.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection
