@extends('admin.layouts.app')

@section('content')

<section class="content">
    <div class="row">
        <div class="col-md-12">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Novo item de Modalidades</h3>
            </div>

            <form role="form" method="POST" enctype="multipart/form-data" action="{{ route('modalidades.store') }}">
                @csrf

                <div class="box-body">
                    @include('admin.modalidades._form')
                </div>

                <div class="box-footer">
                    <button type="submit" class="btn btn-primary">Salvar</button>
                    <a href="{{ route('modalidades.index') }}" class="btn btn-default">Cancelar</a>
                </div>
            </form>
        </div>
        </div>
    </div>
</section>
@endsection
