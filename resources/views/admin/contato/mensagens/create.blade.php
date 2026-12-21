@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Registrar contato</h3>

    <form action="{{ route('admin.contato.mensagens.store') }}" method="POST">
        @csrf
        @include('admin.contato.mensagens._form')

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('admin.contato.mensagens.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection
