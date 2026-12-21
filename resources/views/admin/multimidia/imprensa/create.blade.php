@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Cadastrar matéria</h3>

    <form action="{{ route('admin.multimidia.imprensa.store') }}" method="POST">
        @csrf
        @include('admin.multimidia.imprensa._form')

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('admin.multimidia.imprensa.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection
