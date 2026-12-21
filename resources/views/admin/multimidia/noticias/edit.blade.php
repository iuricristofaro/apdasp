@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Editar notícia</h3>

    <form action="{{ route('admin.multimidia.noticias.update', $noticia) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.multimidia.noticias._form')

        <button type="submit" class="btn btn-primary">Atualizar</button>
        <a href="{{ route('admin.multimidia.noticias.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection
