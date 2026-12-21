@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Cadastrar documento</h3>

    <form action="{{ route('admin.transparencia.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.transparencia._form')

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="{{ route('admin.transparencia.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection