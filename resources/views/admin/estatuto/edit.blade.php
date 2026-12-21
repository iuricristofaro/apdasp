@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Editar capítulo</h3>

    <form action="{{ route('admin.estatuto.update', $capitulo) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.estatuto._form')

        <button type="submit" class="btn btn-primary">Atualizar</button>
        <a href="{{ route('admin.estatuto.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection