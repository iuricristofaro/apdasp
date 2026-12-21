@extends('admin.layouts.app')

@section('content')

<section class="content">
    <div class="row">
        <div class="col-md-12">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Editar item de Atletas</h3>
            </div>

            <form role="form" method="POST" enctype="multipart/form-data" action="{{ route('atletas.update', $item->id) }}">
                @csrf
                @method('PUT')

                <div class="box-body">
                    @include('admin.atletas._form')
                </div>

                <div class="box-footer">
                    <button type="submit" class="btn btn-primary">Salvar</button>
                    <a href="{{ route('atletas.index') }}" class="btn btn-default">Cancelar</a>
                </div>
            </form>
        </div>
        </div>
    </div>
</section>
@endsection
