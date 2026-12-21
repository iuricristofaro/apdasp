@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Cadastrar membro da diretoria</h3>

    <form action="{{ route('admin.diretoria.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.diretoria._form')

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('admin.diretoria.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection