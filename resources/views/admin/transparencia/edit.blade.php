@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Editar documento</h3>

    <form action="{{ route('admin.transparencia.update', $documento) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.transparencia._form')

        <button type="submit" class="btn btn-primary">Atualizar</button>
        <a href="{{ route('admin.transparencia.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection