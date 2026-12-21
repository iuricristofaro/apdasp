@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Editar parceiro</h3>

    <form action="{{ route('admin.social.update', $parceiro) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.social._form')

        <button type="submit" class="btn btn-primary">Atualizar</button>
        <a href="{{ route('admin.social.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </form>
</div>
@endsection