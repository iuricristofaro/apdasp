@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Cadastrar fotos</h3>

    <form action="{{ route('admin.multimidia.fotos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.multimidia.fotos._form')

        <button type="submit" class="btn btn-primary">Enviar</button>
        <a href="{{ route('admin.multimidia.fotos.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection
