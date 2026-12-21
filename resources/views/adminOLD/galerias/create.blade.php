@extends('admin.layouts.app')

@section('content')


<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                <h3 class="box-title">Criar</h3>
                </div>
                @if ($errors->any())
                    <div class="btn btn-block btn-danger hide-msg" style="margin-bottom: 10px; padding: 5px; border-radius: 5px;">
                        <ul class="errors">
                            @foreach ($errors->all() as $error)
                                <li class="error">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(Session()->exists('message') )
                    <div class="btn btn-block btn-success hide-msg" style="float: left; width: 100%; height: 40px; padding: 10px; margin: 10px 0px;">
                        {!! Session::get('message') !!}
                    </div>
                @endif
                <br>
                <!-- /.box-header -->
                <!-- form start -->
                <form class="app_form" action="{{ route('galerias.store', $fotos->id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @if(isset($registro->imagem))
                    <div class="box-body">
                        <div class="form-group">
                            <label for="">Titulo</label>
                            <input type="text" class="form-control" name="titulo" id="titulo" placeholder="Titulo" value="{{ isset($registro->titulo) ? $registro->titulo: '' }}">
                        </div>
                        <div class="form-group">
                            <label for="">Ordem</label>
                            <input type="text" class="form-control" name="ordem" id="ordem" placeholder="Titulo" value="{{ isset($registro->ordem) ? $registro->ordem: '' }}">
                        </div>
                        <div class="form-group">
                            <label for="">Descrição</label>
                            <textarea id="description" name="descricao" class="mce form-control" rows="10" cols="80">{{ isset($registro->descricao) ? $registro->descricao: '' }}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="">Imagem</label>
                            <img src="{{ asset($registro->imagem) }}" alt="" width="120">
                        </div>
                        @else
                        <div class="form-group">
                            <label for="">Imagem</label>
                            <input type="file" multiple name="imagens[]">
                        </div>
                        @endif
                    </div>
                    <!-- /.box-body -->

                <div class="box-footer">
                    <button type="submit" class="btn btn-primary">Enivar</button>
                </div>
                </form>
          </div>
        </div>
    </div>
</section>

@endsection
