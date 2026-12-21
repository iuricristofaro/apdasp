@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Cadastrar pedido de intérprete</h3>
    <p class="text-muted">Use para registrar um pedido recebido por telefone, WhatsApp ou pessoalmente.</p>

    <form action="{{ route('admin.servicos.interprete.store') }}" method="POST">
        @csrf
        @include('admin.servicos.interprete._form')

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('admin.servicos.interprete.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection
