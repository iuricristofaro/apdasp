@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Cadastrar marco</h3>

    <form action="{{ route('admin.historia.store') }}" method="POST">
        @csrf
        @include('admin.historia._form')

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('admin.historia.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection