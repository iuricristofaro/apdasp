@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Editar matéria</h3>

    <form action="{{ route('admin.multimidia.imprensa.update', $materia) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.multimidia.imprensa._form')

        <button type="submit" class="btn btn-primary">Atualizar</button>
        <a href="{{ route('admin.multimidia.imprensa.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection
