@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Cadastrar pedido de carteirinha</h3>
    <p class="text-muted">Use para registrar um pedido feito na sede, por telefone ou por WhatsApp.</p>

    <form action="{{ route('admin.servicos.carteirinha.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.servicos.carteirinha._form')

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('admin.servicos.carteirinha.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection
