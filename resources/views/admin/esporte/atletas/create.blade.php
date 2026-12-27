@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Novo atleta</h3>

    <form action="{{ route('admin.esporte.atletas.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.esporte.atletas._form')

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('admin.esporte.atletas.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection
