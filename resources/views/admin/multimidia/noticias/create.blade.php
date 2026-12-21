@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Cadastrar notícia</h3>

    <form action="{{ route('admin.multimidia.noticias.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.multimidia.noticias._form')

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('admin.multimidia.noticias.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection
