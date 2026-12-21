@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Novo no elenco</h3>

    <form action="{{ route('admin.futebol.elenco.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.futebol.elenco._form')

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('admin.futebol.elenco.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection
