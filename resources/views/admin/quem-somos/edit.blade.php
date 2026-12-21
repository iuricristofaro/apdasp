@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Editar "Quem somos"</h3>

    <form action="{{ route('admin.quemsomos.update', $pagina) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.quem-somos._form')

        <button type="submit" class="btn btn-primary">Atualizar</button>
        <a href="{{ route('admin.quemsomos.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection