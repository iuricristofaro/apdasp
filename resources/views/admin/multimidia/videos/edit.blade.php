@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Editar vídeo</h3>

    <form action="{{ route('admin.multimidia.videos.update', $video) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.multimidia.videos._form')

        <button type="submit" class="btn btn-primary">Atualizar</button>
        <a href="{{ route('admin.multimidia.videos.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection