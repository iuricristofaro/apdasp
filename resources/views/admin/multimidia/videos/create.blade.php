@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Cadastrar vídeo</h3>

    <form action="{{ route('admin.multimidia.videos.store') }}" method="POST">
        @csrf
        @include('admin.multimidia.videos._form')

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('admin.multimidia.videos.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection