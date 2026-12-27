@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Editar: {{ $atividade->titulo }}</h3>

    <form action="{{ route('admin.social.cultura.update', $atividade) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.social.cultura._form')

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('admin.social.cultura.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection
