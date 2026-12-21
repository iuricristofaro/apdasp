@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Editar membro da diretoria</h3>

    <form action="{{ route('admin.diretoria.update', $membro) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.diretoria._form')

        <button type="submit" class="btn btn-primary">Atualizar</button>
        <a href="{{ route('admin.diretoria.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection
