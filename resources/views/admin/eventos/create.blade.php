@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Novo evento</h3>

    <form action="{{ route('admin.calendario-eventos.store') }}" method="POST">
        @csrf
        @include('admin.eventos._form')

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('admin.calendario-eventos.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection
